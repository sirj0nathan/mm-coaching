<?php
namespace controllers;
class Install
{
    public function setup()
    {
       // \models\user::setup();
       // \models\user::setdown();
        \models\login::setup();
        \models\login::setdown();
        \models\diary::setup();
        \models\diary::setdown();
        \models\review::setup();
        \models\review::setdown();
        \Base::instance()->reroute('/');
    }
}