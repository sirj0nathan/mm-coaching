<?php

namespace controllers;

class diary
{
    private function checkUser(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            \Flash::instance()->addMessage('Pro přístup k deníku se musíte přihlásit', 'warning');
            $base->reroute('/login');
        }
    }

    public function getIndex(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $entries = $diary->find(['user_id=?', $base->get('SESSION.uid')], ['order' => 'created_at DESC']);

        $base->set('title', 'Můj deník');
        $base->set('entries', $entries);
        $base->set('content', '/diary/index.html');
        echo \Template::instance()->render('index.html');
    }

    public function getAdd(\Base $base)
    {
        $this->checkUser($base);

        $base->set('title', 'Nový záznam do deníku');
        $base->set('content', '/diary/add.html');
        echo \Template::instance()->render('index.html');
    }

    public function postAdd(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $diary->user_id = $base->get('SESSION.uid');
        $diary->title = $base->get('POST.title');
        $diary->content = $base->get('POST.content');
        $diary->save();

        \Flash::instance()->addMessage('Záznam úspěšně přidán do deníku', 'success');
        $base->reroute('/diary');
    }

    public function getView(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $entry = $diary->findone(['id=? AND user_id=?', $base->get('PARAMS.id'), $base->get('SESSION.uid')]);

        if ($entry->dry()) {
            \Flash::instance()->addMessage('Záznam nenalezen', 'danger');
            $base->reroute('/diary');
        }

        $base->set('title', $entry->title);
        $base->set('entry', $entry);
        $base->set('content', '/diary/view.html');
        echo \Template::instance()->render('index.html');
    }

    public function getEdit(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $entry = $diary->findone(['id=? AND user_id=?', $base->get('PARAMS.id'), $base->get('SESSION.uid')]);

        if ($entry->dry()) {
            \Flash::instance()->addMessage('Záznam nenalezen', 'danger');
            $base->reroute('/diary');
        }

        $base->set('title', 'Upravit záznam');
        $base->set('entry', $entry);
        $base->set('content', '/diary/edit.html');
        echo \Template::instance()->render('index.html');
    }

    public function postEdit(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $entry = $diary->findone(['id=? AND user_id=?', $base->get('PARAMS.id'), $base->get('SESSION.uid')]);

        if ($entry->dry()) {
            \Flash::instance()->addMessage('Záznam nenalezen', 'danger');
            $base->reroute('/diary');
        }

        $entry->title = $base->get('POST.title');
        $entry->content = $base->get('POST.content');
        $entry->save();

        \Flash::instance()->addMessage('Záznam úspěšně upraven', 'success');
        $base->reroute('/diary');
    }

    public function getDelete(\Base $base)
    {
        $this->checkUser($base);

        $diary = new \models\diary();
        $entry = $diary->findone(['id=? AND user_id=?', $base->get('PARAMS.id'), $base->get('SESSION.uid')]);

        if (!$entry->dry()) {
            $entry->erase();
            \Flash::instance()->addMessage('Záznam úspěšně smazán', 'success');
        } else {
            \Flash::instance()->addMessage('Záznam nenalezen', 'danger');
        }

        $base->reroute('/diary');
    }
}