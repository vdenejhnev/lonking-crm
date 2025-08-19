<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../settings.php';
require_once __DIR__ . '/../../functions.php';

Form\check_ajax('admin');

$response = [];

switch ($_POST['action']) {
    case 'get':
        $response = Model\Note::get();
        break;
    case 'set':
        $response = Model\Note::set($_POST['text']);
        break;
    default:
        http_response_code(400);
        $response['errors'][] = ['error' => "Неизвестный запрос: $_POST[action]"];
    break;
}

echo json_encode($response);
