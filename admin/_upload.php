<?php
function salvarImagem(?array $arquivo, ?string $imagemAtual = null): ?string {
    if (!$arquivo || ($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $imagemAtual;
    if ($arquivo['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Falha no envio da imagem.');
    if ($arquivo['size'] > 3 * 1024 * 1024) throw new RuntimeException('A imagem deve ter no máximo 3 MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE); $mime = $finfo->file($arquivo['tmp_name']);
    $permitidos = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp', 'image/gif'=>'gif'];
    if (!isset($permitidos[$mime])) throw new RuntimeException('Formato inválido. Envie JPG, PNG, WEBP ou GIF.');
    $nome = bin2hex(random_bytes(16)) . '.' . $permitidos[$mime];
    $destino = __DIR__ . '/../uploads/' . $nome;
    if (!move_uploaded_file($arquivo['tmp_name'], $destino)) throw new RuntimeException('Não foi possível salvar a imagem.');
    if ($imagemAtual && str_starts_with($imagemAtual, 'uploads/')) { $antiga = __DIR__ . '/../' . $imagemAtual; if (is_file($antiga)) @unlink($antiga); }
    return 'uploads/' . $nome;
}
