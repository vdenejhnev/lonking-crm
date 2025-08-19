<?
require_once ($_SERVER['DOCUMENT_ROOT'] . '/settings.php');
require_once ($_SERVER['DOCUMENT_ROOT'] . '/functions.php');

$password = password_hash('12345', PASSWORD_BCRYPT);
echo $password;

function delete_user() {
    global $CONNECTION;

    $query = "SELECT user.id FROM `user` LEFT JOIN dealer ON dealer.user_id = user.id WHERE dealer.user_id IS NULL";
    $stmt = $CONNECTION->prepare($query);
    $stmt->execute();

    $array_rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 

    foreach ($array_rows as $id) {
        $id = $id['id'];
        echo $id;

        $query = "DELETE FROM lead WHERE user_id = '$id'";
        $stmt = $CONNECTION->prepare($query);
        $stmt->execute();
        
        $query = "DELETE FROM `user` WHERE user.id = '$id'";
        $stmt = $CONNECTION->prepare($query);
        $stmt->execute();
    }
} 

function get_lead_status($inn, $phones_array, $emails_array) {  
        global $CONNECTION;

        $query = "SELECT * FROM lead WHERE inn = '$inn'";

        $stmt = $CONNECTION->prepare($query);
        $stmt->execute();

        $array_rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 

        if (count($array_rows) == 0) {
            $phone_rows = [];
            $email_rows = [];
            foreach ($phones_array as $phone) {
                $query = "SELECT * FROM lead_phone WHERE value LIKE '$phone'";
                $stmt =  $CONNECTION->prepare($query);
                $stmt->execute();
                $phone_rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 

                if ($phone_rows != []) {
                    break;
                } 
            }

            foreach ($emails_array as $email) {
                $query = "SELECT * FROM lead_email WHERE value LIKE '$email'";
                $stmt =  $CONNECTION->prepare($query);
                $stmt->execute();
                $email_rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 

                if ($email_rows != []) {
                    break;
                } 
            }            
        } else if (count($array_rows) == 1) {
            return 'second';
        } else {
            return 'third';
        }
}
