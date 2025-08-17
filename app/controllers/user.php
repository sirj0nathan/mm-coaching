<?php

namespace controllers;

class user
{
    public function postRegister(\Base $base)
    {
        $user = new \models\user();
        $user->copyfrom($base->get('POST'));
        $user->save();
        \Flash::instance()->addMessage('Uzivatel uspesne zaregistrovan', 'success');
        $base->reroute('/');
    }

    public function getRegister(\Base $base)
    {
        $base->set('title', 'Register');
        $base->set('content', '/user/register.html');
        echo \Template::instance()->render('index.html');
    }

    public function getLogin(\Base $base)
    {
        $base->set('title', 'Prihlaseni');
        $base->set('content', '/user/login.html');
        echo \Template::instance()->render('index.html');
    }

    public function postLogin(\Base $base)
    {
        $uzivatel = new \models\User();
        $uz = $uzivatel->findone(['email=?', $base->get('POST.email')]);
        if($uz === false){
            \Flash::instance()->addMessage('Uživatel neexistuje', 'danger');
            $base->reroute('/login');
        }
        $login = new \models\login();
        $login->user = $uz;
        if(!password_verify($base->get('POST.password'), $uz->password)){
            \Flash::instance()->addMessage('Špatné heslo, nebo jmeno', 'danger');
            $login->save();
            $base->reroute('/login');
        }
        $login->state = 1;
        $login->save();
        $base->set('SESSION.uid', $uz->id);
        $base->set('SESSION.username', $uz->jmeno . ' ' . $uz->prijmeni);
        $base->set('SESSION.is_admin', $uz->is_admin);
        \Flash::instance()->addMessage('Uživatel prihlášen', 'success');
        $base->reroute('/');
    }

    public function getLogout(\Base $base)
    {
        $base->clear('SESSION');
        \Flash::instance()->addMessage('Byl jsi uspesne odhlasen', 'success');
        $base->reroute('/');
    }

    public function getProfile(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            \Flash::instance()->addMessage('Pro přístup k profilu se musíte přihlásit', 'warning');
            $base->reroute('/login');
        }

        $user = new \models\user();
        $user->load(['id=?', $base->get('SESSION.uid')]);

        $base->set('title', 'Můj profil');
        $base->set('user', $user);
        $base->set('content', '/user/profile.html');
        echo \Template::instance()->render('index.html');
    }

    public function postProfile(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            $base->reroute('/login');
        }

        $user = new \models\user();
        $user->load(['id=?', $base->get('SESSION.uid')]);

        // Aktualizace profilu bez hesla
        $post = $base->get('POST');
        unset($post['password']); // Heslo se nemění přes profil
        $user->copyfrom($post);
        $user->save();

        \Flash::instance()->addMessage('Profil úspěšně aktualizován', 'success');
        $base->reroute('/user/profile');
    }

    public function getChangePassword(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            $base->reroute('/login');
        }

        $base->set('title', 'Změna hesla');
        $base->set('content', '/user/change_password.html');
        echo \Template::instance()->render('index.html');
    }

    public function postChangePassword(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            $base->reroute('/login');
        }

        $user = new \models\user();
        $user->load(['id=?', $base->get('SESSION.uid')]);

        if (!password_verify($base->get('POST.current_password'), $user->password)) {
            \Flash::instance()->addMessage('Současné heslo je nesprávné', 'danger');
            $base->reroute('/user/change-password');
        }

        if ($base->get('POST.new_password') !== $base->get('POST.confirm_password')) {
            \Flash::instance()->addMessage('Nová hesla se neshodují', 'danger');
            $base->reroute('/user/change-password');
        }

        $user->password = $base->get('POST.new_password');
        $user->save();

        \Flash::instance()->addMessage('Heslo úspěšně změněno', 'success');
        $base->reroute('/user/profile');
    }
}