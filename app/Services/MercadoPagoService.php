<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MercadoPagoService
{
    protected string $accessToken;
    protected string $baseUrl = 'https://api.mercadopago.com';

    public function __construct()
    {
        $this->accessToken = config('services.mercadopago.access_token', '');
    }

    /**
     * Criar preferência de pagamento
     */
    public function createPreference(array $data): array
    {
        // Em produção, usar a API real
        // Por enquanto, retornar mock para desenvolvimento
        
        if (empty($this->accessToken)) {
            return $this->mockPreference($data);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/checkout/preferences', [
            'items' => [
                [
                    'title' => $data['titulo'],
                    'quantity' => 1,
                    'unit_price' => (float) $data['valor'],
                ]
            ],
            'payer' => [
                'name' => $data['nome'] ?? '',
                'email' => $data['email'] ?? '',
            ],
            'back_urls' => [
                'success' => route('checkout.sucesso', ['pedido' => $data['pedido_id'] ?? 0]),
                'failure' => route('landing'),
                'pending' => route('landing'),
            ],
            'auto_return' => 'approved',
            'external_reference' => (string) ($data['pedido_id'] ?? 0),
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return ['error' => $response->body()];
    }

    /**
     * Verificar status do pagamento
     */
    public function getPaymentStatus(string $paymentId): array
    {
        if (empty($this->accessToken)) {
            return ['status' => 'approved']; // Mock
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
        ])->get($this->baseUrl . '/v1/payments/' . $paymentId);

        if ($response->successful()) {
            return $response->json();
        }

        return ['error' => $response->body()];
    }

    /**
     * Mock para desenvolvimento
     */
    protected function mockPreference(array $data): array
    {
        return [
            'id' => 'MOCK_PREF_' . uniqid(),
            'init_point' => 'https://www.mercadopago.com.br/checkout/v1/redirect?pref_id=mock',
            'sandbox_init_point' => 'https://sandbox.mercadopago.com.br/checkout/v1/redirect?pref_id=mock',
        ];
    }
}
