<?php 
    require_once 'vendor/autoload.php';
    require_once 'settings.php';  // Настройки сайта
    require_once 'functions.php'; // Основные функции

    if($TECHNICAL_WORKS){
        echo "Сайт временно закрыт";
    }

    $AREA = $catA === 'cp' ? 'admin' : 'front'; // Раздел сайта - админская/клиентская часть
    $PAGE = '404';                              // Страница по-умолчанию

    // Для универсальной обработки форм складываем сюда данные присланной формы и ошибки обработки
    $FORM = strtolower($_SERVER['REQUEST_METHOD']) === 'post' && isset($_POST['_form']) ? $_POST : [];
    // Ошибки в формате ['field' => 'email', 'error' => 'Неправильный формат e-mail']
    $FORM_ERRORS = [];

    try {
        // Проверяем авторизацию/авторизуем если переданы логин/пароль
        require_once 'modules/auth.php';

        if ($USER) {
            // Маршрут для разлогинивания общий, его надо проверять до редиректов
            if ($catA === 'logout') {
                Model\User::unauth();
                header('Location: /');
                die;
            }

            // Отправляем неадминов из админки
            if ($AREA === 'admin' && $USER->role !== 'admin') {
                header('Location: /');
                die;
            }

            // Отправляем админов в админку
            if ($USER->role === 'admin' && $AREA !== 'admin') {
                header('Location: /cp');
                die;
            }

            if (($AREA === 'admin' && $catA === 'xls') || ($AREA === 'admin' && $catB === 'xls')) {
                require_once 'modules/xls.php';
                die;
            }

            if (($AREA === 'front' && $catA === 'xls') || ($AREA === 'front' && $catB === 'xls')) {
                require_once 'modules/xls.php';
                die;
            }

            // Маршрутизация
            switch($catA) {
                // Админка
                case 'cp':
                    switch ($catB) {
                        case '': $PAGE = 'home'; break;
                        case 'dealers': $PAGE = 'dealers'; break;
                        case 'leads': $PAGE = 'leads'; break;
                        case 'settings': $PAGE = 'settings'; break;
                        case 'note': $PAGE = 'note'; break;
                    }
                break;
                case '': $PAGE = 'home'; break;
                case 'leads': $PAGE = 'leads'; break;
                case 'notification': $PAGE = 'notification'; break;
                case 'profile': $PAGE = 'profile'; break;
                case 'note': $PAGE = 'note'; break;
            }
        } else {
            // Неавторизованным показываем форму входа
            $AREA = 'front';
            $PAGE = 'login';
        }
    } catch (\Exception $e) {
        // TODO: здесь нужно показать 500
        var_dump($e);
    }

    $TPL_BASE = '/templates';                // Базовый путь к шаблонам
    $PAGE_CONTROLLER = "/pages/$AREA/$PAGE"; // Путь к контроллеру запрошенной страницы
    $PAGE_LAYOUT = "/common/layout/default";  // Путь к скелету страницы
    $PAGE_TEMPLATE = "/$AREA/temp/$PAGE";    // Путь к шаблону страницы

    // Шаблонизатор, передаём в него по умолчанию общие данные (не связанные с конкретной страницей)
    $renderer = new \App\Template(__DIR__ . $TPL_BASE, compact(
        'AREA',
        'FORM',
        'FORM_ERRORS',
        'PAGE',
        'PAGE_TEMPLATE',
        'TPL_BASE',
        'USER',
    ));

    // Определяем полный путь к контроллеру и, если он есть, вызываем
    $controller = __DIR__ . "$PAGE_CONTROLLER.php";
    $response = file_exists($controller) ? require $controller : null;

    // Выводим страницу
    echo $renderer->render($PAGE_LAYOUT, is_array($response) ? $response : []);