<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/usuario.php';

class HomeController extends Controller
{
    public function index()
    {
        // Exemplo de dados do model

        $usuario = new Usuario();

        $data = $usuario->getUserData();

        // Retornar a view do home
        $this->view('home/index', $data);
    }

    public function sobre()
    {
        $this->view('home/sobre');
    }
}