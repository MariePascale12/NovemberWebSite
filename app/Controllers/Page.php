<?php

namespace Controllers;
class Page
{

    // About
    public function About(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/about.html');
        $f3->set('title', 'About');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }


    // connexion
    public function connexion(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/connexion.html');
        $f3->set('title', 'Connexion');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }


    // contact

    public function contact(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/contact.html');
        $f3->set('title', 'Contact');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }

    // home
    public function home(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/home.html');
        $f3->set('title', 'Home');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }


    // connexion
    public function inscription(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/inscription.html');
        $f3->set('title', 'Inscription');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }


    //services

    public function services(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/services.html');
        $f3->set('title', 'Services');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }

    // tarifs
    public function tarifs(\Base $f3)
    {
        $tpl = \Template::instance();
        $content = $tpl->render('pages/tarifs.html');
        $f3->set('title', 'Tarifs');
        $f3->set('content', $content);
        echo $tpl->render('layout.html');
    }






}