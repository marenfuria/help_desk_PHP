<?php
// Página principal - Listagem de Chamados

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Listagem de Chamados';

// Parâmetros de filtro e ordenação
$filtro_status = $_GET['status'] ?? '';
$ordem = ($_GET['ordem'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

// Mensagens de feedback
$msg_sucesso = $_GET['sucesso'] ?? '';
$msg_erro = $_GET['erro'] ?? '';

// Buscar chamados com filtro
$sql = "SELECT * FROM chamados";
$params = [];

if (in_array($filtro_status, ['aberto', 'andamento', 'fechado'])) {
    $sql .= " WHERE status = :status";
    $params[':status'] = $filtro_status;
}

$sql .= " ORDER BY data_criacao " . ($ordem === 'asc' ? 'ASC' : 'DESC');

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$chamados = $stmt->fetchAll();

require_once __DIR__ . '/views/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Chamados do Sistema</h2>
    <a href="cadastrar.php" class="btn btn-primary">+ Novo Chamado</a>
</div>

<?php if ($msg_sucesso): ?>
    <div class="alert alert-success"><?= htmlspecialchars($msg_sucesso) ?></div>
<?php endif; ?>

<?php if ($msg_erro): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($msg_erro) ?></div>
<?php endif; ?>

<!-- Filtros por Status -->
<div class="mb-3">
    <strong>Filtrar por Status:</strong>
    <a href="index.php" class="btn btn-sm btn-outline-secondary <?= empty($filtro_status) ? 'active' : '' ?>">Todos</a>
    <a href="index.php?status=aberto&ordem=<?= $ordem ?>" class="btn btn-sm btn-outline-info <?= $filtro_status === 'aberto' ? 'active' : '' ?>">Aberto</a>
    <a href="index.php?status=andamento&ordem=<?= $ordem ?>" class="btn btn-sm btn-outline-warning <?= $filtro_status === 'andamento' ? 'active' : '' ?>">Em Andamento</a>
    <a href="index.php?status=fechado&ordem=<?= $ordem ?>" class="btn btn-sm btn-outline-success <?= $filtro_status === 'fechado' ? 'active' : '' ?>">Fechado</a>

    <strong class="ms-3">Ordenar:</strong>
    <a href="index.php?status=<?= $filtro_status ?>&ordem=desc" class="btn btn-sm btn-outline-dark <?= $ordem === 'desc' ? 'active' : '' ?>">Mais Recentes</a>
    <a href="index.php?status=<?= $filtro_status ?>&ordem=asc" class="btn btn-sm btn-outline-dark <?= $ordem === 'asc' ? 'active' : '' ?>">Mais Antigos</a>
</div>

<!-- Tabela de Chamados -->
<table class="table table-striped table-hover">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Prioridade</th>
            <th>Status</th>
            <th>Data de Criação</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($chamados)): ?>
            <tr>
                <td colspan="6" class="text-center text-muted">Nenhum chamado encontrado.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($chamados as $chamado): ?>
            <tr>
                <td><?= $chamado['id'] ?></td>
                <td><?= htmlspecialchars($chamado['titulo']) ?></td>
                <td>
                    <span class="badge bg-<?= corPrioridade($chamado['prioridade']) ?>">
                        <?= ucfirst($chamado['prioridade']) ?>
                    </span>
                </td>
                <td>
                    <span class="badge bg-<?= corStatus($chamado['status']) ?>">
                        <?= labelStatus($chamado['status']) ?>
                    </span>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($chamado['data_criacao'])) ?></td>
                <td>
                    <a href="editar.php?id=<?= $chamado['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                    <a href="processar/excluir.php?id=<?= $chamado['id'] ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Tem certeza que deseja excluir este chamado?')">
                        Excluir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/views/footer.php'; ?>
