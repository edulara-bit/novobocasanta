<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?></title>

    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=4">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .hero-reativar {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #7f1d1d 100%);
            color: #fff;
        }
        .stat-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.06);
        }
        .plan-card {
            border-radius: 22px;
            transition: transform 0.2s ease;
        }
        .plan-card:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body>

<?php
    $nomeEmpresa  = $parceiro->getNome();
    $totalVisitas = number_format((int)($campanha['rea_total_visitas'] ?? 0), 0, ',', '.');
    $totalOfertas = (int)($campanha['rea_total_ofertas'] ?? 0);
    $campeaVisitas= number_format((int)($campanha['rea_oferta_campea_visitas'] ?? 0), 0, ',', '.');
    $jaConvertido = ($campanha['rea_status'] === 'convertido' || $mpStatus === 'approved');
?>

<!-- TOPO -->
<nav class="navbar navbar-light bg-white border-bottom py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="https://bocasantaofertas.com.br" target="_blank">
            <img src="<?= base_url('assets/images/logo.png') ?>" alt="Boca Santa Ofertas" height="44">
        </a>
        <a href="https://api.whatsapp.com/send?phone=5519997696660&text=<?= urlencode("Olá! Vi o relatório da empresa {$nomeEmpresa} no Boca Santa e quero tirar uma dúvida.") ?>" target="_blank" class="btn btn-success btn-sm rounded-pill fw-bold px-3">
            <i class="fa-brands fa-whatsapp me-1"></i> Falar com Consultor
        </a>
    </div>
</nav>

