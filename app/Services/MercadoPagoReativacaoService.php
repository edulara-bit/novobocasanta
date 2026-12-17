<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ParceiroModel;
use App\Models\ReativacaoCampanhaModel;
use CodeIgniter\HTTP\CURLRequest;
use Config\Services;

class MercadoPagoReativacaoService
{
    protected string $accessToken;
    protected string $apiUrl = 'https://api.mercadopago.com';
    protected ?CURLRequest $client = null;
    protected ParceiroModel $parceiroModel;
    protected ReativacaoCampanhaModel $campanhaModel;

    public const PLANOS = [
        'bocasanta_anual' => [
            'titulo'        => 'Reativação Boca Santa Ofertas (Anual) + LineCash',
            'descricao'     => 'Até 60 ofertas ativas, página exclusiva, SEO no Google, botão WhatsApp e acesso habilitado ao LineCash.',
            'valor_total'   => 900.00,
            'parcela_12x'   => 75.00,
            'max_parcelas'  => 12,
            'ativa_linefast'=> false,
        ],
        'combo_linefast' => [
            'titulo'        => 'Combo Completo: Boca Santa Ilimitado + Loja Virtual Linefast + LineCash',
            'descricao'     => 'Ofertas ilimitadas no Boca Santa, Loja Virtual própria no Linefast, sincronização automática e LineCash.',
            'valor_total'   => 2400.00,
            'parcela_12x'   => 200.00,
            'max_parcelas'  => 12,
            'ativa_linefast'=> true,
        ],
    ];

    public function __construct()
    {
        $token = env('MERCADOPAGO_ACCESS_TOKEN')
            ?: env('MP_ACCESS_TOKEN')
            ?: getenv('MERCADOPAGO_ACCESS_TOKEN')
            ?: getenv('MP_ACCESS_TOKEN')
            ?: ($_ENV['MP_ACCESS_TOKEN'] ?? $_SERVER['MP_ACCESS_TOKEN'] ?? '');
        $this->accessToken   = trim((string)$token);
        $this->parceiroModel = new ParceiroModel();
        $this->campanhaModel = new ReativacaoCampanhaModel();
    }

