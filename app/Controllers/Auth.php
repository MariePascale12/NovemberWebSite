<?php
// ------------------------------------------------------- // 1) Démarrer la base et la SESSION immédiatement // -------------------------------------------------------
$f3 = \Base::instance();
// Démarrage natif de session PHP avant tout accès F3
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$f3->set('SESSION', $_SESSION);
// -------------------------------------------------------
// 6) Auth
// -------------------------------------------------------
$f3->route(['GET /login','POST /login'], 'App\Controllers\Auth->connexion');
$f3->route('GET /logout', 'App\Controllers\Auth->logout');
// -------------------------------------------------------
// 7) Zone protégée (profil)
// -------------------------------------------------------
$f3->route('GET /profil', 'App\Controllers\Page->profil');
//il faut refaire ton Auth.
//il faut faire inscription et commande
