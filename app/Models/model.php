<?php
// app/Models/Model.php

require_once __DIR__ . '/../Config/Database.php';

class Model extends Database {
    protected $db;

    public function __construct() {
        // Memanggil __construct() dari class Database
        parent::__construct(); 
        
        // Memakai koneksi PDO dari Database
        $this->db = $this->conn; 
    }
}