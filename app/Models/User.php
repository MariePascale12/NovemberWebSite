<?php
namespace Models;

class User
{
    private \DB\SQL $db;

    public function __construct(?\DB\SQL $db = null)
    {
        $this->db = $db ?: \Base::instance()->get('DB');
    }

    // Recherche d’un utilisateur par son nom
    public function findByUsername(string $username)
    {
        $res = $this->db->exec("SELECT * FROM utilisateur WHERE username = ?", [$username]);
        return $res ? $res[0] : null;
    }

    // Recherche d’un utilisateur par son email
    public function findByEmail(string $email)
    {
        $res = $this->db->exec("SELECT * FROM utilisateur WHERE email = ?", [$email]);
        return $res ? $res[0] : null;
    }

    // Enregistrer un nouvel utilisateur
    public function register(string $username, string $email, string $password)
    {
        $this->db->exec(
            "INSERT INTO utilisateur (username, email, password) VALUES (?, ?, ?)",
            [$username, $email, $password]
        );
    }
}
