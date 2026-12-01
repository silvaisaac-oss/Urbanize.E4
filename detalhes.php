<!doctype html>
<html lang="pt-BR">

<head>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  <?php require_once 'config.php'; ?><title><?= e($loja['nome']) ?> | Detalhes do Produto</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >

  <link rel="stylesheet" href="css/style.css">

  <style>

    .opcoes-produto {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 10px;
    }

    .opcao-btn {
      min-width: 55px;
      padding: 9px 16px;
      background-color: #ffffff;
      border: 1px solid #ced4da;
      border-radius: 4px;
      color: #212529;
      cursor: pointer;
      transition: 0.2s;
      font-size: 15px;
      position: relative;
    }

    .opcao-btn:hover {
      border-color: #212529;
    }

    .opcao-btn.selecionado {
      border: 1.5px solid #dc3545;
      background-color: #fff;
      color: #212529;
    }

    .opcao-btn.selecionado::after {
      content: "✓";
      position: absolute;
      right: 3px;
      bottom: 0;
      color: #dc3545;
      font-size: 13px;
      font-weight: bold;
    }

    .titulo-opcao {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .imagem-produto-area {
      min-height: 450px;
      background-color: #ffffff;
    }

    .imagem-produto-area img {
      width: 400px;
      height: 400px;
      object-fit: contain;
      display: block;
    }

    .area-compra {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 20px;
    }

    .btn-carrinho {
      border: 1px solid #212529;
      background-color: #ffffff;
      color: #212529;
      padding: 11px 18px;
      border-radius: 4px;
      transition: 0.2s;
    }

    .btn-carrinho:hover {
      background-color: #212529;
      color: #ffffff;
    }

    .btn-comprar {
      background-color: #212529;
      border: 1px solid #212529;
      color: #ffffff;
      padding: 11px 22px;
      border-radius: 4px;
      transition: 0.2s;
    }

    .btn-comprar:hover {
      background-color: #000000;
    }

    .carrinho-topo {
      position: relative;
      margin-left: 20px;
    }

    .contador-carrinho {
      position: absolute;
      top: -8px;
      right: -10px;
      background-color: #dc3545;
      color: white;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      font-size: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
    }

    .item-carrinho {
      border-bottom: 1px solid #dee2e6;
      padding: 12px 0;
    }

    .item-carrinho:last-child {
      border-bottom: none;
    }

    .item-carrinho img {
      width: 70px;
      height: 70px;
      object-fit: contain;
      background-color: #ffffff;
      border: 1px solid #eeeeee;
      border-radius: 5px;
    }

    .quantidade-carrinho {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 5px;
    }

    .btn-quantidade {
      width: 28px;
      height: 28px;
      border: 1px solid #ced4da;
      background: #ffffff;
      border-radius: 4px;
    }

    .btn-quantidade:hover {
      background: #eeeeee;
    }

    .btn-remover {
      border: none;
      background: transparent;
      color: #dc3545;
      font-size: 13px;
      padding: 0;
      margin-top: 5px;
    }

    .btn-remover:hover {
      text-decoration: underline;
    }

    .carrinho-vazio {
      text-align: center;
      padding: 30px 10px;
      color: #6c757d;
    }

    .total-carrinho {
      border-top: 1px solid #dee2e6;
      padding-top: 15px;
      margin-top: 10px;
      font-size: 20px;
      font-weight: bold;
    }

  </style>

</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

      <a
        class="navbar-brand fw-bold"
        href="index.php"
      >
        URBANIZE
      </a>

      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#menu"
        aria-controls="menu"
        aria-expanded="false"
        aria-label="Abrir navegação"
      >

        <span class="navbar-toggler-icon"></span>

      </button>

      <div
        class="collapse navbar-collapse"
        id="menu"
      >

        <ul class="navbar-nav ms-auto">

          <li class="nav-item">

            <a
              class="nav-link"
              href="index.php"
            >
              Início
            </a>

          </li>

          <li class="nav-item">

            <a
              class="nav-link"
              href="produtos.php"
            >
              Produtos
            </a>

          </li>

          <li class="nav-item">

            <a
              class="nav-link"
              href="contato.php"
            >
              Contato
            </a>

          </li>

          <li class="nav-item">

            <button
              type="button"
              class="btn btn-outline-light carrinho-topo"
              data-bs-toggle="offcanvas"
              data-bs-target="#carrinho"
            >

              🛒 Carrinho

              <span
                id="contadorCarrinho"
                class="contador-carrinho"
              >
                0
              </span>

            </button>

          </li>

        </ul>

      </div>

    </div>

  </nav>

  <main class="py-5">

    <div class="container">

      <div
        id="produtoEncontrado"
        class="row justify-content-center"
      >

        <div class="col-12 col-lg-10">

          <div class="card product-card shadow-sm">

            <div class="row g-0">

              <div class="col-md-6">

                <div
                  class="product-image imagem-produto-area h-100 d-flex align-items-center justify-content-center"
                >

                  <img
                    id="produtoImagem"
                    src=""
                    alt="Produto Urbanize"
                  >

                </div>

              </div>

              <div class="col-md-6">

                <div class="card-body p-4 p-md-5">

                  <p class="text-secondary mb-2">
                    Urbanize
                  </p>

                  <h1
                    id="produtoNome"
                    class="fw-bold mb-3"
                  >
                  </h1>

                  <h3
                    id="produtoPreco"
                    class="mb-4"
                  >
                  </h3>

                  <hr>

                  <div class="mb-4">

                    <div class="titulo-opcao">
                      Tamanho:
                    </div>

                    <div
                      id="opcoesTamanho"
                      class="opcoes-produto"
                    >
                    </div>

                  </div>

                  <div class="mb-4">

                    <div class="titulo-opcao">
                      Cor:
                    </div>

                    <div
                      id="opcoesCor"
                      class="opcoes-produto"
                    >
                    </div>

                  </div>

                  <div class="mb-4">

                    <strong>
                      Descrição:
                    </strong>

                    <p
                      id="produtoDescricao"
                      class="text-secondary mt-2"
                    >
                    </p>

                  </div>

                  <div class="area-compra">

                    <button
                      type="button"
                      class="btn-carrinho"
                      onclick="adicionarAoCarrinho()"
                    >
                      🛒 Adicionar ao carrinho
                    </button>

                    <button
                      type="button"
                      class="btn-comprar"
                      onclick="comprarAgora()"
                    >
                      Comprar agora
                    </button>

                  </div>

                  <br>

                  <a
                    href="produtos.php"
                    class="btn btn-dark"
                  >
                    Voltar para produtos
                  </a>

                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

      <div
        id="produtoNaoEncontrado"
        class="text-center"
        style="display: none;"
      >

        <h1 class="fw-bold">
          Produto não encontrado
        </h1>

        <p class="text-secondary">
          O produto que você tentou acessar não existe.
        </p>

        <a
          href="produtos.php"
          class="btn btn-dark"
        >
          Voltar para produtos
        </a>

      </div>

    </div>

  </main>

  <div
    class="offcanvas offcanvas-end"
    tabindex="-1"
    id="carrinho"
  >

    <div class="offcanvas-header">

      <h5 class="offcanvas-title fw-bold">
        🛒 Meu Carrinho
      </h5>

      <button
        type="button"
        class="btn-close"
        data-bs-dismiss="offcanvas"
      >
      </button>

    </div>

    <div class="offcanvas-body">

      <div id="listaCarrinho">
      </div>

      <div
        id="totalCarrinho"
        class="total-carrinho"
      >
        Total: R$ 0,00
      </div>

      <button
        type="button"
        class="btn btn-dark w-100 mt-3"
        onclick="finalizarCompra()"
      >
        Finalizar compra
      </button>

      <button
        type="button"
        class="btn btn-outline-danger w-100 mt-2"
        onclick="limparCarrinho()"
      >
        Limpar carrinho
      </button>

    </div>

  </div>

  <footer class="bg-dark text-white py-4 mt-4">

    <div class="container text-center">

      <p class="mb-1 fw-semibold">
        Urbanize — Loja de Roupas
      </p>

      <small>
        Projeto acadêmico — Robério e Isaac
      </small>

    </div>

  </footer>

  <script>

    const produtos = {

      camiseta: {
        nome: "Camiseta Urbanize",
        preco: 79.90,
        tamanhos: ["P", "M", "G", "GG"],
        cores: ["Branco", "Preto", "Cinza", "Azul"],
        imagem: "imagens/camiseta.png",
        descricao: "Produzida em tecido macio e confortável, ideal para o uso diário. Sua modelagem proporciona liberdade de movimento e conforto durante o dia."
      },

      moletom: {
        nome: "Moletom Urbanize",
        preco: 159.90,
        tamanhos: ["P", "M", "G", "GG"],
        cores: ["Preto", "Cinza", "Azul escuro"],
        imagem: "imagens/moleton.png",
        descricao: "Confeccionado em tecido confortável e aconchegante, ideal para dias frios. Possui toque macio e proporciona maior conforto durante o uso."
      },

      calca: {
        nome: "Calça Cargo Urbanize",
        preco: 179.90,
        tamanhos: ["38", "40", "42", "44"],
        cores: ["Preto", "Cinza", "Azul escuro"],
        imagem: "imagens/calcacargo.png",
        descricao: "Tecido resistente e confortável para o dia a dia. O modelo cargo oferece praticidade e liberdade de movimento."
      },

      tenis: {
        nome: "Tênis Urbanize",
        preco: 199.90,
        tamanhos: ["38", "39", "40", "41", "42", "43"],
        cores: ["Branco", "Preto", "Cinza", "Azul"],
        imagem: "imagens/tenis.png",
        descricao: "Tênis com acabamento confortável e estrutura leve. Ideal para uso cotidiano, proporcionando conforto durante caminhadas e atividades do dia a dia."
      },

      meias: {
        nome: "Meias Urbanize",
        preco: 29.90,
        tamanhos: ["Único"],
        cores: ["Branco", "Preto", "Cinza"],
        imagem: "imagens/meia.png",
        descricao: "Fabricadas em tecido macio e confortável, proporcionando ajuste agradável aos pés e conforto para o uso diário."
      },

      shorts: {
        nome: "Shorts Urbanize",
        preco: 89.90,
        tamanhos: ["P", "M", "G", "GG"],
        cores: ["Preto", "Cinza", "Azul"],
        imagem: "imagens/short.png",
        descricao: "Produzido em tecido leve e confortável. Seu modelo proporciona liberdade de movimento e é ideal para momentos casuais."
      },

      touca: {
        nome: "Touca Urbanize",
        preco: 49.90,
        tamanhos: ["Único"],
        cores: ["Preto", "Cinza", "Azul escuro"],
        imagem: "imagens/touca.png",
        descricao: "Confeccionada em tecido macio e confortável, ajudando a manter a cabeça aquecida nos dias mais frios."
      },

      luva: {
        nome: "Luva Urbanize",
        preco: 39.90,
        tamanhos: ["P", "M", "G"],
        cores: ["Preto", "Cinza", "Azul escuro"],
        imagem: "imagens/luva.png",
        descricao: "Tecido confortável e flexível, proporcionando proteção e liberdade de movimento para as mãos."
      },

      bone: {
        nome: "Boné Urbanize",
        preco: 69.90,
        tamanhos: ["Único"],
        cores: ["Preto", "Branco", "Cinza", "Azul"],
        imagem: "imagens/bone2.png",
        descricao: "Boné leve e confortável, produzido com tecido resistente para o uso cotidiano e com ajuste regulável."
      },

      moletom2: {
        nome: "Moletom Urbanize Premium",
        preco: 169.90,
        tamanhos: ["P", "M", "G", "GG"],
        cores: ["Preto", "Cinza", "Branco"],
        imagem: "imagens/moleton2.png",
        descricao: "Moletom confortável e resistente, desenvolvido para dias frios. Possui tecido macio e modelagem moderna para o uso casual."
      },

      bone2: {
        nome: "Boné Urbanize Premium",
        preco: 79.90,
        tamanhos: ["Único"],
        cores: ["Preto", "Branco", "Cinza"],
        imagem: "imagens/bone2.png",
        descricao: "Boné com design moderno, tecido resistente e ajuste regulável. Ideal para complementar diferentes estilos no dia a dia."
      },

      mochila: {
        nome: "Mochila Urbanize",
        preco: 129.90,
        tamanhos: ["Único"],
        cores: ["Preto", "Cinza", "Azul"],
        imagem: "imagens/mochila.png",
        descricao: "Mochila prática e resistente, com espaço para transportar objetos pessoais, materiais escolares e acessórios do dia a dia."
      }

    };

    const parametros =
      new URLSearchParams(window.location.search);

    const produtoSelecionado =
      parametros.get("produto");

    let produtoAtual = null;

    let carrinho =
      JSON.parse(
        localStorage.getItem("carrinhoUrbanize")
      ) || [];

    if (produtos[produtoSelecionado]) {

      produtoAtual =
        produtos[produtoSelecionado];

      document.getElementById("produtoNome").textContent =
        produtoAtual.nome;

      document.getElementById("produtoPreco").textContent =
        formatarPreco(produtoAtual.preco);

      document.getElementById("produtoDescricao").textContent =
        produtoAtual.descricao;

      document.getElementById("produtoImagem").src =
        produtoAtual.imagem;

      document.getElementById("produtoImagem").alt =
        produtoAtual.nome;

      const areaTamanho =
        document.getElementById("opcoesTamanho");

      produtoAtual.tamanhos.forEach(function(tamanho) {

        const botao =
          document.createElement("button");

        botao.type = "button";

        botao.className = "opcao-btn";

        botao.textContent = tamanho;

        botao.onclick = function() {

          document
            .querySelectorAll(
              "#opcoesTamanho .opcao-btn"
            )
            .forEach(function(btn) {

              btn.classList.remove(
                "selecionado"
              );

            });

          botao.classList.add(
            "selecionado"
          );

          localStorage.setItem(
            "tamanho_" + produtoSelecionado,
            tamanho
          );

        };

        areaTamanho.appendChild(botao);

      });

      const areaCor =
        document.getElementById("opcoesCor");

      produtoAtual.cores.forEach(function(cor) {

        const botao =
          document.createElement("button");

        botao.type = "button";

        botao.className = "opcao-btn";

        botao.textContent = cor;

        botao.onclick = function() {

          document
            .querySelectorAll(
              "#opcoesCor .opcao-btn"
            )
            .forEach(function(btn) {

              btn.classList.remove(
                "selecionado"
              );

            });

          botao.classList.add(
            "selecionado"
          );

          localStorage.setItem(
            "cor_" + produtoSelecionado,
            cor
          );

        };

        areaCor.appendChild(botao);

      });

    } else {

      document.getElementById(
        "produtoEncontrado"
      ).style.display = "none";

      document.getElementById(
        "produtoNaoEncontrado"
      ).style.display = "block";

    }

    function formatarPreco(valor) {

      return valor.toLocaleString(
        "pt-BR",
        {
          style: "currency",
          currency: "BRL"
        }
      );

    }

    function pegarTamanhoSelecionado() {

      const botao =
        document.querySelector(
          "#opcoesTamanho .selecionado"
        );

      return botao
        ? botao.textContent
        : null;

    }

    function pegarCorSelecionada() {

      const botao =
        document.querySelector(
          "#opcoesCor .selecionado"
        );

      return botao
        ? botao.textContent
        : null;

    }

    function adicionarAoCarrinho() {

      if (!produtoAtual) {
        return;
      }

      const tamanho =
        pegarTamanhoSelecionado();

      const cor =
        pegarCorSelecionada();

      if (
        produtoAtual.tamanhos.length > 1 &&
        !tamanho
      ) {

        alert(
          "Selecione um tamanho antes de adicionar ao carrinho."
        );

        return;

      }

      if (
        produtoAtual.cores.length > 1 &&
        !cor
      ) {

        alert(
          "Selecione uma cor antes de adicionar ao carrinho."
        );

        return;

      }

      const existente =
        carrinho.find(function(item) {

          return (
            item.id === produtoSelecionado &&
            item.tamanho === tamanho &&
            item.cor === cor
          );

        });

      if (existente) {

        existente.quantidade++;

      } else {

        carrinho.push({

          id: produtoSelecionado,

          nome: produtoAtual.nome,

          preco: produtoAtual.preco,

          imagem: produtoAtual.imagem,

          tamanho: tamanho,

          cor: cor,

          quantidade: 1

        });

      }

      salvarCarrinho();

      atualizarCarrinho();

      alert(
        "Produto adicionado ao carrinho!"
      );

    }

    function comprarAgora() {

      if (!produtoAtual) {
        return;
      }

      const tamanho =
        pegarTamanhoSelecionado();

      const cor =
        pegarCorSelecionada();

      if (
        produtoAtual.tamanhos.length > 1 &&
        !tamanho
      ) {

        alert(
          "Selecione um tamanho antes de comprar."
        );

        return;

      }

      if (
        produtoAtual.cores.length > 1 &&
        !cor
      ) {

        alert(
          "Selecione uma cor antes de comprar."
        );

        return;

      }

      adicionarAoCarrinho();

      const carrinhoElemento =
        document.getElementById("carrinho");

      const offcanvas =
        bootstrap.Offcanvas.getOrCreateInstance(
          carrinhoElemento
        );

      offcanvas.show();

    }

    function salvarCarrinho() {

      localStorage.setItem(
        "carrinhoUrbanize",
        JSON.stringify(carrinho)
      );

    }

    function atualizarCarrinho() {

      const lista =
        document.getElementById(
          "listaCarrinho"
        );

      const contador =
        document.getElementById(
          "contadorCarrinho"
        );

      const totalElemento =
        document.getElementById(
          "totalCarrinho"
        );

      lista.innerHTML = "";

      let quantidadeTotal = 0;

      let total = 0;

      if (carrinho.length === 0) {

        lista.innerHTML = `

          <div class="carrinho-vazio">

            <p>
              Seu carrinho está vazio.
            </p>

            <span>
              Adicione produtos para começar.
            </span>

          </div>

        `;

        contador.textContent = "0";

        totalElemento.textContent =
          "Total: R$ 0,00";

        return;

      }

      carrinho.forEach(function(item, index) {

        quantidadeTotal +=
          item.quantidade;

        total +=
          item.preco *
          item.quantidade;

        const div =
          document.createElement("div");

        div.className =
          "item-carrinho";

        div.innerHTML = `

          <div class="d-flex gap-3">

            <img
              src="${item.imagem}"
              alt="${item.nome}"
            >

            <div class="flex-grow-1">

              <strong>
                ${item.nome}
              </strong>

              <div class="text-secondary small">
                ${formatarPreco(item.preco)}
              </div>

              ${
                item.tamanho
                  ? `<div class="small">
                      Tamanho: ${item.tamanho}
                    </div>`
                  : ""
              }

              ${
                item.cor
                  ? `<div class="small">
                      Cor: ${item.cor}
                    </div>`
                  : ""
              }

              <div class="quantidade-carrinho">

                <button
                  class="btn-quantidade"
                  onclick="alterarQuantidade(${index}, -1)"
                >
                  −
                </button>

                <span>
                  ${item.quantidade}
                </span>

                <button
                  class="btn-quantidade"
                  onclick="alterarQuantidade(${index}, 1)"
                >
                  +
                </button>

              </div>

              <button
                class="btn-remover"
                onclick="removerDoCarrinho(${index})"
              >
                Remover
              </button>

            </div>

          </div>

        `;

        lista.appendChild(div);

      });

      contador.textContent =
        quantidadeTotal;

      totalElemento.textContent =
        "Total: " + formatarPreco(total);

    }

    function alterarQuantidade(index, valor) {

      carrinho[index].quantidade +=
        valor;

      if (
        carrinho[index].quantidade <= 0
      ) {

        carrinho.splice(index, 1);

      }

      salvarCarrinho();

      atualizarCarrinho();

    }

    function removerDoCarrinho(index) {

      carrinho.splice(index, 1);

      salvarCarrinho();

      atualizarCarrinho();

    }

    function limparCarrinho() {

      if (carrinho.length === 0) {
        return;
      }

      const confirmar =
        confirm(
          "Deseja realmente limpar o carrinho?"
        );

      if (confirmar) {

        carrinho = [];

        salvarCarrinho();

        atualizarCarrinho();

      }

    }

    function finalizarCompra() {

      if (carrinho.length === 0) {

        alert(
          "Seu carrinho está vazio."
        );

        return;

      }

      let mensagem =
        "Resumo do pedido:\n\n";

      let total = 0;

      carrinho.forEach(function(item) {

        mensagem +=
          item.nome +
          " x" +
          item.quantidade;

        if (item.tamanho) {

          mensagem +=
            " | Tamanho: " +
            item.tamanho;

        }

        if (item.cor) {

          mensagem +=
            " | Cor: " +
            item.cor;

        }

        mensagem +=
          "\n";

        total +=
          item.preco *
          item.quantidade;

      });

      mensagem +=
        "\nTotal: " +
        formatarPreco(total);

      alert(mensagem);

    }

    atualizarCarrinho();

  </script>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>

</body>

</html>