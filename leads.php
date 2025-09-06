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

// Determinar a visualização atual (padrão: cards)
$current_view = isset($_GET['view']) ? $_GET['view'] : 'cards';

$message = ''; // Variável para mensagens de sucesso/erro

// --- Lógica para Adicionar Novo Lead ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_lead'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $company = trim($_POST['company']);
    $source = trim($_POST['source']);
    $notes = trim($_POST['notes']);

    // Validação básica
    if (empty($name) || empty($email)) {
        $message = '<div class="alert alert-danger" role="alert">Nome e E-mail são campos obrigatórios!</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-danger" role="alert">Formato de e-mail inválido!</div>';
    } else {
        try {
            // Verificar se o e-mail já existe
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE email = ?");
            $stmt_check->execute([$email]);
            if ($stmt_check->fetchColumn() > 0) {
                $message = '<div class="alert alert-danger" role="alert">Este e-mail já está cadastrado como lead.</div>';
            } else {
                // Inserir o novo lead no banco de dados
                $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, company, source, notes) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $company, $source, $notes]);
                $message = '<div class="alert alert-success" role="alert">Lead "' . htmlspecialchars($name) . '" adicionado com sucesso!</div>';
                // Redirecionar para evitar reenvio do formulário ao recarregar a página
                header('Location: leads.php?view=' . $current_view . '&msg=add_success');
                exit();
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger" role="alert">Erro ao adicionar lead: ' . $e->getMessage() . '</div>';
        }
    }
}

// --- Lógica para Atualizar Lead ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_lead'])) {
    $id = $_POST['id']; // Hidden input for lead ID
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $company = trim($_POST['company']);
    $source = trim($_POST['source']);
    $notes = trim($_POST['notes']);
    $status = trim($_POST['status']); // Novo: campo de status

    // Validação básica
    if (empty($name) || empty($email) || empty($id)) {
        $message = '<div class="alert alert-danger" role="alert">Nome, E-mail e ID do Lead são obrigatórios para atualização!</div>';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-danger" role="alert">Formato de e-mail inválido!</div>';
    } else {
        try {
            // Verificar se o e-mail já existe para outro lead (exceto o que está sendo editado)
            $stmt_check_email = $pdo->prepare("SELECT COUNT(*) FROM leads WHERE email = ? AND id != ?");
            $stmt_check_email->execute([$email, $id]);
            if ($stmt_check_email->fetchColumn() > 0) {
                $message = '<div class="alert alert-danger" role="alert">Este e-mail já está cadastrado para outro lead.</div>';
            } else {
                // Atualizar o lead no banco de dados
                $stmt = $pdo->prepare("UPDATE leads SET name = ?, email = ?, phone = ?, company = ?, source = ?, notes = ?, status = ? WHERE id = ?");
                $stmt->execute([$name, $email, $phone, $company, $source, $notes, $status, $id]);
                $message = '<div class="alert alert-success" role="alert">Lead "' . htmlspecialchars($name) . '" atualizado com sucesso!</div>';
                header('Location: leads.php?view=' . $current_view . '&msg=update_success');
                exit();
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger" role="alert">Erro ao atualizar lead: ' . $e->getMessage() . '</div>';
        }
    }
}

// Exibir mensagem de sucesso/erro após redirecionamento
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'add_success') {
        $message = '<div class="alert alert-success" role="alert">Lead adicionado com sucesso!</div>';
    } elseif ($_GET['msg'] == 'update_success') {
        $message = '<div class="alert alert-success" role="alert">Lead atualizado com sucesso!</div>';
    }
}

// --- Lógica para Carregar Leads do Banco de Dados ---
$leads = [];
try {
    $stmt_leads = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC");
    $leads = $stmt_leads->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = '<div class="alert alert-danger" role="alert">Erro ao carregar leads: ' . $e->getMessage() . '</div>';
}

