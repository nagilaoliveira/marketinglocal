<?php
session_start();
require_once 'config/database.php';

// Verificar se usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'];

// Verificar se usuário tem acesso ao curso
$stmt = $pdo->prepare("SELECT * FROM user_courses WHERE user_id = ? AND course_id = 1");
$stmt->execute([$user_id]);
$has_access = $stmt->fetch();

if (!$has_access) {
    $access_message = "Você precisa adquirir este curso para ter acesso ao conteúdo completo.";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curso de SEO Local - Marketing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-chart-line me-2"></i>Marketing Platform
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Olá, <?php echo htmlspecialchars($username); ?>!</span>
                <a class="nav-link" href="index.php">Dashboard</a>
                <a class="nav-link" href="logout.php">Sair</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-search me-2"></i>SEO Local</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#modulo1" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Módulo 1: Introdução
                        </a>
                        <a href="#modulo2" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Módulo 2: Pesquisa de Palavras-chave
                        </a>
                        <a href="#modulo3" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Módulo 3: Google My Business
                        </a>
                        <a href="#modulo4" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Módulo 4: Otimização On-Page
                        </a>
                        <a href="#modulo5" class="list-group-item list-group-item-action">
                            <i class="fas fa-play-circle me-2"></i>Módulo 5: Link Building Local
                        </a>
                    </div>
                </div>
            </div>

            <!-- Conteúdo Principal -->
            <div class="col-md-9">
                <?php if (!$has_access): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-lock me-2"></i><?php echo $access_message; ?>
                    <a href="purchase.php?course=1" class="btn btn-primary btn-sm ms-2">Adquirir Curso</a>
                </div>
                <?php endif; ?>
            <?php if (!$has_access): ?>
            <div class="alert alert-warning">
                <i class="fas fa-lock me-2"></i><?php echo $access_message; ?>
                <a href="purchase.php?course=1" class="btn btn-primary btn-sm ms-2">Adquirir Curso</a>
            </div>
            <?php endif; ?>

            <!-- Botão de Retorno para o Dashboard -->
            <div class="mb-3 text-end">
                <a href="index.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Voltar para o Dashboard
                </a>
            </div>

            <!-- Módulo 1 -->
            <div id="modulo1" class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-graduation-cap me-2"></i>Módulo 1: Introdução ao SEO Local</h4>
                </div>
                <div class="card-body">
                    <!-- ... restante do código do Módulo 1 ... -->
                <!-- Módulo 1 -->
                <div id="modulo1" class="card mb-4">
                    <div class="card-header">
                        <h4><i class="fas fa-graduation-cap me-2"></i>Módulo 1: Introdução ao SEO Local</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($has_access): ?>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h5>Recursos do Módulo</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-file-pdf text-danger me-2"></i><a href="#">Material em PDF</a></li>
                                    <li><i class="fas fa-file-excel text-success me-2"></i><a href="#">Planilha de Palavras-chave</a></li>
                                    <li><i class="fas fa-tasks text-primary me-2"></i><a href="#">Exercícios Práticos</a></li>
                                </ul>
                            </div>
                        </div>
                        <h5>O que você vai aprender:</h5>
                        <ul>
                            <li>Conceitos fundamentais de SEO Local</li>
                            <li>Diferenças entre SEO tradicional e SEO Local</li>
                            <li>Importância do SEO Local para negócios físicos</li>
                            <li>Principais fatores de rankeamento local</li>
                        </ul>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                            <h5>Conteúdo Bloqueado</h5>
                            <p>Adquira o curso para ter acesso a este conteúdo.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Módulo 2 -->
                <div id="modulo2" class="card mb-4">
                    <div class="card-header">
                        <h4><i class="fas fa-search me-2"></i>Módulo 2: Pesquisa de Palavras-chave Locais</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($has_access): ?>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="ratio ratio-16x9 mb-3">
                                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" allowfullscreen></iframe>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <h5>Ferramentas Apresentadas</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-tools text-warning me-2"></i>Google Keyword Planner</li>
                                    <li><i class="fas fa-tools text-warning me-2"></i>SEMrush</li>
                                    <li><i class="fas fa-tools text-warning me-2"></i>Ahrefs</li>
                                    <li><i class="fas fa-tools text-warning me-2"></i>Ubersuggest</li>
                                </ul>
                            </div>
                        </div>
                        <h5>Conteúdo do Módulo:</h5>
                        <ul>
                            <li>Como identificar palavras-chave locais relevantes</li>
                            <li>Análise da concorrência local</li>
                            <li>Ferramentas gratuitas e pagas para pesquisa</li>
                            <li>Criação de uma lista de palavras-chave estratégica</li>
                        </ul>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                            <h5>Conteúdo Bloqueado</h5>
                            <p>Adquira o curso para ter acesso a este conteúdo.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Módulo 3 -->
                <div id="modulo3" class="card mb-4">
                    <div class="card-header">
                        <h4><i class="fab fa-google me-2"></i>Módulo 3: Otimização do Google My Business</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($has_access): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Dica Importante:</strong> Este é um dos módulos mais importantes para SEO Local!
                        </div>
                        <h5>Tópicos Abordados:</h5>
                        <ul>
                            <li>Criação e verificação do perfil GMB</li>
                            <li>Otimização completa do perfil</li>
                            <li>Gestão de avaliações e comentários</li>
                            <li>Posts no Google My Business</li>
                            <li>Análise de métricas e insights</li>
                        </ul>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                            <h5>Conteúdo Bloqueado</h5>
                            <p>Adquira o curso para ter acesso a este conteúdo.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Progresso do Curso -->
                <?php if ($has_access): ?>
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-line me-2"></i>Seu Progresso</h5>
                    </div>
                    <div class="card-body">
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">60%</div>
                        </div>
                        <p>Você completou 3 de 5 módulos. Continue assim!</p>
                        <button class="btn btn-success">Marcar Módulo como Concluído</button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scroll para os módulos
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>