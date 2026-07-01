<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; //importa a classe Request para que possamos utilizá-la no método index

class HomeController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Olá! Agora minha API está retornando JSON! 🎉',
            'status' => 'success'
        ]);
    }
}
