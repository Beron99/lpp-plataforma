<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MelhorEnvioService
{
    protected string $token;
    protected string $baseUrl;

    public function __construct()
    {
        $this->token = config('services.melhorenvio.token', '');
        $this->baseUrl = config('services.melhorenvio.sandbox', true) 
            ? 'https://sandbox.melhorenvio.com.br/api/v2/me'
            : 'https://melhorenvio.com.br/api/v2/me';
    }

    /**
     * Calcular frete
     */
    public function calcularFrete(string $cepDestino, array $pacote = []): array
    {
        if (empty($this->token)) {
            return $this->mockFrete($cepDestino);
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post($this->baseUrl . '/shipment/calculate', [
            'from' => [
                'postal_code' => config('services.melhorenvio.cep_origem', '01310100'),
            ],
            'to' => [
                'postal_code' => $cepDestino,
            ],
            'products' => [
                [
                    'id' => '1',
                    'width' => $pacote['largura'] ?? 20,
                    'height' => $pacote['altura'] ?? 10,
                    'length' => $pacote['comprimento'] ?? 25,
                    'weight' => $pacote['peso'] ?? 0.5,
                    'insurance_value' => $pacote['valor'] ?? 79,
                    'quantity' => 1,
                ]
            ],
        ]);

        if ($response->successful()) {
            $options = $response->json();
            // Retornar a opção mais barata
            $cheapest = collect($options)->filter(fn($o) => !isset($o['error']))->sortBy('price')->first();
            
            return [
                'valor' => $cheapest['price'] ?? 0,
                'prazo' => $cheapest['delivery_time'] ?? 0,
                'transportadora' => $cheapest['company']['name'] ?? 'Correios',
                'servico' => $cheapest['name'] ?? 'PAC',
            ];
        }

        return $this->mockFrete($cepDestino);
    }

    /**
     * Mock para desenvolvimento
     */
    protected function mockFrete(string $cep): array
    {
        // Simular cálculo baseado no CEP
        $regiao = substr($cep, 0, 1);
        $valores = [
            '0' => 18.90, '1' => 18.90, // SP
            '2' => 22.50, '3' => 24.00, // RJ, MG
            '4' => 28.50, '5' => 32.00, // BA, PE
            '6' => 35.00, '7' => 38.00, // CE, PA
            '8' => 25.00, '9' => 28.00, // PR, RS
        ];

        return [
            'valor' => $valores[$regiao] ?? 25.00,
            'prazo' => rand(5, 12),
            'transportadora' => 'Correios',
            'servico' => 'PAC',
        ];
    }

    /**
     * Gerar etiqueta de envio
     */
    public function gerarEtiqueta(array $pedido): array
    {
        // Implementação futura
        return [
            'codigo_rastreio' => 'BR' . rand(100000000, 999999999) . 'XX',
            'etiqueta_url' => '#',
        ];
    }
}