// Função auxiliar para obter a classe de cor do badge de status
function getStatusBadgeClass($status) {
    switch ($status) {
        case 'Novo': return 'bg-primary';
        case 'Em Contato': return 'bg-warning text-dark';
        case 'Qualificado': return 'bg-success';
        case 'Convertido': return 'bg-info';
        case 'Perdido': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Leads - Marketing Platform</title>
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
        .metric-card.new { border-left-color: #007bff; } /* Azul */
        .metric-card.contacted { border-left-color: #ffc107; } /* Amarelo */
        .metric-card.qualified { border-left-color: #28a745; } /* Verde */
        .status-badge {
            font-size: 0.8em;
        }

        /* Estilos para o Kanban */
        .kanban-board {
            display: flex;
            overflow-x: auto;
            gap: 15px;
            padding-bottom: 15px;
        }
        .kanban-column {
            flex: 0 0 300px; /* Largura fixa para as colunas */
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .kanban-column-header {
            font-weight: bold;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .kanban-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 1px 2px rgba(0,0,0,.05);
            /* cursor: grab; */ /* Descomente para drag-and-drop futuro */
        }
        /* .kanban-card:active {
            cursor: grabbing;
        } */
        .kanban-card .card-title {
            font-size: 1em;
            margin-bottom: 5px;
        }
        .kanban-card .card-text {
            font-size: 0.85em;
            color: #666;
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
                            <a class="nav-link text-white active" href="leads.php">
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
                    <h1 class="h2">Gestão de Leads</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLeadModal">
                            <i class="fas fa-plus me-2"></i>Adicionar Novo Lead
                        </button>
                    </div>
                </div>

                <?php echo $message; // Exibe mensagens de sucesso/erro ?>

                <!-- Métricas de Leads (Agora dinâmicas com base nos dados do banco) -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card new card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Total de Leads
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($leads) ?></div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-user-plus fa-2x text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card contacted card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Leads em Contato
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php
                                            $contacted_leads = array_filter($leads, function($lead) {
                                                return $lead['status'] == 'Em Contato';
                                            });
                                            echo count($contacted_leads);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-phone-volume fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card metric-card qualified card-stats h-100">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Leads Qualificados
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php
                                            $qualified_leads = array_filter($leads, function($lead) {
                                                return $lead['status'] == 'Qualificado';
                                            });
                                            echo count($qualified_leads);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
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
                                            Leads Convertidos
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            <?php
                                            $converted_leads = array_filter($leads, function($lead) {
                                                return $lead['status'] == 'Convertido';
                                            });
                                            echo count($converted_leads);
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-percentage fa-2x text-info"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botões de Visualização -->
                <div class="d-flex justify-content-end mb-3">
                    <div class="btn-group" role="group" aria-label="Opções de Visualização">
                        <a href="?view=cards" class="btn btn-outline-primary <?= ($current_view == 'cards') ? 'active' : '' ?>">
                            <i class="fas fa-th-large"></i> Cards
                        </a>
                        <a href="?view=list" class="btn btn-outline-primary <?= ($current_view == 'list') ? 'active' : '' ?>">
                            <i class="fas fa-list"></i> Lista
                        </a>
                        <a href="?view=kanban" class="btn btn-outline-primary <?= ($current_view == 'kanban') ? 'active' : '' ?>">
                            <i class="fas fa-columns"></i> Kanban
                        </a>
                    </div>
                </div>

                <!-- Filtros (ainda estáticos) -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Todos os Status</option>
                            <option value="Novo">Novo</option>
                            <option value="Em Contato">Em Contato</option>
                            <option value="Qualificado">Qualificado</option>
                            <option value="Convertido">Convertido</option>
                            <option value="Perdido">Perdido</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Todas as Origens</option>
                            <option value="Website">Website</option>
                            <option value="Redes Sociais">Redes Sociais</option>
                            <option value="Indicação">Indicação</option>
                            <option value="Evento">Evento</option>
                            <option value="Outro">Outro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" placeholder="Buscar por nome, email ou empresa...">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                </div>

                <!-- Conteúdo da Visualização -->
                <?php if ($current_view == 'cards'): ?>
                    <!-- Visualização em Cards -->
                    <div class="row">
                        <?php if (empty($leads)): ?>
                            <div class="col-12">
                                <div class="alert alert-info text-center" role="alert">
                                    Nenhum lead encontrado. Adicione um novo lead para começar!
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($leads as $lead): ?>
                            <div class="col-md-6 mb-3">
                                <div class="card lead-card <?= strtolower(str_replace(' ', '-', $lead['status'])) ?>">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0"><?= htmlspecialchars($lead['name']) ?></h6>
                                            <span class="badge <?= getStatusBadgeClass($lead['status']) ?> status-badge"><?= htmlspecialchars($lead['status']) ?></span>
                                        </div>
                                        <p class="card-text text-muted small">Email: <?= htmlspecialchars($lead['email']) ?></p>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                <?php if (!empty($lead['company'])): ?><i class="fas fa-building me-1"></i>Empresa: <?= htmlspecialchars($lead['company']) ?><?php endif; ?>
                                                <?php if (!empty($lead['source'])): ?><i class="fas fa-globe ms-3 me-1"></i>Origem: <?= htmlspecialchars($lead['source']) ?><?php endif; ?>
                                            </small>
                                        </p>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Ver Detalhes
                                            </button>
                                            <button class="btn btn-sm btn-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editLeadModal"
                                                    data-lead-id="<?= $lead['id'] ?>"
                                                    data-lead-name="<?= htmlspecialchars($lead['name']) ?>"
                                                    data-lead-email="<?= htmlspecialchars($lead['email']) ?>"
                                                    data-lead-phone="<?= htmlspecialchars($lead['phone']) ?>"
                                                    data-lead-company="<?= htmlspecialchars($lead['company']) ?>"
                                                    data-lead-source="<?= htmlspecialchars($lead['source']) ?>"
                                                    data-lead-notes="<?= htmlspecialchars($lead['notes']) ?>"
                                                    data-lead-status="<?= htmlspecialchars($lead['status']) ?>">
                                                <i class="fas fa-edit"></i> Editar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php elseif ($current_view == 'list'): ?>
                    <!-- Visualização em Lista (Tabela) -->
                    <div class="table-responsive">
                        <?php if (empty($leads)): ?>
                            <div class="alert alert-info text-center" role="alert">
                                Nenhum lead encontrado. Adicione um novo lead para começar!
                            </div>
                        <?php else: ?>
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Empresa</th>
                                        <th>Origem</th>
                                        <th>Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($leads as $lead): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($lead['name']) ?></td>
                                        <td><?= htmlspecialchars($lead['email']) ?></td>
                                        <td><?= htmlspecialchars($lead['company']) ?></td>
                                        <td><?= htmlspecialchars($lead['source']) ?></td>
                                        <td><span class="badge <?= getStatusBadgeClass($lead['status']) ?>"><?= htmlspecialchars($lead['status']) ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-info"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editLeadModal"
                                                    data-lead-id="<?= $lead['id'] ?>"
                                                    data-lead-name="<?= htmlspecialchars($lead['name']) ?>"
                                                    data-lead-email="<?= htmlspecialchars($lead['email']) ?>"
                                                    data-lead-phone="<?= htmlspecialchars($lead['phone']) ?>"
                                                    data-lead-company="<?= htmlspecialchars($lead['company']) ?>"
                                                    data-lead-source="<?= htmlspecialchars($lead['source']) ?>"
                                                    data-lead-notes="<?= htmlspecialchars($lead['notes']) ?>"
                                                    data-lead-status="<?= htmlspecialchars($lead['status']) ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                <?php elseif ($current_view == 'kanban'): ?>
                    <!-- Visualização em Kanban -->
                    <div class="kanban-board">
                        <?php
                        $kanban_columns = [
                            'Novo' => [],
                            'Em Contato' => [],
                            'Qualificado' => [],
                            'Convertido' => [],
                            'Perdido' => []
                        ];

                        foreach ($leads as $lead) {
                            if (isset($kanban_columns[$lead['status']])) {
                                $kanban_columns[$lead['status']][] = $lead;
                            }
                        }
                        ?>

                        <?php foreach ($kanban_columns as $status => $leads_in_column): ?>
                            <div class="kanban-column">
                                <div class="kanban-column-header">
                                    <span><?= htmlspecialchars($status) ?> <span class="badge <?= getStatusBadgeClass($status) ?>"><?= count($leads_in_column) ?></span></span>
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-plus"></i></button>
                                </div>
                                <div class="kanban-column-body">
                                    <?php if (empty($leads_in_column)): ?>
                                        <div class="text-muted small text-center py-3">Nenhum lead neste status.</div>
                                    <?php else: ?>
                                        <?php foreach ($leads_in_column as $lead): ?>
                                            <div class="kanban-card">
                                                <h6 class="card-title"><?= htmlspecialchars($lead['name']) ?></h6>
                                                <p class="card-text"><?= htmlspecialchars($lead['email']) ?></p>
                                                <small class="text-muted">
                                                    <?php if (!empty($lead['company'])): ?><?= htmlspecialchars($lead['company']) ?><?php endif; ?>
                                                    <?php if (!empty($lead['source'])): ?> - <?= htmlspecialchars($lead['source']) ?><?php endif; ?>
                                                </small>
                                                <div class="mt-2">
                                                    <button class="btn btn-sm btn-outline-info w-100"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editLeadModal"
                                                            data-lead-id="<?= $lead['id'] ?>"
                                                            data-lead-name="<?= htmlspecialchars($lead['name']) ?>"
                                                            data-lead-email="<?= htmlspecialchars($lead['email']) ?>"
                                                            data-lead-phone="<?= htmlspecialchars($lead['phone']) ?>"
                                                            data-lead-company="<?= htmlspecialchars($lead['company']) ?>"
                                                            data-lead-source="<?= htmlspecialchars($lead['source']) ?>"
                                                            data-lead-notes="<?= htmlspecialchars($lead['notes']) ?>"
                                                            data-lead-status="<?= htmlspecialchars($lead['status']) ?>">
                                                        <i class="fas fa-edit"></i> Editar
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="alert alert-info mt-3" role="alert">
                        **Nota:** A funcionalidade de arrastar e soltar (drag-and-drop) para o Kanban requer JavaScript avançado e integração com o banco de dados para atualizar o status dos leads. Esta é uma representação visual estática.
                    </div>
                <?php endif; ?>

                <!-- Paginação (ainda estática) -->
                <nav aria-label="Navegação de páginas" class="mt-4">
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

    <!-- Modal Adicionar Novo Lead (mantido) -->
    <div class="modal fade" id="addLeadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Adicionar Novo Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="leads.php?view=<?= $current_view ?>">
                        <div class="mb-3">
                            <label for="leadName" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="leadName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="leadEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="leadEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="leadPhone" class="form-label">Telefone (Opcional)</label>
                            <input type="text" class="form-control" id="leadPhone" name="phone">
                        </div>
                        <div class="mb-3">
                            <label for="leadCompany" class="form-label">Empresa (Opcional)</label>
                            <input type="text" class="form-control" id="leadCompany" name="company">
                        </div>
                        <div class="mb-3">
                            <label for="leadSource" class="form-label">Origem do Lead</label>
                            <select class="form-select" id="leadSource" name="source">
                                <option value="Website">Website</option>
                                <option value="Redes Sociais">Redes Sociais</option>
                                <option value="Indicação">Indicação</option>
                                <option value="Evento">Evento</option>
                                <option value="Outro">Outro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="leadNotes" class="form-label">Observações</label>
                            <textarea class="form-control" id="leadNotes" name="notes" rows="3"></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="add_lead" class="btn btn-primary">Salvar Lead</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- NOVO: Modal Editar Lead -->
    <div class="modal fade" id="editLeadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Lead</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="leads.php?view=<?= $current_view ?>">
                        <input type="hidden" id="editLeadId" name="id">
                        <div class="mb-3">
                            <label for="editLeadName" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="editLeadName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editLeadEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="editLeadEmail" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="editLeadPhone" class="form-label">Telefone (Opcional)</label>
                            <input type="text" class="form-control" id="editLeadPhone" name="phone">
                        </div>
                        <div class="mb-3">
                            <label for="editLeadCompany" class="form-label">Empresa (Opcional)</label>
                            <input type="text" class="form-control" id="editLeadCompany" name="company">
                        </div>
                        <div class="mb-3">
                            <label for="editLeadSource" class="form-label">Origem do Lead</label>
                            <select class="form-select" id="editLeadSource" name="source">
                                <option value="Website">Website</option>
                                <option value="Redes Sociais">Redes Sociais</option>
                                <option value="Indicação">Indicação</option>
                                <option value="Evento">Evento</option>
                                <option value="Outro">Outro</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editLeadNotes" class="form-label">Observações</label>
                            <textarea class="form-control" id="editLeadNotes" name="notes" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="editLeadStatus" class="form-label">Status</label>
                            <select class="form-select" id="editLeadStatus" name="status">
                                <option value="Novo">Novo</option>
                                <option value="Em Contato">Em Contato</option>
                                <option value="Qualificado">Qualificado</option>
                                <option value="Convertido">Convertido</option>
                                <option value="Perdido">Perdido</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="update_lead" class="btn btn-primary">Salvar Alterações</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Torna o array de leads do PHP disponível para o JavaScript
        const allLeads = <?= json_encode($leads) ?>;

        // JavaScript para preencher o modal de edição de lead
        const editLeadModal = document.getElementById('editLeadModal');
        editLeadModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget; // Botão que acionou o modal
            const leadId = button.getAttribute('data-lead-id');

            // Encontra o lead correspondente no array allLeads
            const lead = allLeads.find(l => l.id == leadId); // Usa == para coerção de tipo, pois leadId do atributo é string

            if (lead) {
                // Preenche os campos do formulário do modal com os dados do lead
                editLeadModal.querySelector('#editLeadId').value = lead.id;
                editLeadModal.querySelector('#editLeadName').value = lead.name;
                editLeadModal.querySelector('#editLeadEmail').value = lead.email;
                editLeadModal.querySelector('#editLeadPhone').value = lead.phone;
                editLeadModal.querySelector('#editLeadCompany').value = lead.company;
                editLeadModal.querySelector('#editLeadSource').value = lead.source;
                editLeadModal.querySelector('#editLeadNotes').value = lead.notes;
                editLeadModal.querySelector('#editLeadStatus').value = lead.status; // Preenche o campo de status
            }
        });
    </script>
</body>
</html>