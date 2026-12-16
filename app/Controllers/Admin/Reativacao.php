<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReativacaoService;
use Config\Database;

class Reativacao extends BaseController
{
    protected ReativacaoService $reativacaoService;

    public function __construct()
    {
        $this->reativacaoService = new ReativacaoService();
    }

    public function index()
    {
        if (!session()->get('admin_logged')) {
            return redirect()->to(base_url('admin/login'))->with('error', 'Por favor, faça login para acessar.');
        }

        $this->reativacaoService->ensureTableExists();
        $diagnostico = $this->reativacaoService->getDiagnosticoBase();

        $onda   = (string)($this->request->getGet('onda') ?? '');
        $status = (string)($this->request->getGet('status') ?? '');
        $busca  = trim((string)($this->request->getGet('q') ?? ''));

        $db = Database::connect();
        $builder = $db->table('tb_reativacao_campanha as r')
            ->select('r.*, p.par_nome, p.par_email, p.par_ativo, c.cid_nome')
            ->join('tb_parceiros as p', 'p.par_id = r.rea_parceiro_id', 'inner')
            ->join('tb_cidades as c', 'c.cid_id = p.par_cidade', 'left');

        if ($onda !== '' && in_array($onda, ['1', '2', '3'], true)) {
            $builder->where('r.rea_onda', (int)$onda);
        }
        if ($status !== '') {
            $builder->where('r.rea_status', $status);
        }
        if ($busca !== '') {
            $builder->groupStart()
                ->like('p.par_nome', $busca)
                ->orWhere('p.par_id', (int)$busca)
                ->orLike('r.rea_whatsapp', $busca)
                ->groupEnd();
        }

        $leads = $builder->orderBy('r.rea_total_visitas', 'DESC')
            ->limit(150)
            ->get()
            ->getResultArray();

        $apiKey = (string)(getenv('N8N_API_KEY') ?: 'bocasanta_n8n_2026');

        return view('admin/reativacao/index', [
            'title'       => 'Campanha de Reativação (Ex-Clientes)',
            'diagnostico' => $diagnostico,
            'leads'       => $leads,
            'onda'        => $onda,
            'status'      => $status,
            'busca'       => $busca,
            'apiKey'      => $apiKey,
        ]);
    }

    /**
     * Executa a higienização e gera tokens/ondas para todos os ex-clientes
     */
    public function prepararBase()
    {
        if (!session()->get('admin_logged')) {
            return redirect()->to(base_url('admin/login'));
        }

        $res = $this->reativacaoService->prepararBaseCampanha();

        return redirect()->to(base_url('admin/reativacao'))
            ->with('success', "Base higienizada com sucesso! {$res['total_analisado']} empresas de tb_parceiros analisadas ({$res['inseridos']} novas adicionadas, {$res['atualizados']} atualizadas).");
    }

    /**
     * Marca ou desmarca uma empresa como Não Disparar / Já Pagante (optout)
     */
    public function toggleOptout(int $reaId)
    {
        if (!session()->get('admin_logged')) {
            return redirect()->to(base_url('admin/login'));
        }

        $model = new \App\Models\ReativacaoCampanhaModel();
        $row = $model->find($reaId);
        if ($row) {
            $novoStatus = $row['rea_status'] === 'optout' ? 'pendente' : 'optout';
            $model->update($reaId, ['rea_status' => $novoStatus]);
        }

        return redirect()->back()->with('success', 'Status da empresa atualizado na campanha.');
    }
}
