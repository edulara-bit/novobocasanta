<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <title><?= esc($title ?? 'LineCash - Cashback em Rede & Fidelização Inteligente') ?></title>
    <meta name="description" content="LineCash é a moeda digital de cashback em rede integrada ao Boca Santa Ofertas e ao Linefast. 1 LC = R$ 1,00. Fidelize clientes e venda mais no comércio local.">
    <link rel="canonical" href="<?= esc(current_url()) ?>">

    <!-- Open Graph -->
    <meta property="og:locale" content="pt_BR">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($title ?? 'LineCash - Cashback em Rede & Fidelização Inteligente') ?>">
    <meta property="og:description" content="Compre no comércio local, ganhe LineCash no CPF (1 LC = R$ 1,00) e fidelize clientes com integração nativa ao Boca Santa Ofertas e Linefast.">
    <meta property="og:site_name" content="LineCash">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=4">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/favicon.png') ?>?v=4">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & FontAwesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --lc-navy: #0f172a;
            --lc-navy-2: #1e293b;
            --lc-gold: #f59e0b;
            --lc-gold-light: #fbbf24;
            --lc-emerald: #10b981;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .lc-navbar {
            background: rgba(15, 23, 42, 0.97);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .lc-brand-badge {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #0f172a;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        }
        .lc-nav-link {
            color: rgba(255, 255, 255, 0.82) !important;
            font-weight: 500;
            font-size: 0.92rem;
            transition: color 0.2s;
        }
        .lc-nav-link:hover {
            color: #fbbf24 !important;
        }
        .lc-hero {
            background: radial-gradient(circle at top right, #1e3a8a 0%, #0f172a 55%, #020617 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .lc-hero::before {
            content: '';
            position: absolute;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.16) 0%, transparent 70%);
            top: -120px;
            right: -100px;
            pointer-events: none;
        }
        .lc-pill {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(6px);
        }
        .lc-card-hover {
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .lc-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.1) !important;
        }
        .lc-footer {
            background-color: #020617;
            color: #94a3b8;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <?php
        $homeLcUrl = !empty($isLinecashDomain) ? base_url('/') : base_url('linecash');
    ?>

    <!-- NAVBAR EXCLUSIVA LINECASH -->
    <nav class="navbar navbar-expand-lg navbar-dark lc-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="<?= $homeLcUrl ?>">
                <span class="lc-brand-badge">
                    <i class="fa-solid fa-coins"></i>
                </span>
                <span class="fw-bolder fs-4 text-white tracking-tight">Line<span class="text-warning">Cash</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#lcNavbar">
                <i class="fa-solid fa-bars text-white fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="lcNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link lc-nav-link" href="<?= $homeLcUrl ?>#como-funciona">Dinâmica</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lc-nav-link" href="<?= $homeLcUrl ?>#beneficios">Benefícios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lc-nav-link" href="<?= $homeLcUrl ?>#integracoes">Integrações</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lc-nav-link" href="<?= $homeLcUrl ?>#contratar">Como Contratar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link lc-nav-link" href="<?= base_url('linecash/lojas') ?>">Lojas Parceiras</a>
                    </li>
                </ul>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a href="<?= $homeLcUrl ?>#acesso-portal" onclick="ativarAbaPortal('participante')" class="btn btn-outline-light btn-sm rounded-pill px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-user text-warning me-1"></i> Área do Participante
                    </a>
                    <?php if (!empty($parceiroLogado)): ?>
                        <a href="<?= base_url('parceiro/linecash') ?>" class="btn btn-warning btn-sm rounded-pill px-3 py-2 fw-bold text-dark">
                            <i class="fa-solid fa-store me-1"></i> Painel do Lojista
                        </a>
                    <?php else: ?>
                        <a href="<?= $homeLcUrl ?>#acesso-portal" onclick="ativarAbaPortal('lojista')" class="btn btn-warning btn-sm rounded-pill px-3 py-2 fw-bold text-dark">
                            <i class="fa-solid fa-store me-1"></i> Área do Lojista
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="flex-grow-1">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER LINECASH -->
    <footer class="lc-footer py-5 mt-5 border-top border-secondary border-opacity-25">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="lc-brand-badge" style="width: 32px; height: 32px; font-size: 1rem;">
                            <i class="fa-solid fa-coins"></i>
                        </span>
                        <span class="fw-bolder fs-5 text-white">Line<span class="text-warning">Cash</span></span>
                    </div>
                    <p class="small mb-3">
                        Programa de cashback em rede e fidelização inteligente integrado nativamente ao <strong>Boca Santa Ofertas</strong> e ao <strong>Linefast</strong>.
                    </p>
                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                        1 LineCash (LC) = R$ 1,00 em compras
                    </span>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase">Plataforma</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="<?= $homeLcUrl ?>#como-funciona" class="text-decoration-none text-secondary">Como Funciona</a></li>
                        <li><a href="<?= $homeLcUrl ?>#beneficios" class="text-decoration-none text-secondary">Benefícios</a></li>
                        <li><a href="<?= $homeLcUrl ?>#integracoes" class="text-decoration-none text-secondary">Integrações</a></li>
                        <li><a href="<?= base_url('linecash/lojas') ?>" class="text-decoration-none text-secondary">Lojas Participantes</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase">Acessos</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="<?= $homeLcUrl ?>#acesso-portal" onclick="ativarAbaPortal('participante')" class="text-decoration-none text-secondary">Consultar Saldo (CPF)</a></li>
                        <li><a href="<?= base_url('linecash/cadastro') ?>" class="text-decoration-none text-secondary">Cadastro Gratuito de Cliente</a></li>
                        <li><a href="<?= $homeLcUrl ?>#acesso-portal" onclick="ativarAbaPortal('lojista')" class="text-decoration-none text-secondary">Login do Lojista</a></li>
                        <li><a href="<?= $homeLcUrl ?>#contratar" class="text-decoration-none text-warning">Ativar na Minha Empresa</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase">Ecossistema</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li>
                            <a href="https://bocasantaofertas.com.br" target="_blank" class="text-decoration-none text-secondary">
                                <i class="fa-solid fa-bullhorn text-danger me-1"></i> Boca Santa Ofertas
                            </a>
                        </li>
                        <li>
                            <a href="https://linefast.com.br" target="_blank" class="text-decoration-none text-secondary">
                                <i class="fa-solid fa-bolt text-info me-1"></i> Linefast E-commerce
                            </a>
                        </li>
                        <li>
                            <a href="https://api.whatsapp.com/send?phone=5519997696660&text=Ol%C3%A1!%20Gostaria%20de%20saber%20mais%20sobre%20o%20LineCash." target="_blank" class="text-decoration-none text-success">
                                <i class="fa-brands fa-whatsapp me-1"></i> Atendimento Comercial
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-secondary border-opacity-25 my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small gap-2">
                <span>&copy; <?= date('Y') ?> LineCash &bull; Ecossistema Boca Santa & Linefast. Todos os direitos reservados.</span>
                <span>Piracicaba e Região - SP</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function ativarAbaPortal(aba) {
            const btnId = aba === 'lojista' ? 'tab-lojista-btn' : 'tab-participante-btn';
            const btn = document.getElementById(btnId);
            if (btn && window.bootstrap) {
                const tab = new bootstrap.Tab(btn);
                tab.show();
            }
        }
    </script>
</body>
</html>
