<?php
// Página de Cadastro de Novo Chamado

$pageTitle = 'Cadastrar Novo Chamado';
$msg_erro = $_GET['erro'] ?? '';

require_once __DIR__ . '/views/header.php';
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Cadastrar Novo Chamado</h4>
            </div>
            <div class="card-body">

                <?php if ($msg_erro): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($msg_erro) ?></div>
                <?php endif; ?>

                <form action="processar/cadastrar.php" method="POST">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="4" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="prioridade" class="form-label">Prioridade</label>
                            <select class="form-select" id="prioridade" name="prioridade">
                                <option value="baixa">Baixa</option>
                                <option value="media" selected>Média</option>
                                <option value="alta">Alta</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="aberto" selected>Aberto</option>
                                <option value="andamento">Em Andamento</option>
                                <option value="fechado">Fechado</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar Chamado</button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/views/footer.php'; ?>
