@extends('layouts.public')

@section('content')
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="mb-8">
            <a href="{{ route('landing') }}" class="flex items-center gap-2 text-dark-500 hover:text-primary-600 transition-colors">
                <span class="material-icons-round">arrow_back</span>
                Voltar
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <div class="flex items-center gap-3 mb-8 border-b border-slate-100 pb-6">
                    <span class="w-10 h-10 rounded-full bg-primary-100 flex items-center justify-center text-primary-600 font-bold">1</span>
                    <h2 class="font-display text-2xl font-bold">Finalizar Compra</h2>
                </div>

                <form action="{{ route('checkout.processar') }}" method="POST" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="plano_id" value="{{ $plano->id }}">

                    <!-- Dados Pessoais -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <span class="material-icons-round text-primary-500">person</span>
                            Dados Pessoais
                        </h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                                <input type="text" name="nome" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500" placeholder="Seu nome completo">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500" placeholder="seu@email.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                                <input type="tel" name="telefone" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500" placeholder="(11) 99999-9999">
                            </div>
                        </div>
                    </div>

                    <!-- Endereço (Conditional) -->
                    @if($plano->precisa_frete)
                    <div class="mb-8 p-6 bg-slate-50 rounded-xl border border-slate-200">
                        <h3 class="text-lg font-semibold mb-4 flex items-center gap-2">
                            <span class="material-icons-round text-primary-500">local_shipping</span>
                            Endereço de Entrega
                        </h3>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                                <div class="flex gap-2">
                                    <input type="text" name="cep" id="cep" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500" placeholder="00000-000">
                                    <button type="button" onclick="calcularFrete()" class="px-3 bg-primary-600 text-white rounded-lg hover:bg-primary-700">
                                        <span class="material-icons-round text-sm">search</span>
                                    </button>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Rua</label>
                                <input type="text" name="rua" required class="w-full rounded-lg border-gray-300 focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <!-- More address fields... -->
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="w-full py-4 bg-primary-600 text-white font-bold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-500/25 transition-all">
                        Ir para Pagamento
                    </button>
                </form>
            </div>

            <!-- Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sticky top-24">
                    <h3 class="font-display text-xl font-bold mb-6">Resumo</h3>
                    
                    <div class="flex items-start gap-4 mb-6 pb-6 border-b border-slate-100">
                        <div class="w-16 h-20 bg-slate-100 rounded-lg flex items-center justify-center">
                            <span class="material-icons-round text-3xl text-primary-300">book</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-dark-900">{{ $plano->nome }}</h4>
                            <p class="text-sm text-dark-500 line-clamp-2">{{ $plano->descricao }}</p>
                        </div>
                    </div>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-dark-600">
                            <span>Subtotal</span>
                            <span>R$ {{ number_format($plano->preco, 2, ',', '.') }}</span>
                        </div>
                        @if($plano->precisa_frete)
                        <div class="flex justify-between text-dark-600">
                            <span>Frete</span>
                            <span id="freteValor">--</span>
                        </div>
                        @endif
                        <div class="flex justify-between text-lg font-bold text-dark-900 pt-4 border-t border-slate-100">
                            <span>Total</span>
                            <span id="totalValue">R$ {{ number_format($plano->preco, 2, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-xs text-green-600 bg-green-50 p-3 rounded-lg">
                        <span class="material-icons-round text-sm">lock</span>
                        Pagamento 100% Seguro via Mercado Pago
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
async function calcularFrete() {
    const cep = document.getElementById('cep').value;
    if(cep.length < 8) return;

    // Simulate API call
    // In real implementation:
    // const res = await fetch('/checkout/calcular-frete', { ... });
    
    document.getElementById('freteValor').innerText = 'R$ 25,50';
    // Update total logic...
}
</script>
@endpush
@endsection
