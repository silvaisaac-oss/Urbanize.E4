<?php
require_once 'config.php';
$erros=[]; $enviado=false;
$dados=["nome"=>"","email"=>"","telefone"=>"","assunto"=>"","mensagem"=>""];
if ($_SERVER["REQUEST_METHOD"]==="POST") {
 foreach ($dados as $campo=>$v) { $dados[$campo]=trim($_POST[$campo]??""); if($dados[$campo]==="") $erros[$campo]="Este campo é obrigatório."; }
 if($dados["email"]!=="" && !filter_var($dados["email"],FILTER_VALIDATE_EMAIL)) $erros["email"]="Digite um e-mail válido.";
 $tel=preg_replace('/\\D/','',$dados["telefone"]);
 if($dados["telefone"]!=="" && !in_array(strlen($tel),[10,11],true)) $erros["telefone"]="Informe telefone com DDD (10 ou 11 números).";
 if(!$erros) $enviado=true;
}
function campo($dados,$nome){return htmlspecialchars($dados[$nome],ENT_QUOTES,"UTF-8");}
?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Urbanize | Contato</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="css/style.css"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top"><div class="container"><a class="navbar-brand fw-bold" href="index.php">URBANIZE</a><div class="navbar-nav ms-auto"><a class="nav-link" href="index.php">Início</a><a class="nav-link" href="produtos.php">Produtos</a><a class="nav-link active" href="contato.php">Contato</a><a class="nav-link" href="carrinho.php">🛒 Carrinho</a></div></div></nav>
<main class="py-5"><div class="container"><div class="row g-5"><div class="col-lg-5"><h1 class="fw-bold">Entre em contato</h1><p class="text-secondary">Envie sua mensagem para a Urbanize.</p><div class="card border-0 shadow-sm mt-4"><div class="card-body p-4"><h2 class="h5 fw-bold">Informações</h2><p>Atendimento: segunda a sábado</p><p>Horário: 09h às 18h</p><p class="mb-0">E-mail: <?= e($loja["email"]) ?></p></div></div></div><div class="col-lg-7">
<?php if($enviado): ?><div class="alert alert-success"><h2 class="h5">Mensagem recebida!</h2><p>Obrigado, <?= e($dados["nome"]) ?>. Seus dados foram validados.</p><p><b>E-mail:</b> <?= e($dados["email"]) ?><br><b>Telefone:</b> <?= e($dados["telefone"]) ?><br><b>Assunto:</b> <?= e($dados["assunto"]) ?></p><b>Mensagem:</b> <?= nl2br(e($dados["mensagem"])) ?></div>
<?php else: ?><?php if($erros): ?><div class="alert alert-danger">Verifique os campos destacados.</div><?php endif; ?>
<form method="POST" action="contato.php" class="p-4 rounded-4 shadow-sm bg-white" novalidate>
<?php foreach(["nome"=>"Nome","email"=>"E-mail","telefone"=>"Telefone"] as $c=>$label): ?><div class="mb-3"><label class="form-label" for="<?= $c ?>"><?= $label ?></label><input class="form-control <?= isset($erros[$c])?"is-invalid":"" ?>" type="<?= $c==="email"?"email":($c==="telefone"?"tel":"text") ?>" id="<?= $c ?>" name="<?= $c ?>" value="<?= campo($dados,$c) ?>" required><?php if(isset($erros[$c])): ?><div class="invalid-feedback"><?= e($erros[$c]) ?></div><?php endif; ?></div><?php endforeach; ?>
<div class="mb-3"><label class="form-label" for="assunto">Assunto</label><select class="form-select <?= isset($erros["assunto"])?"is-invalid":"" ?>" id="assunto" name="assunto" required><option value="">Selecione</option><?php foreach(["produto"=>"Dúvida sobre produto","tamanho"=>"Dúvida sobre tamanho","pedido"=>"Informações sobre pedido","outro"=>"Outro"] as $v=>$l): ?><option value="<?= e($v) ?>" <?= $dados["assunto"]===$v?"selected":"" ?>><?= e($l) ?></option><?php endforeach; ?></select><?php if(isset($erros["assunto"])): ?><div class="invalid-feedback"><?= e($erros["assunto"]) ?></div><?php endif; ?></div>
<div class="mb-3"><label class="form-label" for="mensagem">Mensagem</label><textarea class="form-control <?= isset($erros["mensagem"])?"is-invalid":"" ?>" id="mensagem" name="mensagem" rows="5" required><?= campo($dados,"mensagem") ?></textarea><?php if(isset($erros["mensagem"])): ?><div class="invalid-feedback"><?= e($erros["mensagem"]) ?></div><?php endif; ?></div>
<button class="btn btn-dark" type="submit">Enviar mensagem</button><a class="btn btn-outline-secondary ms-2" href="contato.php">Limpar</a></form><?php endif; ?>
</div></div></div></main><footer class="bg-dark text-white py-4"><div class="container text-center">Urbanize — Loja de Roupas</div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>