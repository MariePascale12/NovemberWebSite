<?php

namespace App\Models;
class User
{
    private \DB\SQL $db;

    public function __construct(?\DB\SQL $db = null)
    {
        $this->db = $db ?: \Base::instance()->get('DB');
    }

    public function findByUsername(string $utilisateur)
    {
        return $this->db->exec("SELECT * FROM users WHERE utilisateur = ? LIMIT 1", [$utilisateur])[0] ?? null;
    }
}