<?php

namespace controllers;

class review
{
    private function checkUser(\Base $base)
    {
        if (!$base->get('SESSION.uid')) {
            \Flash::instance()->addMessage('Pro psaní recenze se musíte přihlásit', 'warning');
            $base->reroute('/login');
        }
    }

    public function getIndex(\Base $base)
    {
        // Zobrazení všech schválených recenzí
        $review = new \models\review();
        $reviews = $review->find(['is_approved=?', true], ['order' => 'created_at DESC']);

        $base->set('title', 'Recenze klientů');
        $base->set('reviews', $reviews);
        $base->set('content', '/review/index.html');
        echo \Template::instance()->render('index.html');
    }

    public function getAdd(\Base $base)
    {
        $this->checkUser($base);

        $base->set('title', 'Napsat recenzi');
        $base->set('content', '/review/add.html');
        echo \Template::instance()->render('index.html');
    }

    public function postAdd(\Base $base)
    {
        $this->checkUser($base);

        $review = new \models\review();
        $review->user_id = $base->get('SESSION.uid');
        $review->rating = $base->get('POST.rating');
        $review->title = $base->get('POST.title');
        $review->content = $base->get('POST.content');
        $review->save();

        \Flash::instance()->addMessage('Vaše recenze byla odeslána ke schválení', 'success');
        $base->reroute('/review');
    }

    public function getMyReviews(\Base $base)
    {
        $this->checkUser($base);

        $review = new \models\review();
        $reviews = $review->find(['user_id=?', $base->get('SESSION.uid')], ['order' => 'created_at DESC']);

        $base->set('title', 'Moje recenze');
        $base->set('reviews', $reviews);
        $base->set('content', '/review/my_reviews.html');
        echo \Template::instance()->render('index.html');
    }

    // Admin funkce pro správu recenzí
    public function getManage(\Base $base)
    {
        if (!$base->get('SESSION.uid') || !$base->get('SESSION.is_admin')) {
            \Flash::instance()->addMessage('Nemáte oprávnění', 'danger');
            $base->reroute('/');
        }

        $review = new \models\review();
        $pendingReviews = $review->find(['is_approved=?', false], ['order' => 'created_at DESC']);
        $approvedReviews = $review->find(['is_approved=?', true], ['order' => 'created_at DESC', 'limit' => 20]);

        $base->set('title', 'Správa recenzí');
        $base->set('pendingReviews', $pendingReviews);
        $base->set('approvedReviews', $approvedReviews);
        $base->set('content', '/review/manage.html');
        echo \Template::instance()->render('index.html');
    }

    public function getApprove(\Base $base)
    {
        if (!$base->get('SESSION.uid') || !$base->get('SESSION.is_admin')) {
            \Flash::instance()->addMessage('Nemáte oprávnění', 'danger');
            $base->reroute('/');
        }

        $review = new \models\review();
        $review->load(['id=?', $base->get('PARAMS.id')]);

        if (!$review->dry()) {
            $review->is_approved = true;
            $review->save();
            \Flash::instance()->addMessage('Recenze schválena', 'success');
        }

        $base->reroute('/review/manage');
    }

    public function getReject(\Base $base)
    {
        if (!$base->get('SESSION.uid') || !$base->get('SESSION.is_admin')) {
            \Flash::instance()->addMessage('Nemáte oprávnění', 'danger');
            $base->reroute('/');
        }

        $review = new \models\review();
        $review->load(['id=?', $base->get('PARAMS.id')]);

        if (!$review->dry()) {
            $review->erase();
            \Flash::instance()->addMessage('Recenze zamítnuta a smazána', 'success');
        }

        $base->reroute('/review/manage');
    }
}