<?php

namespace App\Http\Controllers;

// Controlador del panel principal del prototipo.
// En esta primera versión solo muestra el acceso y el rol del usuario.
class PanelController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
}