<!-- ALERTA DE PAGAMENTO / STATUS -->
<div class="container mt-3">
    <?php if ($jaConvertido): ?>
        <div class="alert alert-success rounded-4 shadow-sm border-0 p-4 d-flex align-items-center gap-3">
            <i class="fa-solid fa-circle-check fs-2 text-success"></i>
            <div>
                <h5 class="fw-bold mb-1">Parabéns! Sua conta já está ativa no Novo Boca Santa!</h5>
                <p class="mb-0 small">Sua assinatura foi confirmada. Nossa equipe está liberando seus acessos completos e enviando as instruções no seu WhatsApp.</p>
            </div>
        </div>
    <?php elseif ($mpStatus === 'pending'): ?>
        <div class="alert alert-warning rounded-4 shadow-sm border-0 p-3">
            <i class="fa-solid fa-clock me-2"></i> Seu pagamento está em processamento no Mercado Pago. Assim que compensar, sua conta será ativada automaticamente!
        </div>
    <?php elseif ($mpStatus === 'failure' || session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-4 shadow-sm border-0 p-3">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?: 'O pagamento não foi concluído. Você pode tentar novamente abaixo ou falar com o consultor Lowel no WhatsApp.' ?>
        </div>
    <?php endif; ?>
</div>

<!-- HERO PERSONALIZADO -->
<section class="hero-reativar py-5">
    <div class="container py-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                    <i class="fa-solid fa-chart-line me-1"></i> RELATÓRIO EXCLUSIVO DE RESULTADOS
                </span>
                <h1 class="display-5 fw-bolder mb-3">
                    Olá, <span class="text-warning"><?= esc($nomeEmpresa) ?></span>!
                </h1>
                <p class="lead text-light opacity-90 mb-4">
                    O <strong>Boca Santa Ofertas</strong> (há mais de 10 anos no ar e com milhares de acessos diários) foi 100% modernizado e integrado ao <strong>Linefast</strong> e ao <strong>LineCash</strong>.
                </p>
                <div class="p-3 rounded-4 border border-warning border-opacity-50" style="background: rgba(245, 158, 11, 0.14);">
                    <p class="mb-0 small text-white">
                        <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>
                        <strong>Aviso Importante:</strong> Suas <strong><?= $totalOfertas ?> ofertas</strong> continuam ativas e indexadas no Google hoje, mas contas sem plano ativo serão descontinuadas na virada da nova plataforma. Preparamos uma <strong>condição especial de ex-cliente</strong> para você continuar colhendo resultados.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 text-center">
                <div class="bg-white text-dark rounded-4 p-4 shadow-lg">
                    <?php if (!empty($parceiro->par_imagem)): ?>
                        <img src="<?= $parceiro->getLogoUrl() ?>" alt="<?= esc($nomeEmpresa) ?>" class="img-fluid mb-3" style="max-height: 75px; object-fit: contain;" onerror="this.style.display='none'">
                    <?php endif; ?>
                    <div class="text-muted small fw-semibold text-uppercase">Visualizações Geradas</div>
                    <div class="display-4 fw-bolder text-danger my-1"><?= $totalVisitas ?></div>
                    <div class="small text-muted mb-3">acessos acumulados nos seus anúncios</div>
                    <?php if (!$jaConvertido): ?>
                        <a href="#planos-reativacao" class="btn btn-danger btn-lg rounded-pill fw-bold w-100 shadow-sm">
                            Manter Minha Conta Ativa
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PAINEL DE PROVA REAL -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-danger bg-opacity-10 text-danger rounded-3 p-3"><i class="fa-solid fa-eye fs-4"></i></div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">Alcance Real</small>
                            <h3 class="fw-bolder mb-0"><?= $totalVisitas ?></h3>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Visualizações registradas diretamente nas páginas da <strong><?= esc($nomeEmpresa) ?></strong> no portal.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3"><i class="fa-solid fa-tags fs-4"></i></div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">Vitrine no Google</small>
                            <h3 class="fw-bolder mb-0"><?= $totalOfertas ?> ofertas</h3>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Anúncios cadastrados em seu nome, com botão direto para o seu WhatsApp.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card stat-card bg-white p-4 h-100">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-warning bg-opacity-25 text-dark rounded-3 p-3"><i class="fa-solid fa-trophy fs-4"></i></div>
                        <div>
                            <small class="text-muted fw-bold text-uppercase">Oferta Campeã</small>
                            <h5 class="fw-bold mb-0 text-truncate" style="max-width: 210px;" title="<?= esc($campanha['rea_oferta_campea_titulo'] ?? '') ?>">
                                <?= esc($campanha['rea_oferta_campea_titulo'] ?: 'Sua Vitrine Institucional') ?>
                            </h5>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Sozinha, esta oferta já acumulou <strong><?= $campeaVisitas ?> visualizações</strong> de clientes locais.</p>
                </div>
            </div>
        </div>

        <!-- ECOSSISTEMA DE 3 PILARES -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mb-5">
            <div class="text-center mb-4">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-2">NOVO ECOSSISTEMA BOCA SANTA</span>
                <h2 class="fw-bolder">O Que Você Ganha ao Reativar Agora</h2>
                <p class="text-muted mb-0">Muito mais do que um portal de anúncios: 3 plataformas trabalhando juntas para vender e fidelizar.</p>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light h-100">
                        <h5 class="fw-bold text-danger"><i class="fa-solid fa-bullhorn me-2"></i> 1. Novo Boca Santa</h5>
                        <p class="small text-muted mb-0">Visual moderno ultrarrápido no celular, página exclusiva sem concorrentes nos seus anúncios, SEO no Google e botão direto para o WhatsApp.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 bg-light h-100">
                        <h5 class="fw-bold text-primary"><i class="fa-solid fa-bolt me-2"></i> 2. Loja Virtual Linefast</h5>
                        <p class="small text-muted mb-0">Possibilidade de ter sua própria loja virtual completa com carrinho, pagamento online e sincronização automática de produtos ilimitados com o Boca Santa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border border-warning h-100" style="background: #fffbeb;">
                        <h5 class="fw-bold text-dark"><i class="fa-solid fa-coins text-warning me-2"></i> 3. Bônus: LineCash</h5>
                        <p class="small text-muted mb-0"><strong>Exclusivo para empresas ativas!</strong> Ative o cashback em rede (<code>linecash.com.br</code>) para fidelizar clientes pelo CPF e trazê-los de volta para comprar na sua loja.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- PLANOS DE REATIVAÇÃO -->
        <?php if (!$jaConvertido): ?>
        <div id="planos-reativacao" class="py-2">
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger rounded-4 shadow-sm border-0 p-3 mb-4 text-center">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>
            <div class="text-center mb-4">
                <span class="badge bg-danger text-white fw-bold px-3 py-2 rounded-pill mb-2">CONDIÇÃO EXCLUSIVA EX-CLIENTE</span>
                <h2 class="fw-bolder">Escolha Seu Plano e Ative em Segundos</h2>
                <p class="text-muted">Assine no <strong>Cartão de Crédito em 12 meses sem juros</strong> (cobrança mensal automática pelo Mercado Pago) ou pague à vista no <strong>PIX</strong>.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- OPÇÃO 1 -->
                <div class="col-lg-5">
                    <div class="card plan-card border shadow-sm p-4 p-md-5 bg-white h-100 d-flex flex-column">
                        <span class="badge bg-secondary-subtle text-secondary align-self-start fw-bold px-3 py-1 rounded-pill mb-2">OPÇÃO 1 &bull; PORTAL + LINECASH</span>
                        <h4 class="fw-bold mb-1">Boca Santa Anual</h4>
                        <p class="text-muted small mb-3">Mantenha todas as suas ofertas no ar, no Google e receba contatos no WhatsApp.</p>

                        <div class="mb-3">
                            <span class="text-muted text-decoration-line-through small">De R$ 99,00/mês</span>
                            <div class="display-6 fw-bolder text-dark">R$ 75,00<small class="fs-6 text-muted">/mês</small></div>
                            <small class="text-success fw-semibold">Assinatura 12 meses sem juros (ou R$ 900,00 à vista no PIX)</small>
                        </div>

                        <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-4 flex-grow-1">
                            <li><i class="fa-solid fa-check text-success me-2"></i> Até 60 ofertas ativas no Boca Santa</li>
                            <li><i class="fa-solid fa-check text-success me-2"></i> Página exclusiva da sua empresa</li>
                            <li><i class="fa-solid fa-check text-success me-2"></i> Botão direto para WhatsApp + SEO Google</li>
                            <li><i class="fa-solid fa-check text-success me-2"></i> <strong>Acesso habilitado ao LineCash</strong></li>
                        </ul>

                        <div class="d-grid gap-2">
                            <form action="<?= base_url('reativar/' . esc($campanha['rea_token']) . '/checkout') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="plano" value="bocasanta_anual">
                                <input type="hidden" name="modalidade" value="assinatura">
                                <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold w-100 py-3">
                                    <i class="fa-solid fa-credit-card me-2"></i> Assinar Cartão (R$ 75/mês)
                                </button>
                            </form>
                            <form action="<?= base_url('reativar/' . esc($campanha['rea_token']) . '/checkout') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="plano" value="bocasanta_anual">
                                <input type="hidden" name="modalidade" value="pix">
                                <button type="submit" class="btn btn-outline-success rounded-pill fw-bold w-100 py-2">
                                    <i class="fa-brands fa-pix me-1"></i> Pagar R$ 900,00 à Vista no PIX
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- OPÇÃO 2 -->
                <div class="col-lg-5">
                    <div class="card plan-card border-2 border-danger shadow p-4 p-md-5 bg-dark text-white h-100 d-flex flex-column position-relative">
                        <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill">RECOMENDADO</span>
                        <span class="badge bg-danger align-self-start fw-bold px-3 py-1 rounded-pill mb-2">OPÇÃO 2 &bull; ECOSSISTEMA COMPLETO</span>
                        <h4 class="fw-bold mb-1">Boca Santa Ilimitado + Loja Linefast + LineCash</h4>
                        <p class="text-light opacity-75 small mb-3">Vitrine no Boca Santa com ofertas ilimitadas + sua própria Loja Virtual vendendo online.</p>

                        <div class="mb-3">
                            <span class="text-warning small fw-semibold d-block">Condição Especial de Lançamento</span>
                            <div class="display-6 fw-bolder text-warning">R$ 200,00<small class="fs-6 text-light opacity-75">/mês</small></div>
                            <small class="text-info fw-semibold">Assinatura 12 meses sem juros (ou R$ 2.400,00 à vista no PIX)</small>
                        </div>

                        <ul class="list-unstyled small text-light d-flex flex-column gap-2 mb-4 flex-grow-1">
                            <li><i class="fa-solid fa-check text-warning me-2"></i> <strong>Ofertas ILIMITADAS</strong> no Boca Santa</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> <strong>Loja Virtual própria</strong> no Linefast</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> Sincronização automática de catálogo + Botão Comprar</li>
                            <li><i class="fa-solid fa-check text-warning me-2"></i> <strong>Acesso completo ao LineCash (Cashback)</strong></li>
                        </ul>

                        <div class="d-grid gap-2">
                            <form action="<?= base_url('reativar/' . esc($campanha['rea_token']) . '/checkout') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="plano" value="combo_linefast">
                                <input type="hidden" name="modalidade" value="assinatura">
                                <button type="submit" class="btn btn-warning btn-lg rounded-pill fw-bold w-100 py-3 text-dark shadow">
                                    <i class="fa-solid fa-bolt me-2"></i> Assinar Cartão (R$ 200/mês)
                                </button>
                            </form>
                            <form action="<?= base_url('reativar/' . esc($campanha['rea_token']) . '/checkout') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="plano" value="combo_linefast">
                                <input type="hidden" name="modalidade" value="pix">
                                <button type="submit" class="btn btn-outline-info rounded-pill fw-bold w-100 py-2">
                                    <i class="fa-brands fa-pix me-1"></i> Pagar R$ 2.400,00 à Vista no PIX
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- DÚVIDAS -->
        <div class="text-center mt-5">
            <p class="text-muted mb-2">Prefere tirar uma dúvida rápida ou combinar outra forma de ativação?</p>
            <a href="https://api.whatsapp.com/send?phone=5519997696660&text=<?= urlencode("Olá Lowel! Vi o relatório da empresa {$nomeEmpresa} (token {$campanha['rea_token']}) e quero falar sobre a reativação.") ?>" target="_blank" class="btn btn-success btn-lg rounded-pill fw-bold px-4 shadow-sm">
                <i class="fa-brands fa-whatsapp me-2"></i> Falar com Lowel no WhatsApp
            </a>
        </div>
    </div>
</section>

</body>
</html>
