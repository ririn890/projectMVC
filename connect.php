<?php

class connect {
    private $host = "localhost";
    private $dbname = "tokoRoti";
    private $user = "root";
    private $password = "";

    function connect(){
        return new mysqli($this->$hostname, $this->$dbname, $this->user, $this->$password)
    }

}