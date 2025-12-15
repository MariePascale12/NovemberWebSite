<?php

namespace Controllers;

use Models\User;

class Auth
{

    //FONCTION : afficher et gérer la connexion de l'utilisateur

  //Affiche le formulaire de connexion
   //Vérifie les identifiants envoyés via POST
  // Démarre une session si la connexion réussit

    public function connexion(\Base $f3)
    {
        $errors = []; // contiendra les messages d’erreur

        // Si le formulaire est soumis
        if ($f3->get('VERB') === 'POST') {

            // Récupère les valeurs du formulaire
            $username = trim($f3->get('POST.username'));
            $password = $f3->get('POST.password');

            // Vérifie que les champs ne sont pas vides
            if (empty($username) || empty($password)) {
                $errors[] = "Veuillez remplir tous les champs.";
            } else {
                // Appelle le modèle User pour chercher l'utilisateur
                $userModel = new User($f3->get('DB'));
                $user = $userModel->findByUsername($username);

                // Si l'utilisateur n'existe pas ou mauvais mot de passe
                if (!$user || !password_verify($password, $user['password'])) {
                    $errors[] = "Nom d'utilisateur ou mot de passe incorrect.";
                } else {
                    // ✅ Connexion réussie

                    // Sécurise la session
                    session_regenerate_id(true);

                    // Stocke les infos dans la session
                    $f3->set('SESSION.user', [
                        'id' => $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email']
                    ]);

                    // Redirige vers la page d'accueil (ou profil)
                    $f3->reroute('/');
                    return;
                }
            }
        }

        // --- Affichage de la page ---
        $tpl = \Template::instance();
        $content = $tpl->render('pages/connexion.html');

        $f3->set('title', 'Connexion');
        $f3->set('errors', $errors);
        $f3->set('content', $content);

        echo $tpl->render('layout.html');
    }


       //FONCTION : inscription d’un nouvel utilisateur

       // Vérifie les champs du formulaire
       // Hache le mot de passe
       // Enregistre l'utilisateur dans la base de données

    public function inscription(\Base $f3)
    {
        $errors = [];

        // Si le formulaire est envoyé
        if ($f3->get('VERB') === 'POST') {
            $username = trim($f3->get('POST.username'));
            $email = trim($f3->get('POST.email'));
            $password = $f3->get('POST.password');
            $confirm = $f3->get('POST.confirm');

            // Validation basique des champs
            if (empty($username) || empty($email) || empty($password) || empty($confirm)) {
                $errors[] = "Tous les champs sont obligatoires.";
            }

            if ($password !== $confirm) {
                $errors[] = "Les mots de passe ne correspondent pas.";
            }

            // Vérifie si l’utilisateur existe déjà
            $userModel = new User($f3->get('DB'));

            if ($userModel->findByUsername($username)) {
                $errors[] = "Ce nom d'utilisateur est déjà pris.";
            }

            if ($userModel->findByEmail($email)) {
                $errors[] = "Cet email est déjà utilisé.";
            }

            // Si aucune erreur, on enregistre
            if (empty($errors)) {
                // 🔐 Hachage du mot de passe
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Appel du modèle pour insérer en base
                $userModel->register($username, $email, $hashedPassword);

                // Crée la session
                session_regenerate_id(true);
                $f3->set('SESSION.user', [
                    'username' => $username,
                    'email' => $email
                ]);

                // Redirige vers la page d'accueil
                $f3->reroute('/');
                return;
            }
        }

        //  Affichage de la page
        $tpl = \Template::instance();
        $content = $tpl->render('pages/inscription.html');

        $f3->set('title', 'Inscription');
        $f3->set('errors', $errors);
        $f3->set('content', $content);

        echo $tpl->render('layout.html');
    }


    // FONCTION : déconnexion
//Supprime la session active
//Redirige l’utilisateur vers l’accueil
    public function deconnexion(\Base $f3)
    {
        // Supprime toutes les données de session
        $f3->clear('SESSION');

        // Redémarre la session proprement
        session_regenerate_id(true);

        // Redirige vers la page d’accueil
        $f3->reroute('/');
    }
}
