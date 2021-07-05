<?php

function getDB(){
    $db = new SQLite3(__DIR__ . '/database.sqlite');
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT NOT NULL,
        password TEXT NOT NULL,
        role TEXT NOT NULL
    )");

    $count = $db->querySingle("SELECT COUNT(*) FROM users");
    if($count == 0){
        $db->exec("INSERT INTO users (username, password, role) VALUES ('admin', 'supersecret123', 'admin')");
        $db->exec("INSERT INTO users (username, password, role) VALUES ('guest', 'guestpass', 'user')");
    }

    return $db;
}
