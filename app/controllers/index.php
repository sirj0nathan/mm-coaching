<?php

namespace controllers;

class index
{
    public function index(\Base $base)
    {
        // Načtení schválených recenzí pro zobrazení na hlavní stránce
        $review = new \models\review();
        $reviews = $review->find(['is_approved=?', true], ['order' => 'created_at DESC', 'limit' => 6]);

        $base->set('title', 'Fitness Coaching - Domovská stránka');
        $base->set('reviews', $reviews);
        $base->set('content', '/home/index.html');
        echo \Template::instance()->render('index.html');
    }
}