<?php
require_once __DIR__ . '../../../Config/Database.php';

class Model extends Database {
    protected $db;

    public function __construct() {
        parent::__construct();
        $this->db = $this->conn;
    }
}