    /**
     * Executa chamada REST direta à API do Mercado Pago via cURL nativo
     */
    protected function requestMp(string $method, string $endpoint, ?array $payload = null): array
    {
        $url = rtrim($this->apiUrl, '/') . '/' . ltrim($endpoint, '/');
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => strtoupper($method),
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->accessToken,
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        if ($payload !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }

        $rawBody  = curl_exec($ch);
        $curlErr  = curl_error($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($rawBody === false || $curlErr !== '') {
            throw new \RuntimeException('cURL: ' . ($curlErr ?: 'falha na conexão'));
        }

        return [
            'status' => $httpCode,
            'raw'    => (string)$rawBody,
            'body'   => json_decode((string)$rawBody, true) ?: [],
        ];
    }

    /**
     * Cria uma Preferência Checkout Pro no Mercado Pago aceitando Cartão até 12x e PIX
     */
    public function criarCheckout(array $campanha, object $parceiro, string $planoKey): array
    {
        if (!isset(self::PLANOS[$planoKey])) {
            return ['success' => false, 'message' => 'Plano selecionado é inválido.'];
        }

        $plano = self::PLANOS[$planoKey];
        $token = $campanha['rea_token'];
        $parId = (int)$parceiro->par_id;

        if (empty($this->accessToken) || str_starts_with($this->accessToken, 'TEST-LINEFAST')) {
            return [
                'success' => false,
                'message' => 'Token do Mercado Pago (MERCADOPAGO_ACCESS_TOKEN) não configurado no servidor.',
            ];
        }

        $payerEmail = filter_var((string)$parceiro->par_email, FILTER_VALIDATE_EMAIL)
            ? (string)$parceiro->par_email
            : "parceiro{$parId}@bocasantaofertas.com.br";

        $successUrl = base_url("reativar/{$token}?mp_status=approved");

        $payload = [
            'items' => [
                [
                    'id'          => $planoKey,
                    'title'       => mb_substr($plano['titulo'] . ' - ' . $parceiro->getNome(), 0, 250),
                    'description' => mb_substr($plano['descricao'], 0, 250),
                    'quantity'    => 1,
                    'currency_id' => 'BRL',
                    'unit_price'  => (float)$plano['valor_total'],
                ],
            ],
            'payer' => [
                'name'  => $parceiro->getNome(),
                'email' => $payerEmail,
            ],
            'payment_methods' => [
                'installments' => (int)$plano['max_parcelas'],
            ],
            'external_reference' => "reativacao|{$parId}|{$planoKey}|{$token}",
            'notification_url'   => base_url('api/reativacao/mp-webhook'),
            'back_urls'          => [
                'success' => $successUrl,
                'pending' => base_url("reativar/{$token}?mp_status=pending"),
                'failure' => base_url("reativar/{$token}?mp_status=failure"),
            ],
        ];

        if (str_starts_with($successUrl, 'https://')) {
            $payload['auto_return'] = 'approved';
        }

        try {
            $res = $this->requestMp('POST', '/checkout/preferences', $payload);
            $statusCode = $res['status'];
            $body = $res['body'];

            if (($statusCode === 200 || $statusCode === 201) && !empty($body['init_point'])) {
                $this->campanhaModel->update($campanha['rea_id'], [
                    'rea_status'           => 'iniciou_checkout',
                    'rea_plano_escolhido'  => $planoKey,
                    'rea_mp_preference_id' => (string)($body['id'] ?? ''),
                    'rea_ultimo_contato_em'=> date('Y-m-d H:i:s'),
                ]);

                return [
                    'success'      => true,
                    'checkout_url' => $body['init_point'],
                    'preference_id'=> $body['id'] ?? '',
                ];
            }

            log_message('error', '[MP Reativação] Erro ao criar preferência: HTTP ' . $statusCode . ' | ' . $res['raw']);
            $mpMsg = $body['message'] ?? $body['error'] ?? "HTTP {$statusCode}";
            return [
                'success' => false,
                'message' => "Não foi possível gerar o link de pagamento ({$mpMsg}). Tente novamente ou fale com o Lowel no WhatsApp.",
            ];
        } catch (\Throwable $e) {
            log_message('error', '[MP Reativação] Exceção: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Erro de comunicação com o Mercado Pago: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Processa notificação Webhook de pagamento aprovado do Mercado Pago
     */
    public function processarWebhook(array $payload): array
    {
        $type = $payload['type'] ?? $payload['topic'] ?? '';
        $paymentId = $payload['data']['id'] ?? $payload['id'] ?? null;

        if (empty($paymentId) || ($type !== '' && !in_array($type, ['payment', 'merchant_order'], true))) {
            return ['status' => 'ignored', 'reason' => 'Not a payment event'];
        }

        if (empty($this->accessToken)) {
            return ['status' => 'error', 'reason' => 'Missing MP access token'];
        }

        try {
            $res = $this->requestMp('GET', "/v1/payments/{$paymentId}");
            if ($res['status'] !== 200) {
                return ['status' => 'error', 'reason' => 'MP HTTP ' . $res['status']];
            }

            $payment = $res['body'];
            $status  = $payment['status'] ?? '';
            $extRef  = (string)($payment['external_reference'] ?? '');

            if (!str_starts_with($extRef, 'reativacao|')) {
                return ['status' => 'ignored', 'reason' => 'Not a reativacao reference'];
            }

            if ($status !== 'approved') {
                return ['status' => 'pending', 'mp_status' => $status];
            }

            $parts = explode('|', $extRef);
            $parceiroId = (int)($parts[1] ?? 0);
            $planoKey   = (string)($parts[2] ?? 'bocasanta_anual');
            $token      = (string)($parts[3] ?? '');
            $valorPago  = (float)($payment['transaction_amount'] ?? 0);

            if ($parceiroId > 0) {
                $updateParceiro = ['par_ativo' => 'ativo'];
                if ($planoKey === 'combo_linefast') {
                    $updateParceiro['linefast_ativo'] = 1;
                }
                $this->parceiroModel->update($parceiroId, $updateParceiro);
            }

            $campanha = $token ? $this->campanhaModel->findByToken($token) : $this->campanhaModel->findByParceiro($parceiroId);
            if ($campanha) {
                $this->campanhaModel->update($campanha['rea_id'], [
                    'rea_status'         => 'convertido',
                    'rea_plano_escolhido'=> $planoKey,
                    'rea_valor_pago'     => $valorPago,
                    'rea_mp_payment_id'  => (string)$paymentId,
                    'rea_convertido_em'  => date('Y-m-d H:i:s'),
                ]);
            }

            // Notifica equipe comercial por e-mail
            try {
                $parceiro = $this->parceiroModel->find($parceiroId);
                $nomeEmpresa = $parceiro ? $parceiro->getNome() : "Parceiro #{$parceiroId}";
                $emailSvc = new EmailService();
                $emailSvc->send(
                    to: ['vendas@bocasantaofertas.com.br', 'loweltrevisan@gmail.com'],
                    subject: "[Reativação Paga] {$nomeEmpresa} - R$ " . number_format($valorPago, 2, ',', '.'),
                    htmlBody: "<h2>Nova Reativação Confirmada!</h2><p><strong>Empresa:</strong> {$nomeEmpresa}</p><p><strong>Plano:</strong> {$planoKey}</p><p><strong>Valor Pago:</strong> R$ " . number_format($valorPago, 2, ',', '.') . "</p><p>A conta já foi ativada automaticamente no portal.</p>",
                    fromEmail: 'contato@bocasantaofertas.com.br',
                    fromName: 'Boca Santa Ofertas'
                );
            } catch (\Throwable $e) {
                log_message('warning', '[MP Reativação] Falha ao enviar e-mail de notificação: ' . $e->getMessage());
            }

            // Dispara webhook opcional para o n8n enviar boas-vindas no WhatsApp
            $n8nWebhook = (string)(getenv('N8N_REATIVACAO_PAGO_WEBHOOK') ?: '');
            if (!empty($n8nWebhook)) {
                try {
                    Services::curlrequest(['timeout' => 5, 'http_errors' => false])->post($n8nWebhook, [
                        'json' => [
                            'parceiro_id' => $parceiroId,
                            'plano'       => $planoKey,
                            'valor_pago'  => $valorPago,
                            'whatsapp'    => $campanha['rea_whatsapp'] ?? '',
                            'token'       => $token,
                        ],
                    ]);
                } catch (\Throwable $e) {}
            }

            return ['status' => 'approved', 'parceiro_id' => $parceiroId, 'plano' => $planoKey];
        } catch (\Throwable $e) {
            log_message('error', '[MP Reativação] Erro ao processar webhook: ' . $e->getMessage());
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
