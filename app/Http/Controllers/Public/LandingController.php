<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use App\Models\Obra;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Carregar dados dinâmicos se necessário, ou apenas exibir a view estática por enquanto
        $planos = Plano::where('status', 'ativo')->get();
        // Se não houver planos no banco ainda, podemos passar dados mockados ou vazios
        // mas idealmente rodaríamos um seeder.
        
        return view('public.landing', compact('planos'));
    }
}
