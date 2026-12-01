<?php require_once 'config.php'; ?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($loja['nome']) ?> | Produtos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="css/style.css"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark"><div class="container"><a class="navbar-brand fw-bold" href="index.php">URBANIZE</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="menu"><ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="index.php">Início</a></li><li class="nav-item"><a class="nav-link active" href="produtos.php">Produtos</a></li><li class="nav-item"><a class="nav-link" href="contato.php">Contato</a></li><li class="nav-item"><a class="nav-link" href="carrinho.php">🛒 Carrinho</a></li></ul></div></div></nav>
<main class="py-5"><div class="container"><div class="mb-5"><h1 class="fw-bold">Produtos</h1><p class="text-secondary">Conheça nossa coleção Urbanize.</p></div><div class="row g-4">
<?php foreach ($produtos as $produto): ?><div class="col-12 col-sm-6 col-lg-4"><div class="product-card card h-100"><div class="product-image"><img src="imagens/<?= rawurlencode($produto['imagem']) ?>" alt="<?= e($produto['nome']) ?>"></div><div class="card-body text-center"><h3 class="product-name"><?= e($produto['nome']) ?></h3><p class="product-price"><?= moeda($produto['preco']) ?></p>
<?php if ($produto['estoque'] > 0): ?><p class="text-success fw-semibold">Disponível em estoque</p><a href="detalhes.php?produto=<?= e($produto['id']) ?>" class="btn btn-outline-dark">Ver detalhes</a>
<?php else: ?><p class="text-danger fw-semibold">Produto esgotado</p><button class="btn btn-outline-secondary" disabled>Indisponível</button><?php endif; ?></div></div></div><?php endforeach; ?>
</div></div></main><footer class="bg-dark text-white py-4 mt-4"><div class="container text-center"><p class="mb-1 fw-semibold">Urbanize — Loja de Roupas</p><small>Projeto acadêmico — Robério e Isaac</small></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>