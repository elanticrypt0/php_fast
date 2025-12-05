<?php

namespace app\controllers;

class HomeController extends BaseController
{

    public function index()
    {
        $this->renderWithLayout('welcome', ['message' => '¡Vas a hacer cosas increíbles!'], 'Inicio - Flight PHP App');
    }

    public function hello($name)
    {
        //echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
        $this->renderWithLayout('hello', [
            'name' => $name
        ], 'Hello - Flight PHP App');
    }

}