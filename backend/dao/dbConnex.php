<?php

class DBConnex extends PDO{

    private static $instance;

    public static function getInstance(): DBConnex{
        if ( !self::$instance){
            self::$instance = new DBConnex();
        }
        return self::$instance;
    }

    private function __construct(){
        try {
            parent::__construct(Param::getDsn(), Param::$user, Param::$pass);
            $this->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo $e->getMessage();
            die("Impossible de se connecter. " );
        }
    }





}