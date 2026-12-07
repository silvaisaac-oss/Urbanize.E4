<?php
require_once __DIR__ . '/../conexao.php'; require_once '_upload.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0; $edicao = $id > 0;
$p = ['nome'=>'','descricao'=>'','preco'=>'','estoque'=>'0','categoria'=>'','imagem'=>null];
if ($edicao) { $existente = produtoPorId($id); if (!$existente) { http_response_code(404); exit('Produto não encontrado.'); } $p = $existente; }
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p['nome'] = trim($_POST['nome'] ?? ''); $p['descricao'] = trim($_POST['descricao'] ?? '');
    $p['preco'] = str_replace(',', '.', trim($_POST['preco'] ?? '')); $p['estoque'] = trim($_POST['estoque'] ?? '0'); $p['categoria'] = trim($_POST['categoria'] ?? '');
    try {
        if ($p['nome']==='' || $p['descricao']==='' || $p['categoria']==='') throw new RuntimeException('Preencha nome, descrição e categoria.');
        if (!is_numeric($p['preco']) || (float)$p['preco'] < 0) throw new RuntimeException('Informe um preço válido.');
        if (filter_var($p['estoque'], FILTER_VALIDATE_INT) === false || (int)$p['estoque'] < 0) throw new RuntimeException('Informe um estoque inteiro igual ou maior que zero.');
        $p['imagem'] = salvarImagem($_FILES['imagem'] ?? null, $p['imagem']);
        if ($edicao) {
            $sql='UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, categoria=?, imagem=? WHERE id=?';
            conectar()->prepare($sql)->execute([$p['nome'],$p['descricao'],$p['preco'],(int)$p['estoque'],$p['categoria'],$p['imagem'],$id]);
        } else {
            $sql='INSERT INTO produtos (nome,descricao,preco,estoque,categoria,imagem) VALUES (?,?,?,?,?,?)';
            conectar()->prepare($sql)->execute([$p['nome'],$p['descricao'],$p['preco'],(int)$p['estoque'],$p['categoria'],$p['imagem']]);
        }
        header('Location: index.php?salvo=1'); exit;
    } catch (Throwable $ex) { $erro = $ex->getMessage(); }
}
require '_topo.php';
?>
<h1 class="fw-bold mb-4"><?= $edicao ? 'Editar produto' : 'Cadastrar produto' ?></h1>
<?php if($erro): ?><div class="alert alert-danger"><?= e($erro) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm p-4" style="max-width:850px">
<div class="row g-3"><div class="col-md-8"><label class="form-label">Nome do produto *</label><input class="form-control" name="nome" maxlength="120" required value="<?= e($p['nome']) ?>"></div><div class="col-md-4"><label class="form-label">Categoria *</label><input class="form-control" name="categoria" maxlength="60" required value="<?= e($p['categoria']) ?>" placeholder="Ex.: Camisetas"></div>
<div class="col-md-4"><label class="form-label">Preço (R$) *</label><input class="form-control" type="number" name="preco" min="0" step="0.01" required value="<?= e($p['preco']) ?>"></div><div class="col-md-4"><label class="form-label">Estoque *</label><input class="form-control" type="number" name="estoque" min="0" step="1" required value="<?= e($p['estoque']) ?>"></div>
<div class="col-12"><label class="form-label">Descrição *</label><textarea class="form-control" name="descricao" rows="4" required><?= e($p['descricao']) ?></textarea></div>
<div class="col-12"><label class="form-label">Imagem do produto (recurso extra)</label><input class="form-control" type="file" name="imagem" accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text">Formatos: JPG, PNG, WEBP ou GIF. Limite de 3 MB. Se não enviar imagem, a imagem atual será mantida.</div><?php if($p['imagem']): ?><img class="mt-3 border rounded p-2" src="../<?= e(urlImagem($p['imagem'])) ?>" alt="Imagem atual" style="width:130px;height:130px;object-fit:contain"><?php endif; ?></div>
</div><div class="mt-4"><button class="btn btn-dark"><?= $edicao ? 'Salvar alterações' : 'Cadastrar produto' ?></button> <a class="btn btn-outline-secondary" href="index.php">Cancelar</a></div></form>
<?php require '_fim.php'; ?>