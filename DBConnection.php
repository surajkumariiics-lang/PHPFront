<?php

    try{
        $pdo = new PDO("mysql:host=localhost;dbname=users", "root", "");
        
        $pdo->query("
            CREATE TABLE IF NOT EXISTS user(
                id int primary key auto_increment,
                name varchar(20) not null,
                email varchar(50) unique,
                password varchar(20) not null
            );
        ");
    }catch(Exception $e){
        echo "Error";
    }
