<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ParceiroModel;
use App\Models\ReativacaoCampanhaModel;
use App\Services\MercadoPagoReativacaoService;
use Config\Database;

class ReativacaoApi extends BaseController
{
    protected ReativacaoCampanhaModel $campanhaModel;
    protected ParceiroModel $parceiroModel;

    public function __construct()
    {
        $this->campanhaModel = new ReativacaoCampanhaModel();
        $this->parceiroModel = new ParceiroModel();
    }

    /**
     * Valida chave secreta do n8n via Header X-Api-Key ou query ?api_key=
     */
    protected function isAuthorized(): bool
    {
        $expected = (string)(getenv('N8N_API_KEY') ?: 'bocasanta_n8n_2026');
        $provided = (string)($this->request->getHeaderLine('X-Api-Key') ?: $this->request->getGet('api_key'));
        return $provided !== '' && hash_equals($expected, $provided);
    }

    /**
     * GET /api/reativacao/lote?onda=1&limit=50
     * Retorna os próximos contatos pendentes para disparo no n8n via WhatsApp Cloud API
     */
    public function lote()
    {
        if (!$this->isAuthorized()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $onda       = (int)($this->request->getGet('onda') ?? 1);
        $limit      = min(100, max(1, (int)($this->request->getGet('limit') ?? 50)));
        $parceiroId = (int)($this->request->getGet('parceiro_id') ?? 0);

        $db = Database::connect();
        $builder = $db->table('tb_reativacao_campanha as r')
            ->select('r.*, p.par_nome, p.par_apelido, p.par_email')
            ->join('tb_parceiros as p', 'p.par_id = r.rea_parceiro_id', 'inner')
            ->where('r.rea_whatsapp IS NOT NULL', null, false)
            ->where('r.rea_whatsapp !=', '');

        if ($parceiroId > 0) {
            $builder->where('r.rea_parceiro_id', $parceiroId);
        } else {
            $builder->where('r.rea_status', 'pendente')
                ->where('r.rea_onda', $onda);
        }

        $rows = $builder->orderBy('r.rea_total_visitas', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $leads = [];
        foreach ($rows as $r) {
            $leads[] = [
                'rea_id'          => (int)$r['rea_id'],
                'parceiro_id'     => (int)$r['rea_parceiro_id'],
                'empresa'         => trim((string)$r['par_nome']),
                'whatsapp'        => $r['rea_whatsapp'],
                'onda'            => (int)$r['rea_onda'],
                'total_ofertas'   => (int)$r['rea_total_ofertas'],
                'total_visitas'   => (int)$r['rea_total_visitas'],
                'visitas_fmt'     => number_format((int)$r['rea_total_visitas'], 0, ',', '.'),
                'oferta_campea'   => $r['rea_oferta_campea_titulo'] ?: 'suas ofertas no portal',
                'campea_visitas'  => (int)$r['rea_oferta_campea_visitas'],
                'token'           => $r['rea_token'],
                'url_relatorio'   => base_url('reativar/' . $r['rea_token']),
            ];
        }

        return $this->response->setJSON([
            'count' => count($leads),
            'onda'  => $onda,
            'leads' => $leads,
        ]);
    }

    /**
     * POST /api/reativacao/marcar-status
     * Atualiza o status da campanha a partir do n8n (enviado_1, respondeu_wa, optout, etc.)
     */
    public function marcarStatus()
    {
        if (!$this->isAuthorized()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $token    = trim((string)($payload['token'] ?? ''));
        $whatsapp = trim((string)($payload['whatsapp'] ?? ''));
        $status   = trim((string)($payload['status'] ?? ''));

        $permitidos = ['pendente', 'enviado_1', 'followup_1', 'abriu_pagina', 'respondeu_wa', 'iniciou_checkout', 'convertido', 'optout'];
        if (!in_array($status, $permitidos, true)) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Status inválido']);
        }

        if ($status === 'followup_1') {
            try {
                $db = Database::connect();
                $db->query("ALTER TABLE `tb_reativacao_campanha` MODIFY COLUMN `rea_status` ENUM('pendente','enviado_1','followup_1','abriu_pagina','respondeu_wa','iniciou_checkout','convertido','optout') DEFAULT 'pendente'");
            } catch (\Throwable $e) {}
        }

        $campanha = $token ? $this->campanhaModel->findByToken($token) : $this->campanhaModel->findByWhatsapp($whatsapp);
        if (!$campanha) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Lead não encontrado']);
        }

        // Nunca regride um lead já convertido
        if ($campanha['rea_status'] === 'convertido' && $status !== 'convertido') {
            return $this->response->setJSON(['ok' => true, 'ignored' => 'Já convertido']);
        }

        $upd = [
            'rea_status'            => $status,
            'rea_ultimo_contato_em' => date('Y-m-d H:i:s'),
        ];
        if ($status === 'enviado_1' && empty($campanha['rea_enviado_em'])) {
            $upd['rea_enviado_em'] = date('Y-m-d H:i:s');
        }

        $this->campanhaModel->update($campanha['rea_id'], $upd);

        return $this->response->setJSON([
            'ok'     => true,
            'rea_id' => (int)$campanha['rea_id'],
            'status' => $status,
        ]);
    }

    /**
     * GET /api/reativacao/contexto-ia?whatsapp=5519999999999
     * Retorna o dossiê completo da empresa para o Agente de IA no n8n responder com precisão
     */
    public function contextoIa()
    {
        if (!$this->isAuthorized()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $whatsapp = (string)$this->request->getGet('whatsapp');
        $campanha = $this->campanhaModel->findByWhatsapp($whatsapp);

        if (!$campanha) {
            return $this->response->setJSON([
                'encontrado' => false,
            ]);
        }

        $parceiro = $this->parceiroModel->find((int)$campanha['rea_parceiro_id']);

        return $this->response->setJSON([
            'encontrado'     => true,
            'empresa'        => $parceiro ? $parceiro->getNome() : 'Parceiro',
            'status_funil'   => $campanha['rea_status'],
            'total_ofertas'  => (int)$campanha['rea_total_ofertas'],
            'total_visitas'  => (int)$campanha['rea_total_visitas'],
            'visitas_fmt'    => number_format((int)$campanha['rea_total_visitas'], 0, ',', '.'),
            'oferta_campea'  => $campanha['rea_oferta_campea_titulo'] ?: 'ofertas no portal',
            'campea_visitas' => (int)$campanha['rea_oferta_campea_visitas'],
            'token'          => $campanha['rea_token'],
            'url_relatorio'  => base_url('reativar/' . $campanha['rea_token']),
            'planos'         => MercadoPagoReativacaoService::PLANOS,
        ]);
    }

    /**
     * GET /api/reativacao/followup?dias=3&status=enviado_1&limit=50
     * Lista leads elegíveis para follow-up automático no n8n
     */
    public function followup()
    {
        if (!$this->isAuthorized()) {
            return $this->response->setStatusCode(401)->setJSON(['error' => 'Unauthorized']);
        }

        $dias   = max(1, (int)($this->request->getGet('dias') ?? 3));
        $status = (string)($this->request->getGet('status') ?? 'enviado_1');
        $limit  = min(100, max(1, (int)($this->request->getGet('limit') ?? 50)));
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$dias} days"));

        $db = Database::connect();
        $rows = $db->table('tb_reativacao_campanha as r')
            ->select('r.*, p.par_nome')
            ->join('tb_parceiros as p', 'p.par_id = r.rea_parceiro_id', 'inner')
            ->where('r.rea_status', $status)
            ->where('r.rea_whatsapp IS NOT NULL', null, false)
            ->where('r.rea_ultimo_contato_em <=', $cutoff)
            ->orderBy('r.rea_total_visitas', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $leads = [];
        foreach ($rows as $r) {
            $leads[] = [
                'empresa'       => trim((string)$r['par_nome']),
                'whatsapp'      => $r['rea_whatsapp'],
                'visitas_fmt'   => number_format((int)$r['rea_total_visitas'], 0, ',', '.'),
                'oferta_campea' => $r['rea_oferta_campea_titulo'] ?: 'suas ofertas',
                'token'         => $r['rea_token'],
                'url_relatorio' => base_url('reativar/' . $r['rea_token']),
            ];
        }

        return $this->response->setJSON([
            'count' => count($leads),
            'leads' => $leads,
        ]);
    }

    /**
     * POST /api/reativacao/mp-webhook
     * Webhook público do Mercado Pago para aprovação de pagamentos da campanha
     */
    public function mpWebhook()
    {
        $json = $this->request->getJSON(true) ?: $this->request->getPost();
        if (empty($json)) {
            $json = [
                'id'    => $this->request->getGet('id'),
                'topic' => $this->request->getGet('topic'),
                'type'  => $this->request->getGet('type'),
            ];
        }

        $mpService = new MercadoPagoReativacaoService();
        $res = $mpService->processarWebhook($json);

        return $this->response->setJSON($res)->setStatusCode(200);
    }
}
