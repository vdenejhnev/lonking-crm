<?php



require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../../settings.php';

require_once __DIR__ . '/../../functions.php';



Form\check_ajax('admin');



$response = [];



switch ($_POST['action']) {

    case 'get-lead':

        $lead = Model\Lead::findOne(['id' => $_POST['id']], ['with' => 'dealer']);



        if (is_object($lead)) {

            $response['lead'] = $lead;

        } elseif (is_array($lead)) {

            $response['errors'] = $lead;

        } else {

            $response['errors'][] = ['error' => 'Произошла ошибка'];

        }



        //$response = $lead;

    break;



    case 'list-leads':

        $filter = [];

        $options = ['with' => ['dealer', 'dealer.company']];



        if (isset($_POST['filter_status']) && $_POST['filter_status']) {

            $filter['lead.status'] = $_POST['filter_status'];

        }

        if (isset($_POST['filter_id']) && $_POST['filter_id']){ 

            $filter['lead.id'] = $_POST['filter_id'];



            if (strpos($filter['lead.id'], '#') === 0) {

                $filter['lead.id'] = substr($filter['lead.id'], 1);

            }

        }

        if (isset($_POST['filter_inn']) && $_POST['filter_inn']) {

            $filter['lead.inn'] = ['like', "%$_POST[filter_inn]%"];

        }

        if (isset($_POST['filter_company_name']) && $_POST['filter_company_name']) {

            $filter['lead.company_name'] = ['like', "%$_POST[filter_company_name]%"];

        }

        if (isset($_POST['filter_dealer']) && $_POST['filter_dealer']) {

            $filter['user.name'] = ['like', "%$_POST[filter_dealer]%"];

        }

        if (isset($_POST['filter_dealer_company']) && $_POST['filter_dealer_company']) {

            $filter['dealer.company_id'] = $_POST['filter_dealer_company'];

        }

        if (isset($_POST['filter_phone']) && $_POST['filter_phone']) {

            $phone = $_POST['filter_phone'];



            switch($phone[0]) {

                case '+':

                    $phone = sprintf("%s (%s) %s-%s-%s",

                        substr($phone, 0, 2),

                        substr($phone, 2, 3),

                        substr($phone, 5, 3),

                        substr($phone, 8, 2),

                        substr($phone, 10)

                    );



                    if(strlen($_POST['filter_phone']) < 3) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']));

                    } else if (strlen($_POST['filter_phone']) < 6) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 3);

                    } else if (strlen($_POST['filter_phone']) < 9) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 4);

                    } else if (strlen($_POST['filter_phone']) < 11) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 5);

                    } else if (strlen($_POST['filter_phone']) < 13) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 6);

                    }



                    break;

                case '7':

                    $phone = sprintf("%s (%s) %s-%s-%s",

                        substr($phone, 0, 1),

                        substr($phone, 1, 3),

                        substr($phone, 4, 3),

                        substr($phone, 7, 2),

                        substr($phone, 9)

                    );



                    if(strlen($_POST['filter_phone']) < 2) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']));

                    } else if (strlen($_POST['filter_phone']) < 5) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 2);

                    } else if (strlen($_POST['filter_phone']) < 8) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 4);

                    } else if (strlen($_POST['filter_phone']) < 10) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 5);

                    } else if (strlen($_POST['filter_phone']) < 12) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 6);

                    }



                    break;

                case '8':

                    $phone = sprintf("%s (%s) %s-%s-%s",

                        '7',

                        substr($phone, 1, 3),

                        substr($phone, 4, 3),

                        substr($phone, 7, 2),

                        substr($phone, 9)

                    );



                    if(strlen($_POST['filter_phone']) < 2) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']));

                    } else if (strlen($_POST['filter_phone']) < 5) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 2);

                    } else if (strlen($_POST['filter_phone']) < 8) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 4);

                    } else if (strlen($_POST['filter_phone']) < 10) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 5);

                    } else if (strlen($_POST['filter_phone']) < 12) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 6);

                    }



                    break;

                case '9':

                    $phone = sprintf("(%s) %s-%s-%s",

                        substr($phone, 0, 3),

                        substr($phone, 3, 3),

                        substr($phone, 6, 2),

                        substr($phone, 8)

                    );



                    if(strlen($_POST['filter_phone']) < 4) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone'])+1);

                    } else if (strlen($_POST['filter_phone']) < 7) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 3);

                    } else if (strlen($_POST['filter_phone']) < 9) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 4);

                    } else if (strlen($_POST['filter_phone']) < 11) {

                        $_POST['filter_phone'] = substr($phone, 0, strlen($_POST['filter_phone']) + 5);

                    }



                    break;

                default:

                    break;

            }



            //$result = $_POST['filter_phone'];

            $filter['lead_phone.value'] = ['like', "%$_POST[filter_phone]%"];

        }



        if (isset($_POST['filter_email']) && $_POST['filter_email']) {

            $filter['lead_email.value'] = ['like', "%$_POST[filter_email]%"];

        }



        $leads_between = [null, null];

        if (isset($_POST['filter_leads_from']) && $_POST['filter_leads_from']) {

            $_POST['filter_leads_from'] = date('d.m.Y', strtotime($_POST['filter_leads_from']));

            $from = explode('.', $_POST['filter_leads_from']);

            $leads_between[0] = "$from[2]-$from[1]-$from[0] 00:00:00";

        }

        if (isset($_POST['filter_leads_to']) && $_POST['filter_leads_to']) {

            $_POST['filter_leads_to'] = date('d.m.Y', strtotime($_POST['filter_leads_to']));

            $to = explode('.', $_POST['filter_leads_to']);

            $leads_between[1] = "$to[2]-$to[1]-$to[0] 23:59:59";

            $filter['lead.created_at'] = [['>=', $leads_between[0]], ['<=', $leads_between[1]]];

        }



       // $count = Model\Lead::get_count();



        $count = Model\Lead::get_count($filter, $options);

        $limit = max(1, min($_POST['limit'] ?? 20, 100));

        $pages_count = intdiv($count, $limit) + ($count % $limit ? 1 : 0);

        $page = max(1, min($_POST['page'] ?? 1, $pages_count));



        $options['group'] = 'lead.id';



        if (isset($_POST['filter_date_sort']) && $_POST['filter_date_sort'] != '') {

            $options['order']['lead.created_at'] = $_POST['filter_date_sort'];

        } else {

             $options['order']['lead.created_at'] = 'DESC';

        }



        if (isset($_POST['filter_inn_sort']) && $_POST['filter_inn_sort'] != '') {

            $options['order']['lead.inn_added_at'] = $_POST['filter_inn_sort'];

        }



        $options['limit'] = $limit;

        $options['offset'] = $limit * ($page - 1);



        $response['leads'] = Model\Lead::find($filter, $options);

        $response['pager'] = [

            'current' => $page,

            'pages' => $pages_count,

            'total' => $count,

        ];



        //$response = Model\Lead::find($filter, $options);

    break;



    case 'approved-lead': 
        $response = Model\Lead::approved($_POST['id']);
    break;

    

    case 'delete-lead':

        if (isset($_POST['id']) && $_POST['id'] != '') {

            $response = Model\Lead::delete($_POST['id']);

        }

    break;



    case 'done-lead':

        if (isset($_POST['id']) && $_POST['id'] != '') {

            $response = Model\Lead::update_lead_status($_POST['id'], 'done');

        }

    break;



    case 'edit-lead':

        if (isset($_POST['lead_id']) && $_POST['lead_id'] != '') {

            $options['lead'] = [

                'created_at' => $_POST['created_at'],

                'name' => $_POST['name'],

                'inn' => $_POST['inn'],

                'inn_added_at' => $_POST['inn_added_at'],

                'company_name' => $_POST['company_name'],

                'city' => $_POST['city'],

                'comment' => $_POST['comment']

            ];



            $options['lead_email'] = $_POST['email'];

            $options['lead_phone'] = $_POST['phone'];

            

            $response = Model\Lead::update_lead($_POST['lead_id'], $options);

        }

    break;



    case 'get-intersections-lead': 

        if (isset($_POST['lead_id']) && $_POST['lead_id'] != '') {

            $response = Model\Lead::get_intersections($_POST['lead_id']);

        }

    break;



    default:

        http_response_code(400);

        $response['errors'][] = ['error' => "Неизвестный запрос: $_POST[action]"];

    break;

}



echo json_encode($response);

