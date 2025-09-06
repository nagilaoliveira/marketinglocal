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
    <title>Gestão de Retenção - Marketing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .retention-card {
            transition: transform 0.3s;
            border-left: 4px solid;
        }
        .retention-card:hover {
            transform: translateY(-2px);
        }
        .retention-card.positive { border-left-color: #28a745; } /* Verde */
        .retention-card.neutral { border-left-color: #007bff; } /* Azul */
        .retention-card.negative { border-left-color: #dc3545; } /* Vermelho */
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
                            <a class="nav-link text-white" href="upsell.php">
                                <i class="fas fa-chart-line me-2"></i>Upsell
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white active" href="retention.php">
                                <i class="fas fa-heart me-2"></i>Retenção
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Gestão de Retenção</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addInitiativeModal">
                            <i class="fas fa-plus me-2"></i>Nova Iniciativa
                        </button>
                    </div>
                </div>

                <!-- Métricas de Retenção -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card positive card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Taxa de Retenção
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">87.2%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-heart fa-2x text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card negative card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                            Taxa de Churn (Mensal)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">2.8%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-slash fa-2x text-danger"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card neutral card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            LTV (Valor Vitalício do Cliente)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">R$ 1.500</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-primary"></i>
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
                                            NPS (Net Promoter Score)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">75</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-smile fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráfico de Retenção/Churn -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Evolução da Retenção e Churn</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="retentionChart" width="100" height="40"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Iniciativas de Retenção -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Iniciativas de Retenção Ativas</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Iniciativa</th>
                                                <th>Descrição</th>
                                                <th>Status</th>
                                                <th>Responsável</th>
                                                <th>Próxima Ação</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Programa de Fidelidade</td>
                                                <td>Oferecer pontos e descontos para clientes antigos.</td>
                                                <td><span class="badge bg-success">Ativo</span></td>
                                                <td>Marketing</td>
                                                <td>Lançar nova campanha de pontos</td>
                                            </tr>
                                            <tr>
                                                <td>Pesquisa de Satisfação</td>
                                                <td>Coletar feedback para identificar pontos de melhoria.</td>
                                                <td><span class="badge bg-info">Em Andamento</span></td>
                                                <td>CS</td>
                                                <td>Analisar resultados da última pesquisa</td>
                                            </tr>
                                            <tr>
                                                <td>Conteúdo Exclusivo</td>
                                                <td>Disponibilizar materiais avançados para assinantes.</td>
                                                <td><span class="badge bg-success">Ativo</span></td>
                                                <td>Conteúdo</td>
                                                <td>Publicar novo e-book</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Nova Iniciativa de Retenção -->
    <div class="modal fade" id="addInitiativeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Nova Iniciativa de Retenção</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Nome da Iniciativa</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descrição</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Responsável</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select">
                                <option>Ativo</option>
                                <option>Em Andamento</option>
                                <option>Planejado</option>
                                <option>Concluído</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Salvar Iniciativa</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Gráfico de evolução de retenção/churn
        const ctxRetention = document.getElementById('retentionChart').getContext('2d');
        const retentionChart = new Chart(ctxRetention, {
            type: 'line',
            data: {
                labels: ['Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                datasets: [{
                    label: 'Taxa de Retenção (%)',
                    data: [85, 87, 86, 88, 87, 89],
                    borderColor: 'rgb(40, 167, 69)', // Verde
                    backgroundColor: 'rgba(40, 167, 69, 0.2)',
                    tension: 0.1,
                    fill: false
                },
                {
                    label: 'Taxa de Churn (%)',
                    data: [3.5, 3.0, 3.2, 2.8, 3.0, 2.5],
                    borderColor: 'rgb(220, 53, 69)', // Vermelho
                    backgroundColor: 'rgba(220, 53, 69, 0.2)',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Porcentagem (%)'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>