<!doctype html>
<html lang="pt-BR">

<head>

  <meta charset="utf-8">

  <meta
    name="viewport"
    content="width=device-width, initial-scale=1"
  >

  <?php require_once 'config.php'; ?><title><?= e($loja['nome']) ?> | Carrinho</title>

  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  >

  <link
    rel="stylesheet"
    href="css/style.css"
  >

</head>


<body>


  <!-- MENU -->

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


          <li class="nav-item ms-lg-3">

            <a
              class="nav-link active"
              href="carrinho.php"
            >

              🛒 Carrinho

              <span
                id="contadorCarrinho"
                class="badge bg-light text-dark"
              >
                0
              </span>

            </a>

          </li>

        </ul>

      </div>

    </div>

  </nav>



  <!-- CARRINHO -->

  <main class="py-5">

    <div class="container">

      <h1 class="fw-bold mb-2">
        Meu Carrinho
      </h1>

      <p class="text-secondary mb-4">
        Confira os produtos que você adicionou.
      </p>


      <!-- PRODUTOS DO CARRINHO -->

      <div
        id="listaCarrinho"
      >
      </div>


      <!-- CARRINHO VAZIO -->

      <div
        id="carrinhoVazio"
        class="text-center py-5"
        style="display: none;"
      >

        <h2 class="fw-bold">
          Seu carrinho está vazio
        </h2>

        <p class="text-secondary">
          Adicione alguns produtos da Urbanize.
        </p>

        <a
          href="produtos.php"
          class="btn btn-dark"
        >
          Ver produtos
        </a>

      </div>


      <!-- TOTAL -->

      <div
        id="areaTotal"
        class="card shadow-sm mt-4"
      >

        <div class="card-body">

          <div class="d-flex justify-content-between align-items-center">

            <h4 class="fw-bold mb-0">
              Total:
            </h4>

            <h3
              id="totalCarrinho"
              class="fw-bold mb-0"
            >
              R$ 0,00
            </h3>

          </div>


          <div class="mt-4 text-end">

            <button
              class="btn btn-dark btn-lg"
              onclick="finalizarCompra()"
            >
              Finalizar compra
            </button>

          </div>

        </div>

      </div>

    </div>

  </main>



  <!-- RODAPÉ -->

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

    // PEGA O CARRINHO
    let carrinho =
      JSON.parse(localStorage.getItem("carrinho")) || [];


    // MOSTRA OS PRODUTOS
    function mostrarCarrinho() {

      const lista =
        document.getElementById("listaCarrinho");

      const vazio =
        document.getElementById("carrinhoVazio");

      const areaTotal =
        document.getElementById("areaTotal");


      lista.innerHTML = "";


      // SE NÃO TIVER PRODUTOS
      if (carrinho.length === 0) {

        vazio.style.display = "block";

        areaTotal.style.display = "none";

        atualizarContador();

        return;

      }


      vazio.style.display = "none";

      areaTotal.style.display = "block";


      // CRIA CADA PRODUTO
      carrinho.forEach(function(produto, index) {

        const subtotal =
          produto.preco * produto.quantidade;


        const item =
          document.createElement("div");


        item.className =
          "card shadow-sm mb-3";


        item.innerHTML = `

          <div class="card-body">

            <div class="row align-items-center">


              <div class="col-12 col-md-2 text-center">

                <img
                  src="${produto.imagem}"
                  alt="${produto.nome}"
                  style="
                    width: 100px;
                    height: 100px;
                    object-fit: contain;
                  "
                >

              </div>


              <div class="col-12 col-md-3">

                <h5 class="fw-bold">
                  ${produto.nome}
                </h5>

                <p class="text-secondary mb-0">
                  R$ ${produto.preco.toFixed(2).replace(".", ",")}
                </p>

              </div>


              <div class="col-12 col-md-3 mt-3 mt-md-0">

                <strong>
                  Quantidade
                </strong>

                <div class="d-flex align-items-center mt-2">

                  <button
                    class="btn btn-outline-dark"
                    onclick="diminuirQuantidade(${index})"
                  >
                    −
                  </button>

                  <span
                    class="mx-3 fw-bold"
                  >
                    ${produto.quantidade}
                  </span>

                  <button
                    class="btn btn-outline-dark"
                    onclick="aumentarQuantidade(${index})"
                  >
                    +
                  </button>

                </div>

              </div>


              <div class="col-12 col-md-2 mt-3 mt-md-0">

                <strong>
                  Subtotal
                </strong>

                <p class="fw-bold mt-2 mb-0">

                  R$
                  ${subtotal.toFixed(2).replace(".", ",")}

                </p>

              </div>


              <div class="col-12 col-md-2 text-md-end mt-3 mt-md-0">

                <button
                  class="btn btn-outline-danger"
                  onclick="removerProduto(${index})"
                >
                  Remover
                </button>

              </div>


            </div>

          </div>

        `;


        lista.appendChild(item);

      });


      atualizarTotal();

      atualizarContador();

    }



    

    function aumentarQuantidade(index) {

      carrinho[index].quantidade++;

      salvarCarrinho();

    }



 
    function diminuirQuantidade(index) {

      if (carrinho[index].quantidade > 1) {

        carrinho[index].quantidade--;

      } else {

        carrinho.splice(index, 1);

      }


      salvarCarrinho();

    }




    function removerProduto(index) {

      carrinho.splice(index, 1);

      salvarCarrinho();

    }



   

    function salvarCarrinho() {

      localStorage.setItem(
        "carrinho",
        JSON.stringify(carrinho)
      );

      mostrarCarrinho();

    }



   

    function atualizarTotal() {

      let total = 0;


      carrinho.forEach(function(produto) {

        total +=
          produto.preco * produto.quantidade;

      });


      document.getElementById("totalCarrinho")
        .textContent =
        "R$ " +
        total.toFixed(2).replace(".", ",");

    }



    

    function atualizarContador() {

      let quantidade = 0;


      carrinho.forEach(function(produto) {

        quantidade +=
          produto.quantidade;

      });


      document.getElementById("contadorCarrinho")
        .textContent = quantidade;

    }



    // FINALIZAR COMPRA

    function finalizarCompra() {

      if (carrinho.length === 0) {

        alert("Seu carrinho está vazio.");

        return;

      }


      alert(
        "Compra iniciada! O próximo passo será escolher a forma de pagamento."
      );

    }



    // INICIA A PÁGINA

    mostrarCarrinho();

  </script>


  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
  ></script>


</body>

</html>