<?php
// Funções auxiliares do sistema

// Retorna a classe CSS do Bootstrap para cada prioridade
function corPrioridade($prioridade) {
    switch ($prioridade) {
        case 'alta':  return 'danger';
        case 'media': return 'warning';
        case 'baixa': return 'success';
        default:      return 'secondary';
    }
}

// Retorna a classe CSS do Bootstrap para cada status
function corStatus($status) {
    switch ($status) {
        case 'aberto':    return 'info';
        case 'andamento': return 'warning';
        case 'fechado':   return 'success';
        default:          return 'secondary';
    }
}

// Retorna o label do status para exibição
function labelStatus($status) {
    switch ($status) {
        case 'aberto':    return 'Aberto';
        case 'andamento': return 'Em Andamento';
        case 'fechado':   return 'Fechado';
        default:          return $status;
    }
}
?>
