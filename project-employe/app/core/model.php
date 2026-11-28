<?php
require_once __DIR__ . '/database.php';

class model
{
    protected $db;

    public function __construct()
    {
        $this->db = database::connect();
    }
}