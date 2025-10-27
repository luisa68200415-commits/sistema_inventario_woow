php name=app/core/Controller.php
<?php

class Controller
{
    // Puede agregar lógica común para todos los controladores aquí
    public function model($model)
    {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    public function view($view, $data = [])
    {
        require_once '../app/views/' . $view . '.php';
    }
}
