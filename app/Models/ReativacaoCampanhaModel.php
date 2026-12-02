<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ReativacaoCampanhaModel extends Model
{
    protected $table            = 'tb_reativacao_campanha';
    protected $primaryKey       = 'rea_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields    = [
        'rea_parceiro_id',
        'rea_token',
        'rea_whatsapp',
        'rea_onda',
        'rea_total_ofertas',
        'rea_total_visitas',
        'rea_oferta_campea_id',
        'rea_oferta_campea_titulo',
        'rea_oferta_campea_visitas',
        'rea_status',
        'rea_plano_escolhido',
        'rea_valor_pago',
        'rea_mp_preference_id',
        'rea_mp_payment_id',
        'rea_enviado_em',
        'rea_abriu_em',
        'rea_ultimo_contato_em',
        'rea_convertido_em',
    ];

    public function findByToken(string $token): ?array
    {
        return $this->where('rea_token', trim($token))->first();
    }

    public function findByParceiro(int $parceiroId): ?array
    {
        return $this->where('rea_parceiro_id', $parceiroId)->first();
    }

    public function findByWhatsapp(string $whatsapp): ?array
    {
        $digits = preg_replace('/\D/', '', $whatsapp);
        if (strlen($digits) < 8) {
            return null;
        }
        $suffix = substr($digits, -8);

        return $this->like('rea_whatsapp', $suffix, 'before')
            ->orderBy('rea_id', 'DESC')
            ->first();
    }
}
