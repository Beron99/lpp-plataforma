<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\Audiobook;
use App\Models\Obra;
use App\Models\Membro;
use App\Models\Pedido;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'membros' => Membro::count(),
            'membros_ativos' => Membro::where('status', 'ativo')->count(),
            'ebooks' => Ebook::count(),
            'audiobooks' => Audiobook::count(),
            'obras' => Obra::count(),
            'pedidos' => Pedido::count(),
            'pedidos_pendentes' => Pedido::where('status_pagamento', 'pendente')->count(),
            'receita_total' => Pedido::where('status_pagamento', 'pago')->sum('valor_total') ?? 0,
        ];
        
        // Últimos pedidos
        $ultimosPedidos = Pedido::with(['membro', 'plano'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Últimos membros
        $ultimosMembros = Membro::with('plano')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'ultimosPedidos', 'ultimosMembros'));
    }
}
