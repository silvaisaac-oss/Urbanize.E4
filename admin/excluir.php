<?php
require_once __DIR__ . '/../conexao.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $produto = produtoPorId((int)$id);
    if ($produto) {
        conectar()->prepare('DELETE FROM produtos WHERE id = ?')->execute([$id]);
        if ($produto['imagem'] && str_starts_with($produto['imagem'], 'uploads/')) { $arquivo = __DIR__ . '/../' . $produto['imagem']; if (is_file($arquivo)) @unlink($arquivo); }
    }
}
header('Location: index.php?excluido=1'); exit;
