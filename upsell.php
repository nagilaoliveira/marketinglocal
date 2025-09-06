<?php
session_start();
require_once 'config/database.php';

// Verificar se usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name']; // Corrigido para user_name
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Upsell - Marketing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .upsell-card {
            transition: transform 0.3s;
            border-left: 4px solid;
        }
        .upsell-card:hover {
            transform: translateY(-2px);
        }
        .upsell-card.success { border-left-color: #28a745; } /* Verde */
        .upsell-card.pending { border-left-color: #ffc107; } /* Amarelo */
        .upsell-card.failed { border-left-color: #dc3545; } /* Vermelho */
        .status-badge {
            font-size: 0.8em;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">Marketing Hub</h4>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="index.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="leads.php">
                                <i class="fas fa-users me-2"></i>Leads
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="seo.php">
                                <i class="fas fa-search me-2"></i>SEO Local
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="customer_service.php">
                                <i class="fas fa-headset me-2"></i>Atendimento
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="upsell.php">
                                <i class="fas fa-chart-line me-2"></i>Upsell
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="retention.php">
                                <i class="fas fa-heart me-2"></i>Retenção
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gestão de Upsell</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUpsellModal">
                            <i class="fas fa-plus me-2"></i>Nova Oportunidade
                        </button>
                    </div>
                </div>

                <!-- Métricas de Upsell -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card success card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Upsells Concluídos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">25</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card pending card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Oportunidades Abertas
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">15</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Receita de Upsell (Mês)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">R\$ 12.500</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Taxa de Sucesso
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">62.5%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-percentage fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtros -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-select">
                            <option>Todos os Status</option>
                            <option>Aberto</option>
                            <option>Concluído</option>
                            <option>Perdido</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option>Todos os Produtos</option>
                            <option>Curso Avançado</option>
                            <option>Consultoria Premium</option>
                            <option>Pacote de Ferramentas</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Buscar por cliente ou produto...">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </div>

                <!-- Lista de Oportunidades de Upsell -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card upsell-card success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">Cliente: Maria Silva</h6>
                                    <span class="badge bg-success status-badge">Concluído</span>
                                </div>
                                <p class="card-text text-muted small">Produto Oferecido: Curso Avançado de Google Ads</p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>Data: 06/09/2025
                                        <i class="fas fa-dollar-sign ms-3 me-1"></i>Valor: R\$ 597,00
                                    </small>
                                </p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Ver Detalhes
                                    </button>
                                    <button class="btn btn-sm btn-info">
                                        <i class="fas fa-history"></i> Histórico
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card upsell-card pending">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">Cliente: João Santos</h6>
                                    <span class="badge bg-warning status-badge">Aberto</span>
                                </div>
                                <p class="card-text text-muted small">Produto Oferecido: Consultoria Premium de SEO</p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>Data: 05/09/2025
                                        <i class="fas fa-dollar-sign ms-3 me-1"></i>Valor: R\$ 1.500,00
                                    </small>
                                </p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Ver Detalhes
                                    </button>
                                    <button class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Marcar como Concluído
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card upsell-card failed">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">Cliente: Ana Costa</h6>
                                    <span class="badge bg-danger status-badge">Perdido</span>
                                </div>
                                <p class="card-text text-muted small">Produto Oferecido: Pacote de Ferramentas de Marketing</p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>Data: 04/09/2025
                                        <i class="fas fa-dollar-sign ms-3 me-1"></i>Valor: R\$ 350,00
                                    </small>
                                </p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Ver Detalhes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Paginação -->
                <nav aria-label="Navegação de páginas">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Anterior</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Próximo</a>
                        </li>
                    </ul>
                </nav>
            </main>
        </div>
    </div>

    <!-- Modal Nova Oportunidade de Upsell -->
    <div class="modal fade" id="addUpsellModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Nova Oportunidade de Upsell</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Cliente</label>
                            <input type="text" class="form-control" placeholder="Nome ou Email do Cliente" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Produto/Serviço Oferecido</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Valor Estimado (R\$)</label>
                            <input type="number" step="0.01" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select">
                                <option>Aberto</option>
                                <option>Concluído</option>
                                <option>Perdido</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Observações</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Salvar Oportunidade</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>