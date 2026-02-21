<?php

class Controller 
{
    public function view($view, $viewData = []) 
    {
        extract($viewData);

        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new Exception('View does not exist');
        }
        require_once $viewFile;
    }
}