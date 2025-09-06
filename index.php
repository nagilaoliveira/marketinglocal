<?php
session_start();
require_once 'config/database.php';

// Verificar se usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['user_name']; // Nome do usuário logado
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Marketing Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .metric-card {
            transition: transform 0.3s;
            border-left: 4px solid;
        }
        .metric-card:hover {
            transform: translateY(-2px);
        }
        .metric-card.leads { border-left-color: #007bff; } /* Azul */
        .metric-card.customers { border-left-color: #28a745; } /* Verde */
        .metric-card.revenue { border-left-color: #ffc107; } /* Amarelo */
        .metric-card.conversion { border-left-color: #6f42c1; } /* Roxo */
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
                            <a class="nav-link text-white active" href="index.php">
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
                            <a class="nav-link text-white" href="retention.php">
                                <i class="fas fa-heart me-2"></i>Retenção
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Sair
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted">Bem-vinda, <?= htmlspecialchars($username) ?>!</span>
                    </div>
                </div>

                <!-- Métricas Principais -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card leads card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total de Leads (Mês)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">1.250</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-users fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card customers card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Clientes Ativos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">850</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card revenue card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Receita Mensal
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">R\$ 45.000</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card conversion card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Taxa de Conversão
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">3.5%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Gráficos de Desempenho -->
                <div class="row mb-4">
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Leads Gerados por Mês</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="leadsChart" width="100%" height="50"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Receita Mensal</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="revenueChart" width="100%" height="50"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Atividades Recentes / Notificações -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-primary">Atividades Recentes</h6>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-check-circle text-success me-2"></i>Ticket #001 resolvido por Maria Silva.
                                        <span class="float-end text-muted small">5 min atrás</span>
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-user-plus text-primary me-2"></i>Novo lead cadastrado: João Santos.
                                        <span class="float-end text-muted small">1 hora atrás</span>
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-chart-line text-info me-2"></i>Oportunidade de Upsell para Ana Costa atualizada.
                                        <span class="float-end text-muted small">3 horas atrás</span>
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-search text-warning me-2"></i>Relatório de SEO Local gerado.
                                        <span class="float-end text-muted small">Ontem</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Gráfico de Leads Gerados
        const ctxLeads = document.getElementById('leadsChart').getContext('2d');
        const leadsChart = new Chart(ctxLeads, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Leads',
                    data: [800, 950, 1100, 1050, 1200, 1250],
                    backgroundColor: 'rgba(0, 123, 255, 0.5)',
                    borderColor: 'rgba(0, 123, 255, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Número de Leads'
                        }
                    }
                }
            }
        });

        // Gráfico de Receita Mensal
        const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                datasets: [{
                    label: 'Receita (R\$)',
                    data: [35000, 38000, 42000, 40000, 43000, 45000],
                    borderColor: 'rgba(255, 193, 7, 1)',
                    backgroundColor: 'rgba(255, 193, 7, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Valor (R\$)'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>