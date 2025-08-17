<?php

namespace controllers;

class admin
{
    private function checkAdmin(\Base $base)
    {
        if (!$base->get('SESSION.uid') || !$base->get('SESSION.is_admin')) {
            \Flash::instance()->addMessage('Nemáte oprávnění k přístupu do administrace', 'danger');
            $base->reroute('/login');
        }
    }

    public function getDashboard(\Base $base)
    {
        $this->checkAdmin($base);

        $user = new \models\user();
        $users = $user->find();

        $base->set('title', 'Administrace');
        $base->set('users', $users);
        $base->set('content', '/admin/dashboard.html');
        echo \Template::instance()->render('index.html');
    }

    public function getAddUser(\Base $base)
    {
        $this->checkAdmin($base);

        $base->set('title', 'Přidat uživatele');
        $base->set('content', '/admin/add_user.html');
        echo \Template::instance()->render('index.html');
    }

    public function postAddUser(\Base $base)
    {
        $this->checkAdmin($base);

        $user = new \models\user();
        $user->copyfrom($base->get('POST'));
        $user->save();

        \Flash::instance()->addMessage('Uživatel úspěšně přidán', 'success');
        $base->reroute('/admin/dashboard');
    }

    public function getEditUser(\Base $base)
    {
        $this->checkAdmin($base);

        $user = new \models\user();
        $user->load(['id=?', $base->get('PARAMS.id')]);

        if ($user->dry()) {
            \Flash::instance()->addMessage('Uživatel nenalezen', 'danger');
            $base->reroute('/admin/dashboard');
        }

        $base->set('title', 'Upravit uživatele');
        $base->set('user', $user);
        $base->set('content', '/admin/edit_user.html');
        echo \Template::instance()->render('index.html');
    }

    public function postEditUser(\Base $base)
    {
        $this->checkAdmin($base);

        $user = new \models\user();
        $user->load(['id=?', $base->get('PARAMS.id')]);

        if ($user->dry()) {
            \Flash::instance()->addMessage('Uživatel nenalezen', 'danger');
            $base->reroute('/admin/dashboard');
        }

        $user->copyfrom($base->get('POST'));
        $user->save();

        \Flash::instance()->addMessage('Uživatel úspěšně upraven', 'success');
        $base->reroute('/admin/dashboard');
    }

    public function getDeleteUser(\Base $base)
    {
        $this->checkAdmin($base);

        $user = new \models\user();
        $user->load(['id=?', $base->get('PARAMS.id')]);

        if (!$user->dry()) {
            $user->erase();
            \Flash::instance()->addMessage('Uživatel úspěšně smazán', 'success');
        } else {
            \Flash::instance()->addMessage('Uživatel nenalezen', 'danger');
        }

        $base->reroute('/admin/dashboard');
    }
}