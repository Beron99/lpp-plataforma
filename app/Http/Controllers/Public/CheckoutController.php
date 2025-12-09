<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Plano;
use App\Models\Pedido;
use App\Models\Membro;
use App\Services\MercadoPagoService;
use App\Services\MelhorEnvioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CheckoutController extends Controller
{
    protected MercadoPagoService $mercadoPago;
    protected MelhorEnvioService $melhorEnvio;

    public function __construct(MercadoPagoService $mercadoPago, MelhorEnvioService $melhorEnvio)
    {
        $this->mercadoPago = $mercadoPago;
        $this->melhorEnvio = $melhorEnvio;
    }

    public function show(Plano $plano)
    {
        return view('public.checkout', compact('plano'));
    }

    public function calcularFrete(Request $request)
    {
        $request->validate(['cep' => 'required|string|min:8']);
        
        $cep = preg_replace('/\D/', '', $request->cep);
        $frete = $this->melhorEnvio->calcularFrete($cep);

        return response()->json($frete);
    }

    public function processar(Request $request)
    {
        $dados = $request->validate([
            'plano_id' => 'required|exists:planos,id',
            'nome' => 'required|string|max:255',
            'email' => 'required|email',
            'telefone' => 'required|string',
            'cep' => 'nullable|string',
            'rua' => 'nullable|string',
            'numero' => 'nullable|string',
            'complemento' => 'nullable|string',
            'bairro' => 'nullable|string',
            'cidade' => 'nullable|string',
            'estado' => 'nullable|string',
        ]);
        
        $plano = Plano::findOrFail($dados['plano_id']);
        
        // Verificar se membro já existe
        $membro = Membro::where('email', $dados['email'])->first();
        
        if (!$membro) {
            // Criar novo membro (pendente até pagamento)
            $membro = Membro::create([
                'nome' => $dados['nome'],
                'email' => $dados['email'],
                'telefone' => $dados['telefone'],
                'senha' => Hash::make(substr($dados['telefone'], -6)), // Senha temporária
                'plano_id' => $plano->id,
                'status' => 'pendente',
                'data_compra' => now(),
            ]);
        }
        
        // Calcular valor total
        $valorFrete = 0;
        if ($plano->precisa_frete && !empty($dados['cep'])) {
            $frete = $this->melhorEnvio->calcularFrete($dados['cep']);
            $valorFrete = $frete['valor'] ?? 0;
        }
        
        // Criar pedido
        $pedido = Pedido::create([
            'membro_id' => $membro->id,
            'plano_id' => $plano->id,
            'valor_plano' => $plano->preco,
            'valor_frete' => $valorFrete,
            'valor_total' => $plano->preco + $valorFrete,
            'status_pagamento' => 'pendente',
            'status_entrega' => $plano->precisa_frete ? 'pendente' : null,
            'endereco_cep' => $dados['cep'] ?? null,
            'endereco_rua' => $dados['rua'] ?? null,
            'endereco_numero' => $dados['numero'] ?? null,
            'endereco_complemento' => $dados['complemento'] ?? null,
            'endereco_bairro' => $dados['bairro'] ?? null,
            'endereco_cidade' => $dados['cidade'] ?? null,
            'endereco_estado' => $dados['estado'] ?? null,
        ]);
        
        // Criar preferência de pagamento
        $preference = $this->mercadoPago->createPreference([
            'titulo' => $plano->nome,
            'valor' => $pedido->valor_total,
            'nome' => $membro->nome,
            'email' => $membro->email,
            'pedido_id' => $pedido->id,
        ]);
        
        // Em produção, redirecionar para o Mercado Pago
        // Por hora, simular sucesso
        if (isset($preference['init_point'])) {
            // return redirect($preference['init_point']);
        }
        
        // Simular pagamento aprovado (para desenvolvimento)
        $pedido->update(['status_pagamento' => 'pago']);
        $membro->update(['status' => 'ativo']);

        return redirect()->route('checkout.sucesso', ['pedido' => $pedido->id]);
    }

    public function sucesso($pedidoId)
    {
        $pedido = Pedido::with(['membro', 'plano'])->findOrFail($pedidoId);
        return view('public.checkout-success', compact('pedido'));
    }
}
