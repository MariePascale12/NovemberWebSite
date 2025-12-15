<?php
namespace Models;

class Commande
{
    private \DB\SQL $db;

    public function __construct(?\DB\SQL $db = null)
    {
        $this->db = $db ?: \Base::instance()->get('DB');
    }

    /* ============================
       Enregistrer une nouvelle commande
    ============================ */
    public function ajouter(int $utilisateur_id, int $tarif_id): void
    {
        $this->db->exec(
            "INSERT INTO commandes (utilisateur_id, tarif_id) VALUES (?, ?)",
            [$utilisateur_id, $tarif_id]
        );
    }

    /* ============================
       Récupérer la dernière commande d’un utilisateur
    ============================ */
    public function getDerniereCommande(int $utilisateur_id)
    {
        $res = $this->db->exec(
            "SELECT c.*, t.nom, t.prix, t.bande_passante, t.memoire, t.heure, t.maj
             FROM commandes c
             JOIN tarifs t ON c.tarif_id = t.id
             WHERE c.utilisateur_id = ?
             ORDER BY c.date_commande DESC
             LIMIT 1",
            [$utilisateur_id]
        );

        return $res ? $res[0] : null;
    }
}
