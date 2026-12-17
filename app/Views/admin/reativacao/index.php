<?= $this->extend('admin/layouts/adminlte') ?>

<?= $this->section('content') ?>
<div class="row mb-3">
    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h4 class="font-weight-bold mb-1"><i class="fas fa-rocket text-danger mr-2"></i> Máquina de Reativação (Ex-Clientes)</h4>
            <p class="text-muted small mb-0">Diagnóstico da base histórica, páginas personalizadas <code>/reativar/{token}</code> e integração com n8n + WhatsApp Cloud API.</p>
        </div>
        <form action="<?= base_url('admin/reativacao/preparar') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger font-weight-bold shadow-sm">
                <i class="fas fa-sync-alt mr-1"></i> Higienizar / Atualizar Base de Ex-Clientes
            </button>
        </form>
    </div>
</div>

<!-- CARDS DE DIAGNÓSTICO -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= number_format((int)($diagnostico['total'] ?? 0), 0, ',', '.') ?></h3>
                <p>Ex-Clientes na Campanha</p>
            </div>
            <div class="icon"><i class="fas fa-building"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= number_format((int)($diagnostico['com_whatsapp'] ?? 0), 0, ',', '.') ?></h3>
                <p>Com Celular / WhatsApp Válido</p>
            </div>
            <div class="icon"><i class="fab fa-whatsapp"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= number_format((int)($diagnostico['soma_visitas'] ?? 0), 0, ',', '.') ?></h3>
                <p>Visualizações Acumuladas</p>
            </div>
            <div class="icon"><i class="fas fa-eye"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= (int)($diagnostico['st_convertido'] ?? 0) ?> <small style="font-size: 14px;">(R$ <?= number_format((float)($diagnostico['receita_total'] ?? 0), 2, ',', '.') ?>)</small></h3>
                <p>Empresas Reativadas (Pagas)</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>
</div>

<!-- ONDAS E FUNIL -->
<div class="row mb-3">
    <div class="col-md-6">
        <div class="card card-outline card-primary h-100">
            <div class="card-header"><h6 class="card-title font-weight-bold mb-0">Segmentação em Ondas (Prioridade de Disparo)</h6></div>
            <div class="card-body py-2">
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><span class="badge badge-warning">Onda 1 (Ouro)</span> WhatsApp + Alta Prova (&ge;300 visitas ou &ge;3 ofertas)</span>
                    <strong><?= (int)($diagnostico['onda_1'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span><span class="badge badge-info">Onda 2 (Prata)</span> WhatsApp + Prova Média</span>
                    <strong><?= (int)($diagnostico['onda_2'] ?? 0) ?></strong>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span><span class="badge badge-secondary">Onda 3 (Bronze)</span> Sem WhatsApp válido / Fixo</span>
                    <strong><?= (int)($diagnostico['onda_3'] ?? 0) ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-outline card-dark h-100">
            <div class="card-header"><h6 class="card-title font-weight-bold mb-0">Endpoints da API para o n8n</h6></div>
            <div class="card-body small">
                <p class="mb-1"><strong>Header obrigatório:</strong> <code>X-Api-Key: <?= esc($apiKey) ?></code></p>
                <p class="mb-1"><strong>Lote Disparo:</strong> <code>GET <?= base_url('api/reativacao/lote?onda=1&limit=50') ?></code></p>
                <p class="mb-1"><strong>Contexto IA:</strong> <code>GET <?= base_url('api/reativacao/contexto-ia?whatsapp=5519...') ?></code></p>
                <p class="mb-0"><strong>Marcar Status:</strong> <code>POST <?= base_url('api/reativacao/marcar-status') ?></code></p>
            </div>
        </div>
    </div>
</div>

<!-- FILTROS E TABELA -->
<div class="card">
    <div class="card-header">
        <form method="get" class="form-inline">
            <label class="mr-2 small font-weight-bold">Filtrar:</label>
            <input type="text" name="q" class="form-control form-control-sm mr-2" placeholder="Nome, ID ou WhatsApp..." value="<?= esc($busca ?? '') ?>">
            <select name="onda" class="form-control form-control-sm mr-2">
                <option value="">Todas as Ondas</option>
                <option value="1" <?= $onda === '1' ? 'selected' : '' ?>>Onda 1 (Ouro)</option>
                <option value="2" <?= $onda === '2' ? 'selected' : '' ?>>Onda 2 (Prata)</option>
                <option value="3" <?= $onda === '3' ? 'selected' : '' ?>>Onda 3 (Bronze)</option>
            </select>
            <select name="status" class="form-control form-control-sm mr-2">
                <option value="">Todos os Status</option>
                <?php foreach (['pendente', 'enviado_1', 'followup_1', 'abriu_pagina', 'respondeu_wa', 'iniciou_checkout', 'convertido', 'optout'] as $st): ?>
                    <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Filtrar</button>
        </form>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="thead-light">
                <tr>
                    <th>Onda</th>
                    <th>Empresa</th>
                    <th>WhatsApp</th>
                    <th>Ofertas</th>
                    <th>Visitas</th>
                    <th>Oferta Campeã</th>
                    <th>Status</th>
                    <th>Página Personalizada</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($leads)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Nenhum registro encontrado. Clique em <strong>"Higienizar / Atualizar Base de Ex-Clientes"</strong> acima para carregar sua base!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($leads as $l): ?>
                        <tr>
                            <td>
                                <?php if ((int)$l['rea_onda'] === 1): ?>
                                    <span class="badge badge-warning">Ouro</span>
                                <?php elseif ((int)$l['rea_onda'] === 2): ?>
                                    <span class="badge badge-info">Prata</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Bronze</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?= esc($l['par_nome']) ?></strong> <span class="badge badge-light border">ID: <?= (int)$l['rea_parceiro_id'] ?></span><br>
                                <small class="text-muted"><?= esc($l['cid_nome'] ?? '') ?></small>
                            </td>
                            <td>
                                <?php if (!empty($l['rea_whatsapp'])): ?>
                                    <a href="https://wa.me/<?= esc($l['rea_whatsapp']) ?>" target="_blank" class="text-success font-weight-bold">
                                        <i class="fab fa-whatsapp"></i> <?= esc($l['rea_whatsapp']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">Sem celular</span>
                                <?php endif; ?>
                            </td>
                            <td><?= (int)$l['rea_total_ofertas'] ?></td>
                            <td><strong><?= number_format((int)$l['rea_total_visitas'], 0, ',', '.') ?></strong></td>
                            <td class="small" style="max-width: 220px;">
                                <?= esc($l['rea_oferta_campea_titulo'] ?: '-') ?>
                                <?php if (!empty($l['rea_oferta_campea_visitas'])): ?>
                                    <span class="text-muted">(<?= number_format((int)$l['rea_oferta_campea_visitas'], 0, ',', '.') ?>x)</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge badge-light border"><?= esc($l['rea_status']) ?></span></td>
                            <td class="text-nowrap">
                                <a href="<?= base_url('reativar/' . $l['rea_token']) ?>" target="_blank" class="btn btn-xs btn-outline-primary mr-1">
                                    <i class="fas fa-external-link-alt"></i> Relatório
                                </a>
                                <a href="<?= base_url('admin/reativacao/optout/' . $l['rea_id']) ?>" class="btn btn-xs <?= $l['rea_status'] === 'optout' ? 'btn-secondary' : 'btn-outline-danger' ?>" title="Marcar/desmarcar como Não Disparar (ex: cliente já pagante)">
                                    <?= $l['rea_status'] === 'optout' ? 'Reativar Lead' : 'Não Disparar' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
