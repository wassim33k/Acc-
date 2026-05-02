<?php

class Param {

    public static $user = 'acc';

    public static $pass = 'acc';

    public static $dbname = 'acc';

    // Clé secrète pour la signature JWT (BRToken)
    public static $jwtSecret = 'votre_cle_secrete_jwt_a_changer_en_production';

    public static function getDsn(): string {
        $host = 'bdd';
        return "mysql:host=$host;dbname=" . self::$dbname . ";charset=utf8";
    }
}