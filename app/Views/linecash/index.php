<?= $this->extend('layouts/linecash') ?>

<?= $this->section('content') ?>
<?php
    $temErroLojista = (bool)session()->getFlashdata('lojista_error');
    $homeLcUrl = !empty($isLinecashDomain) ? base_url('/') : base_url('linecash');
?>

<!-- 1. HERO + ÁREA DE ACESSO DUPLO (PARTICIPANTE & LOJISTA) -->
<section class="lc-hero py-5">
    <div class="container py-lg-4 position-relative">
        <div class="row align-items-center g-5">
            <!-- COLUNA ESQUERDA: APRESENTAÇÃO -->
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3 shadow-sm">
                    <i class="fa-solid fa-bolt me-1"></i> Cashback em Rede &bull; Fidelização Inteligente
                </span>

                <h1 class="display-4 fw-bolder text-white mb-3 lh-sm">
                    Transforme cada venda em <span class="text-warning">clientes recorrentes</span>.
                </h1>

                <p class="lead text-light opacity-90 mb-4" style="font-size: 1.12rem;">
                    O <strong>LineCash</strong> é a moeda digital de cashback compartilhado que conecta consumidores e comércios locais.
                    Integrado nativamente ao <strong>Boca Santa Ofertas</strong> e ao <strong>Linefast</strong>, ele devolve dinheiro real no CPF do cliente para girar dentro da própria rede de lojas.
                </p>

                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start mb-4">
                    <span class="lc-pill px-3 py-2 rounded-pill small fw-semibold text-white">
                        <i class="fa-solid fa-coins text-warning me-1"></i> 1 LC = R$ 1,00 em compras
                    </span>
                    <span class="lc-pill px-3 py-2 rounded-pill small fw-semibold text-white">
                        <i class="fa-solid fa-shield-halved text-success me-1"></i> Saldo vinculado ao CPF
                    </span>
                    <span class="lc-pill px-3 py-2 rounded-pill small fw-semibold text-white">
                        <i class="fa-solid fa-store text-info me-1"></i> <?= (int)($totalLojasAtivas ?? 0) ?>+ lojas na rede
                    </span>
                </div>

                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="#contratar" class="btn btn-warning btn-lg rounded-pill fw-bold px-4 py-3 text-dark shadow">
                        <i class="fa-solid fa-rocket me-2"></i> Quero LineCash na Minha Empresa
                    </a>
                    <a href="<?= base_url('linecash/cadastro') ?>" class="btn btn-outline-light btn-lg rounded-pill fw-semibold px-4 py-3">
                        <i class="fa-solid fa-user-plus me-2 text-warning"></i> Cadastro Gratuito (Cliente)
                    </a>
                </div>
            </div>

            <!-- COLUNA DIREITA: ÁREA DE LOGIN (PARTICIPANTE E LOJISTA) -->
            <div class="col-lg-5" id="acesso-portal">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-dark" id="acesso-lojista">
                    <!-- ABAS DE ACESSO -->
                    <div class="card-header bg-light border-0 p-2">
                        <ul class="nav nav-pills nav-fill gap-2" id="portalTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-3 fw-bold py-2 <?= !$temErroLojista ? 'active' : '' ?>"
                                        id="tab-participante-btn"
                                        data-bs-toggle="pill"
                                        data-bs-target="#tab-participante"
                                        type="button" role="tab">
                                    <i class="fa-solid fa-user me-1"></i> Sou Participante
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link rounded-3 fw-bold py-2 <?= $temErroLojista ? 'active' : '' ?>"
                                        id="tab-lojista-btn"
                                        data-bs-toggle="pill"
                                        data-bs-target="#tab-lojista"
                                        type="button" role="tab">
                                    <i class="fa-solid fa-store me-1"></i> Sou Lojista
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="card-body p-4">
                        <div class="tab-content" id="portalTabsContent">
                            <!-- ABA 1: PARTICIPANTE (CONSUMIDOR) -->
                            <div class="tab-pane fade <?= !$temErroLojista ? 'show active' : '' ?>" id="tab-participante" role="tabpanel">
                                <?php if (empty($conta)): ?>
                                    <div class="text-center mb-3">
                                        <div class="bg-warning bg-opacity-25 text-dark rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                                            <i class="fa-solid fa-wallet fs-4"></i>
                                        </div>
                                        <h5 class="fw-bold mb-1">Acesse Sua Carteira LineCash</h5>
                                        <p class="text-muted small mb-0">Digite seu CPF para consultar saldo e extrato em tempo real.</p>
                                    </div>

                                    <?php if (session()->getFlashdata('error')): ?>
                                        <div class="alert alert-danger py-2 small rounded-3"><?= session()->getFlashdata('error') ?></div>
                                    <?php endif; ?>
                                    <?php if (session()->getFlashdata('info')): ?>
                                        <div class="alert alert-info py-2 small rounded-3"><?= session()->getFlashdata('info') ?></div>
                                    <?php endif; ?>
                                    <?php if (session()->getFlashdata('success')): ?>
                                        <div class="alert alert-success py-2 small rounded-3"><?= session()->getFlashdata('success') ?></div>
                                    <?php endif; ?>

                                    <form action="<?= base_url('linecash/consultar') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Seu CPF</label>
                                            <div class="input-group input-group-lg">
                                                <span class="input-group-text bg-light"><i class="fa-solid fa-id-card text-muted"></i></span>
                                                <input type="text" name="cpf" id="cpfConsumidor" class="form-control fw-bold" placeholder="000.000.000-00" required maxlength="14" autocomplete="off">
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-warning btn-lg w-100 rounded-pill fw-bold py-2 shadow-sm text-dark mb-3">
                                            <i class="fa-solid fa-magnifying-glass me-2"></i> Consultar Meu Saldo
                                        </button>

                                        <div class="text-center pt-2 border-top">
                                            <span class="text-muted small">Ainda não tem cadastro?</span>
                                            <a href="<?= base_url('linecash/cadastro') ?>" class="btn btn-sm btn-outline-dark rounded-pill fw-bold px-3 ms-1">
                                                Criar Conta Grátis
                                            </a>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <div class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill mb-2">
                                            <i class="fa-solid fa-check-circle me-1"></i> Carteira Ativa
                                        </span>
                                        <h5 class="fw-bold text-dark mb-0"><?= esc($conta['lcc_nome']) ?></h5>
                                        <small class="text-muted d-block mb-3">CPF: ***.<?= substr($conta['lcc_cpf_cnpj'], 3, 3) ?>.<?= substr($conta['lcc_cpf_cnpj'], 6, 3) ?>-**</small>

                                        <div class="p-3 bg-light rounded-4 border mb-3">
                                            <span class="text-muted small d-block">Saldo Disponível para Compras:</span>
                                            <span class="display-6 fw-bolder text-success d-block my-1">
                                                <?= number_format((float)$conta['lcc_saldo'], 2, ',', '.') ?> <small class="fs-5">LC</small>
                                            </span>
                                            <span class="badge bg-dark px-3 py-1 rounded-pill fw-bold">
                                                Equivalente a R$ <?= number_format((float)$conta['lcc_saldo'], 2, ',', '.') ?>
                                            </span>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="#extrato-cliente" class="btn btn-outline-dark btn-sm rounded-pill w-100 py-2 fw-bold">
                                                <i class="fa-solid fa-receipt me-1"></i> Ver Extrato
                                            </a>
                                            <a href="<?= base_url('linecash/sair') ?>" class="btn btn-outline-danger btn-sm rounded-pill py-2 px-3 fw-bold" title="Sair da consulta">
                                                <i class="fa-solid fa-right-from-bracket"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- ABA 2: LOJISTA (PARCEIRO) -->
                            <div class="tab-pane fade <?= $temErroLojista ? 'show active' : '' ?>" id="tab-lojista" role="tabpanel">
                                <?php if (!empty($parceiroLogado)): ?>
                                    <div class="text-center py-2">
                                        <div class="bg-success bg-opacity-10 text-success rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i class="fa-solid fa-store fs-3"></i>
                                        </div>
                                        <h5 class="fw-bold mb-1">Olá, <?= esc($parceiroLogado['nome']) ?>!</h5>
                                        <p class="text-muted small mb-4">Sua sessão de lojista está ativa. Acesse seu painel para lançar cashback, receber pagamentos em LC ou solicitar resgates.</p>
                                        <div class="d-grid gap-2">
                                            <a href="<?= base_url('parceiro/linecash') ?>" class="btn btn-warning btn-lg rounded-pill fw-bold text-dark shadow-sm">
                                                <i class="fa-solid fa-gauge-high me-2"></i> Abrir Painel LineCash
                                            </a>
                                            <a href="<?= base_url('linecash/lojista-sair') ?>" class="btn btn-outline-secondary btn-sm rounded-pill">
                                                Sair da conta de lojista
                                            </a>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center mb-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                                            <i class="fa-solid fa-store fs-4"></i>
                                        </div>
                                        <h5 class="fw-bold mb-1">Login do Lojista Parceiro</h5>
                                        <p class="text-muted small mb-0">Entre com os dados da sua conta Boca Santa ou Linefast.</p>
                                    </div>

                                    <?php if (session()->getFlashdata('lojista_error')): ?>
                                        <div class="alert alert-danger py-2 small rounded-3">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i> <?= session()->getFlashdata('lojista_error') ?>
                                        </div>
                                    <?php endif; ?>

                                    <form action="<?= base_url('linecash/lojista-login') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">E-mail do Parceiro</label>
                                            <input type="email" name="email" class="form-control rounded-3" placeholder="seu@email.com" value="<?= old('email') ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold small">Senha</label>
                                            <input type="password" name="senha" class="form-control rounded-3" placeholder="••••••••" required>
                                        </div>
                                        <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill fw-bold py-2 shadow-sm mb-3">
                                            <i class="fa-solid fa-right-to-bracket me-2 text-warning"></i> Acessar Painel LineCash
                                        </button>
                                        <div class="text-center pt-2 border-top">
                                            <span class="text-muted small">Sua loja ainda não está ativa?</span>
                                            <a href="#contratar" class="small fw-bold text-danger text-decoration-none ms-1">Veja como contratar</a>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. EXTRATO DO PARTICIPANTE (QUANDO CONSULTADO) -->
