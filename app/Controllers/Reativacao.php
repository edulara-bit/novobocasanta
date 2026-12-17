<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\ParceiroModel;
use App\Models\ProdutoModel;
use App\Models\ReativacaoCampanhaModel;
use App\Services\MercadoPagoReativacaoService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Reativacao extends BaseController
{
    protected ReativacaoCampanhaModel $campanhaModel;
    protected ParceiroModel $parceiroModel;
    protected ProdutoModel $produtoModel;
    protected MercadoPagoReativacaoService $mpService;

    public function __construct()
    {
        $this->campanhaModel = new ReativacaoCampanhaModel();
        $this->parceiroModel = new ParceiroModel();
        $this->produtoModel  = new ProdutoModel();
        $this->mpService     = new MercadoPagoReativacaoService();
    }

    /**
     * Página personalizada de relatório de resultados e reativação para o ex-cliente
     */
    public function index(string $token)
    {
        $campanha = $this->campanhaModel->findByToken($token);
        if (!$campanha) {
            throw PageNotFoundException::forPageNotFound('Link de relatório não encontrado ou expirado.');
        }

        $parceiro = $this->parceiroModel->find((int)$campanha['rea_parceiro_id']);
        if (!$parceiro) {
            throw PageNotFoundException::forPageNotFound('Empresa não encontrada.');
        }

        // Registra abertura da página se ainda estava pendente ou enviado_1
        if (in_array($campanha['rea_status'], ['pendente', 'enviado_1'], true)) {
            $this->campanhaModel->update($campanha['rea_id'], [
                'rea_status'   => 'abriu_pagina',
                'rea_abriu_em' => date('Y-m-d H:i:s'),
            ]);
            $campanha['rea_status'] = 'abriu_pagina';
        }

        // Busca até 4 ofertas reais deste parceiro para exibir como prova viva na página
        $ofertas = $this->produtoModel->getOfertas([
            'parceiro_id' => $parceiro->par_id,
            'ordem'       => 'mais_vistos',
        ], 4);

        $ofertaCampea = null;
        if (!empty($campanha['rea_oferta_campea_id'])) {
            $ofertaCampea = $this->produtoModel->getDetalhesOferta((int)$campanha['rea_oferta_campea_id']);
        }
        if (!$ofertaCampea && !empty($ofertas)) {
            $ofertaCampea = $ofertas[0];
        }

        $mpStatus      = (string)($this->request->getGet('mp_status') ?? '');
        $preapprovalId = (string)($this->request->getGet('preapproval_id') ?? '');

        // Se o cliente acabou de voltar do Mercado Pago após autorizar a assinatura, valida imediatamente
        if (!empty($preapprovalId) && $campanha['rea_status'] !== 'convertido') {
            $this->mpService->processarWebhook([
                'type' => 'subscription_preapproval',
                'id'   => $preapprovalId,
            ]);
            $campanha = $this->campanhaModel->findByToken($token) ?: $campanha;
        }

        return view('reativacao/index', [
            'title'        => 'Relatório de Resultados - ' . $parceiro->getNome() . ' | Boca Santa Ofertas',
            'campanha'     => $campanha,
            'parceiro'     => $parceiro,
            'ofertas'      => $ofertas,
            'ofertaCampea' => $ofertaCampea,
            'planos'       => MercadoPagoReativacaoService::PLANOS,
            'mpStatus'     => $mpStatus,
        ]);
    }

    /**
     * Inicia o checkout Mercado Pago (Cartão até 12x ou PIX)
     */
    public function iniciarCheckout(string $token)
    {
        $campanha = $this->campanhaModel->findByToken($token);
        if (!$campanha) {
            throw PageNotFoundException::forPageNotFound('Link de relatório não encontrado.');
        }

        $parceiro = $this->parceiroModel->find((int)$campanha['rea_parceiro_id']);
        if (!$parceiro) {
            return redirect()->back()->with('error', 'Empresa não encontrada.');
        }

        $planoKey   = (string)$this->request->getPost('plano');
        $modalidade = (string)($this->request->getPost('modalidade') ?: 'assinatura');

        $res = $modalidade === 'pix'
            ? $this->mpService->criarCheckoutPix($campanha, $parceiro, $planoKey)
            : $this->mpService->criarAssinatura($campanha, $parceiro, $planoKey);

        if (!empty($res['success']) && !empty($res['checkout_url'])) {
            return redirect()->to($res['checkout_url']);
        }

        return redirect()->to(base_url("reativar/{$token}#planos-reativacao"))
            ->with('error', $res['message'] ?? 'Não foi possível iniciar o pagamento.');
    }
}
