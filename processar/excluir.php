<?php
// Processamento de Exclusão de Chamado

require_once __DIR__ . '/../config/database.php';

// Validar ID recebido via GET
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: ../index.php?erro=' . urlencode('ID inválido'));
    exit;
}

// Deletar do banco de dados
$stmt = $pdo->prepare("DELETE FROM chamados WHERE id = :id");
$stmt->execute([':id' => $id]);

header('Location: ../index.php?sucesso=' . urlencode('Chamado excluído com sucesso'));
exit;