<?php if (!empty($conta)): ?>
<section class="py-5 bg-white border-bottom" id="extrato-cliente">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-receipt text-warning me-2"></i> Extrato de Movimentações da sua Carteira
            </h4>
            <span class="badge bg-light text-dark border">Atualizado em tempo real</span>
        </div>

        <div class="table-responsive rounded-4 border">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data</th>
                        <th>Operação</th>
                        <th>Estabelecimento</th>
                        <th>Valor (LC)</th>
                        <th>Valor da Compra</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($extrato)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhuma transação registrada nesta carteira.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($extrato as $t): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($t['lct_criado_em'])) ?></td>
                                <td>
                                    <?php if ($t['lct_tipo'] === 'cashback_venda'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success"><i class="fa-solid fa-gift me-1"></i> Cashback Ganho</span>
                                    <?php elseif ($t['lct_tipo'] === 'pagamento_compra'): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-cart-shopping me-1"></i> Pagamento de Compra</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= esc($t['lct_tipo']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= esc($t['origem_nome'] ?: $t['destino_nome'] ?: 'Loja Parceira') ?></strong></td>
                                <td class="fw-bold <?= (int)$t['lct_origem_id'] === (int)$conta['lcc_id'] ? 'text-danger' : 'text-success' ?>">
                                    <?= (int)$t['lct_origem_id'] === (int)$conta['lcc_id'] ? '-' : '+' ?>
                                    <?= number_format((float)$t['lct_valor_lc'], 2, ',', '.') ?> LC
                                </td>
                                <td><?= !empty($t['lct_valor_compra_reais']) ? 'R$ ' . number_format((float)$t['lct_valor_compra_reais'], 2, ',', '.') : '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 3. DINÂMICA DO LINECASH -->
<section class="py-5" id="como-funciona">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-warning bg-opacity-25 text-dark fw-bold px-3 py-2 rounded-pill mb-2">DINÂMICA SIMPLES</span>
            <h2 class="fw-bolder text-dark">Como o LineCash Funciona na Prática</h2>
            <p class="text-muted mx-auto" style="max-width: 640px;">Um ciclo contínuo onde o cliente ganha saldo de verdade e o lojista transforma compradores ocasionais em clientes fiéis.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white lc-card-hover">
                    <div class="bg-warning bg-opacity-25 text-dark rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px;">
                        <i class="fa-solid fa-bag-shopping fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">1. Compra na Rede</h5>
                    <p class="text-muted small mb-0">O cliente compra normalmente nas lojas credenciadas (presencialmente ou online pelo Linefast) e informa o CPF.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white lc-card-hover">
                    <div class="bg-success bg-opacity-20 text-success rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px;">
                        <i class="fa-solid fa-coins fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">2. Recebe LineCash na Hora</h5>
                    <p class="text-muted small mb-0">O percentual de cashback cai instantaneamente no CPF do cliente (<strong>1 LC = R$ 1,00</strong>) com aviso automático no WhatsApp.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center bg-white lc-card-hover">
                    <div class="bg-primary bg-opacity-15 text-primary rounded-circle mx-auto d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px;">
                        <i class="fa-solid fa-rotate fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">3. Compra de Novo na Rede</h5>
                    <p class="text-muted small mb-0">A partir de 100 LC acumulados, o cliente usa o saldo como dinheiro vivo para pagar compras em qualquer loja participante!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. BENEFÍCIOS (LOJISTAS VS PARTICIPANTES) -->
<section class="py-5 bg-white border-top border-bottom" id="beneficios">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-2">VANTAGENS REAIS</span>
            <h2 class="fw-bolder text-dark">Benefícios Para Quem Vende e Para Quem Compra</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                    <span class="badge bg-warning text-dark align-self-start fw-bold px-3 py-1 rounded-pill mb-3">PARA LOJISTAS</span>
                    <h3 class="fw-bold mb-3">Por que ativar o LineCash na sua loja?</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small text-light">
                        <li><i class="fa-solid fa-check-circle text-warning me-2"></i> <strong>Pare de queimar margem com desconto seco:</strong> em vez de baixar o preço na hora, você devolve em crédito futuro que traz o cliente de volta.</li>
                        <li><i class="fa-solid fa-check-circle text-warning me-2"></i> <strong>Atraia clientes de toda a rede:</strong> quem acumulou LineCash em outras empresas da cidade procura lojas credenciadas para gastar o saldo.</li>
                        <li><i class="fa-solid fa-check-circle text-warning me-2"></i> <strong>Resgate líquido em PIX:</strong> quando um cliente paga na sua loja usando saldo LineCash, você pode solicitar o resgate do valor direto para sua conta via PIX.</li>
                        <li><i class="fa-solid fa-check-circle text-warning me-2"></i> <strong>Sem mensalidade extra de software:</strong> já incluído como benefício para clientes ativos no Boca Santa ou no Linefast.</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100 border shadow-sm rounded-4 p-4 p-md-5 bg-light">
                    <span class="badge bg-success text-white align-self-start fw-bold px-3 py-1 rounded-pill mb-3">PARA PARTICIPANTES</span>
                    <h3 class="fw-bold text-dark mb-3">Por que usar seu CPF no LineCash?</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0 small text-secondary">
                        <li><i class="fa-solid fa-check-circle text-success me-2"></i> <strong>Cadastro 100% gratuito:</strong> sem anuidade, sem cartão físico para carregar e sem burocracia — basta informar seu CPF.</li>
                        <li><i class="fa-solid fa-check-circle text-success me-2"></i> <strong>Paridade transparente (1 LC = R$ 1,00):</strong> nada de pontos confusos que valem centavos. Cada 1 LC equivale a 1 Real real.</li>
                        <li><i class="fa-solid fa-check-circle text-success me-2"></i> <strong>Saldo unificado em rede:</strong> ganhe em uma loja e gaste em qualquer outro parceiro participante de Piracicaba e região.</li>
                        <li><i class="fa-solid fa-check-circle text-success me-2"></i> <strong>Extrato ao vivo e avisos no WhatsApp:</strong> acompanhe cada crédito ganho e saiba sempre onde usar seu saldo.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. INTEGRAÇÕES & REGRA DE EXCLUSIVIDADE -->
<section class="py-5" id="integracoes">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-3 py-2 rounded-pill mb-2">ECOSSISTEMA INTEGRADO</span>
            <h2 class="fw-bolder text-dark">Conectado ao Boca Santa Ofertas e ao Linefast</h2>
            <p class="text-muted mx-auto" style="max-width: 700px;">
                O LineCash não trabalha isolado: ele é o motor de fidelização de um ecossistema completo de vendas locais.
            </p>
        </div>

        <div class="row g-4 align-items-stretch mb-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                            <i class="fa-solid fa-bullhorn fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">Pilar 1 &bull; Atrair</small>
                            <h5 class="fw-bold mb-0">Boca Santa Ofertas</h5>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Portal com +10 anos no mercado, ofertas indexadas no Google e contato direto no WhatsApp. Suas ofertas divulgam que sua loja aceita e gera LineCash.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                            <i class="fa-solid fa-bolt fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">Pilar 2 &bull; Vender Online</small>
                            <h5 class="fw-bold mb-0">Linefast E-commerce</h5>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Sua loja virtual própria com carrinho, pagamento online e sincronização automática de produtos ilimitados com o Boca Santa e crédito automático de cashback.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border-2 border-warning shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-warning bg-opacity-25 text-dark rounded-3 p-3">
                            <i class="fa-solid fa-coins fs-4"></i>
                        </div>
                        <div>
                            <small class="text-warning fw-bold text-uppercase">Pilar 3 &bull; Fidelizar</small>
                            <h5 class="fw-bold mb-0">LineCash em Rede</h5>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Mantém o cliente voltando para recomprar na sua loja usando o saldo acumulado no CPF, multiplicando a recorrência sem depender só de novos anúncios.</p>
                </div>
            </div>
        </div>

        <div class="alert border-0 shadow-sm rounded-4 p-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3" style="background: #fffbeb; border-left: 5px solid #f59e0b !important;">
            <div class="d-flex align-items-center gap-3">
                <i class="fa-solid fa-lock-open fs-2 text-warning"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Condição de Acesso Exclusiva</h6>
                    <p class="small text-muted mb-0">
                        Para habilitar o <strong>LineCash</strong> no seu estabelecimento, sua empresa precisa estar <strong>cadastrada e ativa no Boca Santa Ofertas ou no Linefast</strong>.
                    </p>
                </div>
            </div>
            <a href="#contratar" class="btn btn-dark rounded-pill fw-bold px-4 flex-shrink-0">
                Ver Opções de Ativação
            </a>
        </div>
    </div>
</section>

<!-- 6. BLOCO DE CONTRATAÇÃO (3 CAMINHOS) -->
<section class="py-5 bg-white border-top border-bottom" id="contratar">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill mb-2">ATIVE NA SUA EMPRESA</span>
            <h2 class="fw-bolder text-dark">Escolha Como Ativar o LineCash no Seu Negócio</h2>
            <p class="text-muted">Selecione a plataforma de entrada ideal para o seu momento — todas liberam o uso do LineCash.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- OPÇÃO 1: VIA BOCA SANTA -->
            <div class="col-lg-4">
                <div class="card h-100 border shadow-sm rounded-4 p-4 bg-white lc-card-hover d-flex flex-column">
                    <span class="badge bg-danger bg-opacity-10 text-danger align-self-start fw-bold px-3 py-1 rounded-pill mb-3">OPÇÃO 1</span>
                    <h4 class="fw-bold mb-2">Via Boca Santa Ofertas</h4>
                    <p class="text-muted small mb-4">Ideal para comércios e prestadores de serviço que querem divulgação local forte no Google + WhatsApp + LineCash.</p>
                    <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-4 flex-grow-1">
                        <li><i class="fa-solid fa-check text-success me-2"></i> Catálogo com até 60 ofertas no portal</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> Página exclusiva da empresa no Boca Santa</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> Botão direto para o seu WhatsApp</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> <strong>Acesso liberado ao LineCash</strong></li>
                    </ul>
                    <a href="https://bocasantaofertas.com.br/anuncie#planosAnuncio" target="_blank" class="btn btn-outline-danger btn-lg rounded-pill fw-bold w-100">
                        Contratar via Boca Santa
                    </a>
                </div>
            </div>

            <!-- OPÇÃO 2: VIA LINEFAST -->
            <div class="col-lg-4">
                <div class="card h-100 border shadow-sm rounded-4 p-4 bg-white lc-card-hover d-flex flex-column">
                    <span class="badge bg-primary bg-opacity-10 text-primary align-self-start fw-bold px-3 py-1 rounded-pill mb-3">OPÇÃO 2</span>
                    <h4 class="fw-bold mb-2">Via Linefast</h4>
                    <p class="text-muted small mb-4">Ideal para quem quer vender online 24h com sua própria loja virtual, checkout e fidelização via LineCash.</p>
                    <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-4 flex-grow-1">
                        <li><i class="fa-solid fa-check text-success me-2"></i> Loja virtual própria no Linefast</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> Carrinho e pagamento online integrado</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> Gestão de pedidos e estoque</li>
                        <li><i class="fa-solid fa-check text-success me-2"></i> <strong>Acesso liberado ao LineCash</strong></li>
                    </ul>
                    <a href="https://linefast.com.br" target="_blank" class="btn btn-outline-primary btn-lg rounded-pill fw-bold w-100">
                        Contratar via Linefast
                    </a>
                </div>
            </div>

            <!-- OPÇÃO 3: COMBO COMPLETO -->
            <div class="col-lg-4">
                <div class="card h-100 border-2 border-warning shadow rounded-4 p-4 bg-dark text-white lc-card-hover d-flex flex-column position-relative">
                    <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill">MAIS COMPLETO</span>
                    <span class="badge bg-warning bg-opacity-25 text-warning align-self-start fw-bold px-3 py-1 rounded-pill mb-3">OPÇÃO 3</span>
                    <h4 class="fw-bold mb-2 text-white">Combo Boca Santa + Linefast + LineCash</h4>
                    <p class="text-light opacity-75 small mb-4">As 3 plataformas trabalhando juntas automaticamente: atração no Boca Santa, vendas no Linefast e fidelização no LineCash.</p>
                    <ul class="list-unstyled small text-light d-flex flex-column gap-2 mb-4 flex-grow-1">
                        <li><i class="fa-solid fa-check text-warning me-2"></i> <strong>Ofertas ilimitadas</strong> no Boca Santa</li>
                        <li><i class="fa-solid fa-check text-warning me-2"></i> Loja Virtual completa no Linefast</li>
                        <li><i class="fa-solid fa-check text-warning me-2"></i> Sincronização automática de catálogo</li>
                        <li><i class="fa-solid fa-check text-warning me-2"></i> <strong>LineCash completo ativado na loja</strong></li>
                    </ul>
                    <a href="https://bocasantaofertas.com.br/anuncie#formularioAnuncio" target="_blank" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 text-dark shadow">
                        <i class="fa-solid fa-bolt me-1"></i> Quero as Duas Plataformas
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 7. LOJAS PARTICIPANTES -->
<section class="py-5">
    <div class="container py-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    <i class="fa-solid fa-store text-warning me-2"></i> Lojas Parceiras Participantes
                </h3>
                <p class="text-muted small mb-0">Estabelecimentos ativos onde você já acumula e resgata créditos LineCash.</p>
            </div>
            <a href="<?= base_url('linecash/lojas') ?>" class="btn btn-outline-dark btn-sm rounded-pill fw-bold px-4">
                Ver Todas as Lojas
            </a>
        </div>

        <div class="row g-4">
            <?php if (!empty($lojas)): ?>
                <?php foreach ($lojas as $l): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white text-center lc-card-hover">
                            <?php if (!empty($l->par_imagem)): ?>
                                <img src="<?= $l->getLogoUrl() ?>" alt="<?= esc($l->getNome()) ?>" class="img-fluid rounded-3 mx-auto mb-3" style="max-height: 70px; object-fit: contain;" onerror="this.src='<?= base_url('assets/images/logo-small.png') ?>'">
                            <?php else: ?>
                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center mx-auto mb-3" style="height: 70px; width: 70px;">
                                    <i class="fa-solid fa-store fs-3 text-muted"></i>
                                </div>
                            <?php endif; ?>

                            <h6 class="fw-bold text-dark mb-1 text-truncate" title="<?= esc($l->getNome()) ?>">
                                <?= esc($l->getNome()) ?>
                            </h6>
                            <small class="text-muted d-block mb-3"><?= esc($l->par_bairro ?: 'Piracicaba') ?></small>

                            <div class="mt-auto">
                                <?php if (!empty($l->par_whatsapp)): ?>
                                    <a href="https://api.whatsapp.com/send?phone=55<?= preg_replace('/\D/', '', $l->par_whatsapp) ?>" target="_blank" class="btn btn-success btn-sm w-100 rounded-pill fw-bold">
                                        <i class="fa-brands fa-whatsapp me-1"></i> Falar no WhatsApp
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark w-100 py-2">Loja Participante</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- MÁSCARA CPF -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cpfInput = document.getElementById('cpfConsumidor');
    if (cpfInput) {
        cpfInput.addEventListener('input', function() {
            let v = this.value.replace(/\D/g, '');
            if (v.length > 11) v = v.substring(0, 11);
            if (v.length > 9) {
                v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            } else if (v.length > 6) {
                v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            } else if (v.length > 3) {
                v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            }
            this.value = v;
        });
    }

    if (window.location.hash === '#acesso-lojista') {
        ativarAbaPortal('lojista');
    }
});
</script>
<?= $this->endSection() ?>
