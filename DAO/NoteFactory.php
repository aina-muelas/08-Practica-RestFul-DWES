<?php

namespace DAO;

use Core\App;
use Core\Database;

class NoteFactory
{

    public static function createDBAcces() {
        $db =  App::resolve(Database::class);
        return new NoteDao($db);
    }
}