<?php

namespace controllers;

class home
{
    public function getIndex(\Base $base)
    {
        // Načtení schválených recenzí pro zobrazení na hlavní stránce
        $review = new \models\review();
        $reviews = $review->find(['is_approved=?', true], ['order' => 'created_at DESC', 'limit' => 6]);

        $base->set('title', 'Fitness Coaching - Domovská stránka');
        $base->set('reviews', $reviews);
        $base->set('content', '/home/index.html');
        echo \Template::instance()->render('index.html');
    }

    public function getAbout(\Base $base)
    {
        $base->set('title', 'O nás');
        $base->set('content', '/home/about.html');
        echo \Template::instance()->render('index.html');
    }

    public function getServices(\Base $base)
    {
        $base->set('title', 'Naše služby');
        $base->set('content', '/home/services.html');
        echo \Template::instance()->render('index.html');
    }

    public function getPrices(\Base $base)
    {
        $base->set('title', 'Ceník');
        $base->set('content', '/home/prices.html');
        echo \Template::instance()->render('index.html');
    }

    public function getContact(\Base $base)
    {
        $base->set('title', 'Kontakt');
        $base->set('content', '/home/contact.html');
        echo \Template::instance()->render('index.html');
    }

    public function postContact(\Base $base)
    {
        // Zpracování kontaktního formuláře
        $name = $base->get('POST.name');
        $email = $base->get('POST.email');
        $message = $base->get('POST.message');

        // Zde můžete přidat odeslání emailu
        // mail($to, $subject, $message, $headers);

        \Flash::instance()->addMessage('Vaše zpráva byla odeslána. Brzy se vám ozveme!', 'success');
        $base->reroute('/contact');
    }

    public function getGallery(\Base $base)
    {
        $base->set('title', 'Galerie');
        $base->set('content', '/home/gallery.html');
        echo \Template::instance()->render('index.html');
    }
}