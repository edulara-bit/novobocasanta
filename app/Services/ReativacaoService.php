<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ParceiroModel;
use App\Models\ProdutoModel;
use App\Models\ReativacaoCampanhaModel;
use Config\Database;

class ReativacaoService
{
    protected ReativacaoCampanhaModel $campanhaModel;
    protected ParceiroModel $parceiroModel;
    protected ProdutoModel $produtoModel;

    public function __construct()
    {
        $this->campanhaModel = new ReativacaoCampanhaModel();
        $this->parceiroModel = new ParceiroModel();
        $this->produtoModel  = new ProdutoModel();
    }

    /**
     * Garante que a tabela exista antes de qualquer operação
     */
    public function ensureTableExists(): void
    {
        $db = Database::connect();
        if (!$db->tableExists('tb_reativacao_campanha')) {
            $db->query("CREATE TABLE IF NOT EXISTS `tb_reativacao_campanha` (
                `rea_id` INT(11) NOT NULL AUTO_INCREMENT,
                `rea_parceiro_id` INT(11) NOT NULL,
                `rea_token` VARCHAR(64) NOT NULL,
                `rea_whatsapp` VARCHAR(20) DEFAULT NULL,
                `rea_onda` TINYINT(1) DEFAULT 3,
                `rea_total_ofertas` INT(11) DEFAULT 0,
                `rea_total_visitas` INT(11) DEFAULT 0,
                `rea_oferta_campea_id` INT(11) DEFAULT NULL,
                `rea_oferta_campea_titulo` VARCHAR(255) DEFAULT NULL,
                `rea_oferta_campea_visitas` INT(11) DEFAULT 0,
                `rea_status` ENUM('pendente','enviado_1','abriu_pagina','respondeu_wa','iniciou_checkout','convertido','optout') DEFAULT 'pendente',
                `rea_plano_escolhido` VARCHAR(60) DEFAULT NULL,
                `rea_valor_pago` DECIMAL(10,2) DEFAULT NULL,
                `rea_mp_preference_id` VARCHAR(120) DEFAULT NULL,
                `rea_mp_payment_id` VARCHAR(120) DEFAULT NULL,
                `rea_enviado_em` DATETIME DEFAULT NULL,
                `rea_abriu_em` DATETIME DEFAULT NULL,
                `rea_ultimo_contato_em` DATETIME DEFAULT NULL,
                `rea_convertido_em` DATETIME DEFAULT NULL,
                `rea_criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `rea_atualizado_em` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`rea_id`),
                UNIQUE KEY `uk_rea_parceiro` (`rea_parceiro_id`),
                UNIQUE KEY `uk_rea_token` (`rea_token`),
                KEY `idx_rea_status` (`rea_status`),
                KEY `idx_rea_onda` (`rea_onda`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }
    }

    /**
     * Higieniza a base histórica de ex-clientes/inativos e gera tokens + segmentação em Ondas
     */
    public function prepararBaseCampanha(): array
    {
        $this->ensureTableExists();
        $db = Database::connect();

        // Busca todos os parceiros que NÃO estão ativos no momento
        $parceiros = $db->table('tb_parceiros')
            ->groupStart()
                ->where('par_ativo', '0')
                ->orWhere('par_ativo', 'inativo')
                ->orWhere('par_ativo', '')
                ->orWhere('par_ativo IS NULL', null, false)
            ->groupEnd()
            ->get()
            ->getResultArray();

        $inseridos = 0;
        $atualizados = 0;

        foreach ($parceiros as $p) {
            $parId = (int)$p['par_id'];

            // Estatísticas de produtos do parceiro
            $stats = $db->table('tb_produtos')
                ->select('COUNT(pro_id) as total_ofertas, COALESCE(SUM(pro_visitas), 0) as soma_visitas')
                ->where('pro_parceiro', $parId)
                ->get()
                ->getRowArray();

            $totalOfertas = (int)($stats['total_ofertas'] ?? 0);
            $totalVisitas = (int)($stats['soma_visitas'] ?? 0) + (int)($p['par_visitas'] ?? 0);

            // Oferta campeã de visualizações
            $campea = $db->table('tb_produtos')
                ->select('pro_id, pro_titulo, pro_visitas')
                ->where('pro_parceiro', $parId)
                ->orderBy('pro_visitas', 'DESC')
                ->orderBy('pro_id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            $campeaId      = !empty($campea['pro_id']) ? (int)$campea['pro_id'] : null;
            $campeaTitulo  = !empty($campea['pro_titulo']) ? trim((string)$campea['pro_titulo']) : null;
            $campeaVisitas = (int)($campea['pro_visitas'] ?? 0);

            $whatsValido = $this->extrairCelularWhatsapp($p);

            // Classificação em Ondas (1 = Ouro, 2 = Prata, 3 = Bronze)
            if ($whatsValido !== null && ($totalVisitas >= 300 || $totalOfertas >= 3)) {
                $onda = 1;
            } elseif ($whatsValido !== null && ($totalVisitas > 0 || $totalOfertas > 0)) {
                $onda = 2;
            } else {
                $onda = 3;
            }

            $existente = $this->campanhaModel->findByParceiro($parId);

            if ($existente) {
                $this->campanhaModel->update($existente['rea_id'], [
                    'rea_whatsapp'              => $whatsValido,
                    'rea_onda'                  => $onda,
                    'rea_total_ofertas'         => $totalOfertas,
                    'rea_total_visitas'         => $totalVisitas,
                    'rea_oferta_campea_id'      => $campeaId,
                    'rea_oferta_campea_titulo'  => $campeaTitulo,
                    'rea_oferta_campea_visitas' => $campeaVisitas,
                ]);
                $atualizados++;
            } else {
                $this->campanhaModel->insert([
                    'rea_parceiro_id'           => $parId,
                    'rea_token'                 => bin2hex(random_bytes(16)),
                    'rea_whatsapp'              => $whatsValido,
                    'rea_onda'                  => $onda,
                    'rea_total_ofertas'         => $totalOfertas,
                    'rea_total_visitas'         => $totalVisitas,
                    'rea_oferta_campea_id'      => $campeaId,
                    'rea_oferta_campea_titulo'  => $campeaTitulo,
                    'rea_oferta_campea_visitas' => $campeaVisitas,
                    'rea_status'                => 'pendente',
                ]);
                $inseridos++;
            }
        }

        return [
            'total_analisado' => count($parceiros),
            'inseridos'       => $inseridos,
            'atualizados'     => $atualizados,
        ];
    }

    /**
     * Extrai e normaliza o melhor número de celular/WhatsApp brasileiro (55 + DDD + 9 dígitos)
     */
    public function extrairCelularWhatsapp(array $parceiro): ?string
    {
        $rawWhats = trim((string)($parceiro['par_whatsapp'] ?? ''));
        $candidatos = [];

        if ($rawWhats === '1') {
            $candidatos[] = (string)($parceiro['par_telefone'] ?? '');
        } elseif ($rawWhats === '2') {
            $candidatos[] = (string)($parceiro['par_telefone2'] ?? '');
        } elseif ($rawWhats === '3') {
            $candidatos[] = (string)($parceiro['par_telefone3'] ?? '');
        } elseif ($rawWhats !== '') {
            $candidatos[] = $rawWhats;
        }

        $candidatos[] = (string)($parceiro['par_telefone'] ?? '');
        $candidatos[] = (string)($parceiro['par_telefone2'] ?? '');
        $candidatos[] = (string)($parceiro['par_telefone3'] ?? '');

        foreach ($candidatos as $raw) {
            $digits = preg_replace('/\D/', '', $raw);
            if ($digits === '' || strlen($digits) < 8) {
                continue;
            }

            // Remove 0 inicial de DDD (ex: 019...)
            if (str_starts_with($digits, '0')) {
                $digits = substr($digits, 1);
            }

            // Se já tem 55 na frente
            if (str_starts_with($digits, '55') && (strlen($digits) === 12 || strlen($digits) === 13)) {
                $semPais = substr($digits, 2);
                if ($this->ehCelular($semPais)) {
                    return strlen($semPais) === 10
                        ? '55' . substr($semPais, 0, 2) . '9' . substr($semPais, 2)
                        : $digits;
                }
                continue;
            }

            // Sem DDD (8 ou 9 dígitos) -> assume DDD 19 (Piracicaba/região)
            if (strlen($digits) === 8 || strlen($digits) === 9) {
                $digits = '19' . $digits;
            }

            if ((strlen($digits) === 10 || strlen($digits) === 11) && $this->ehCelular($digits)) {
                if (strlen($digits) === 10) {
                    $digits = substr($digits, 0, 2) . '9' . substr($digits, 2);
                }
                return '55' . $digits;
            }
        }

        return null;
    }

    protected function ehCelular(string $dddNumero): bool
    {
        if (strlen($dddNumero) === 11) {
            return $dddNumero[2] === '9';
        }
        if (strlen($dddNumero) === 10) {
            // Celulares antigos antes do 9º dígito começam com 6, 7, 8 ou 9
            return in_array($dddNumero[2], ['6', '7', '8', '9'], true);
        }
        return false;
    }

    /**
     * Retorna diagnóstico completo da campanha para o Admin
     */
    public function getDiagnosticoBase(): array
    {
        $this->ensureTableExists();
        $db = Database::connect();

        $totais = $db->table('tb_reativacao_campanha')
            ->select("
                COUNT(*) as total,
                SUM(CASE WHEN rea_whatsapp IS NOT NULL AND rea_whatsapp != '' THEN 1 ELSE 0 END) as com_whatsapp,
                COALESCE(SUM(rea_total_visitas), 0) as soma_visitas,
                SUM(CASE WHEN rea_onda = 1 THEN 1 ELSE 0 END) as onda_1,
                SUM(CASE WHEN rea_onda = 2 THEN 1 ELSE 0 END) as onda_2,
                SUM(CASE WHEN rea_onda = 3 THEN 1 ELSE 0 END) as onda_3,
                SUM(CASE WHEN rea_status = 'pendente' THEN 1 ELSE 0 END) as st_pendente,
                SUM(CASE WHEN rea_status = 'enviado_1' THEN 1 ELSE 0 END) as st_enviado,
                SUM(CASE WHEN rea_status = 'abriu_pagina' THEN 1 ELSE 0 END) as st_abriu,
                SUM(CASE WHEN rea_status = 'respondeu_wa' THEN 1 ELSE 0 END) as st_respondeu,
                SUM(CASE WHEN rea_status = 'iniciou_checkout' THEN 1 ELSE 0 END) as st_checkout,
                SUM(CASE WHEN rea_status = 'convertido' THEN 1 ELSE 0 END) as st_convertido,
                SUM(CASE WHEN rea_status = 'optout' THEN 1 ELSE 0 END) as st_optout,
                COALESCE(SUM(CASE WHEN rea_status = 'convertido' THEN rea_valor_pago ELSE 0 END), 0) as receita_total
            ")
            ->get()
            ->getRowArray();

        return $totais ?: [];
    }
}
