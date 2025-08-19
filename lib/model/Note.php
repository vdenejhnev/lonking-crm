<?php

namespace Model;

use App\Model;

class Note extends Model {
    public static function get() {
        global $CONNECTION;

        $stmt = $CONNECTION->prepare('SELECT * FROM note');
        $stmt->execute();

        return $stmt->get_result()->fetch_row();
    }


    
    public static function set($text) {
        global $CONNECTION;

        $stmt = $CONNECTION->prepare("UPDATE note SET text = '$text'");
        $stmt->execute();

        return $text;
    }
}