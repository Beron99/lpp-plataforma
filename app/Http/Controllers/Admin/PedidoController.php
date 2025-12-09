<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Membro;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with(['membro', 'plano'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.pedido.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['membro', 'plano']);
        return view('admin.pedido.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        return view('admin.pedido.edit', compact('pedido'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $data = $request->validate([
            'status_pagamento' => 'required|in:pendente,pago,cancelado,reembolsado',
            'status_entrega' => 'nullable|in:pendente,enviado,entregue',
            'codigo_rastreio' => 'nullable|string',
        ]);
        
        $pedido->update($data);
        
        // Se pagamento aprovado, ativar membro
        if ($data['status_pagamento'] === 'pago' && $pedido->membro) {
            $pedido->membro->update(['status' => 'ativo']);
        }
        
        return redirect()->route('admin.pedidos.index')->with('success', 'Pedido atualizado com sucesso!');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('admin.pedidos.index')->with('success', 'Pedido removido com sucesso!');
    }
}
