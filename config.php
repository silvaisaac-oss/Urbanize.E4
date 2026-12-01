<?php
$loja = ["nome"=>"Urbanize", "slogan"=>"Seu estilo começa aqui.", "email"=>"contato@urbanize.com"];
$produtos = [
 ["id"=>"camiseta","nome"=>"Camiseta Urbanize Basic","descricao"=>"Camiseta casual para o dia a dia.","preco"=>79.90,"estoque"=>12,"imagem"=>"camiseta.png"],
 ["id"=>"moletom","nome"=>"Moletom Urbanize Classic","descricao"=>"Moletom confortável de estilo urbano.","preco"=>159.90,"estoque"=>5,"imagem"=>"moleton.png"],
 ["id"=>"calca","nome"=>"Calça Cargo Urbanize","descricao"=>"Calça cargo com visual urbano.","preco"=>179.90,"estoque"=>0,"imagem"=>"calcacargo.png"],
 ["id"=>"tenis","nome"=>"Tênis Urbanize","descricao"=>"Tênis casual para completar o visual.","preco"=>199.90,"estoque"=>8,"imagem"=>"tenis.png"],
 ["id"=>"meias","nome"=>"Meias Urbanize","descricao"=>"Meias confortáveis para o cotidiano.","preco"=>29.90,"estoque"=>20,"imagem"=>"meia.png"],
 ["id"=>"shorts","nome"=>"Shorts Urbanize","descricao"=>"Shorts casual e versátil.","preco"=>89.90,"estoque"=>7,"imagem"=>"short.png"],
 ["id"=>"touca","nome"=>"Touca Urbanize","descricao"=>"Touca para dias frios.","preco"=>49.90,"estoque"=>0,"imagem"=>"touca.png"],
 ["id"=>"luva","nome"=>"Luva Urbanize","descricao"=>"Acessório para completar seu estilo.","preco"=>39.90,"estoque"=>4,"imagem"=>"luva.png"],
 ["id"=>"bone","nome"=>"Boné Urbanize","descricao"=>"Boné casual Urbanize.","preco"=>69.90,"estoque"=>10,"imagem"=>"bone.png"],
 ["id"=>"moletom2","nome"=>"Moletom Urbanize Premium","descricao"=>"Modelo premium da coleção Urbanize.","preco"=>179.90,"estoque"=>3,"imagem"=>"moleton2.png"],
 ["id"=>"bone2","nome"=>"Boné Urbanize Premium","descricao"=>"Modelo premium da coleção Urbanize.","preco"=>79.90,"estoque"=>6,"imagem"=>"bone2.png"],
 ["id"=>"mochila","nome"=>"Mochila Urbanize","descricao"=>"Mochila para acompanhar sua rotina.","preco"=>149.90,"estoque"=>2,"imagem"=>"mochila.png"]
];
function moeda($valor) { return "R$ " . number_format((float)$valor, 2, ",", "."); }
function e($valor) { return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8"); }
?>