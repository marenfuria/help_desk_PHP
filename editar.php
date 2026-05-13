<?php
// Página de Edição de Chamado

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Editar Chamado';
$msg_erro = $_GET['erro'] ?? '';

// Validar ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php?erro=' . urlencode('ID inválido'));
    exit;
}

// Buscar chamado pelo ID
$stmt = $pdo->prepare("SELECT * FROM chamados WHERE id = :id");
$stmt->execute([':id' => $id]);
$chamado = $stmt->fetch();

if (!$chamado) {
    header('Location: index.php?erro=' . urlencode('Chamado não encontrado'));
    exit;
}

require_once __DIR__ . '/views/header.php';
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0">Editar Chamado #<?= $chamado['id'] ?></h4>
            </div>
            <div class="card-body">

                <?php if ($msg_erro): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($msg_erro) ?></div>
                <?php endif; ?>

                <form action="processar/editar.php" method="POST">
                    <input type="hidden" name="id" value="<?= $chamado['id'] ?>">

                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               maxlength="100" value="<?= htmlspecialchars($chamado['titulo']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="descricao" name="descricao" 
                                  rows="4" required><?= htmlspecialchars($chamado['descricao']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prioridade" class="form-label">Prioridade</label>
                            <select class="form-select" id="prioridade" name="prioridade">
                                <option value="baixa" <?= $chamado['prioridade'] === 'baixa' ? 'selected' : '' ?>>Baixa</option>
                                <option value="media" <?= $chamado['prioridade'] === 'media' ? 'selected' : '' ?>>Média</option>
                                <option value="alta" <?= $chamado['prioridade'] === 'alta' ? 'selected' : '' ?>>Alta</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="aberto" <?= $chamado['status'] === 'aberto' ? 'selected' : '' ?>>Aberto</option>
                                <option value="andamento" <?= $chamado['status'] === 'andamento' ? 'selected' : '' ?>>Em Andamento</option>
                                <option value="fechado" <?= $chamado['status'] === 'fechado' ? 'selected' : '' ?>>Fechado</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-warning">Salvar Alterações</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
