<!doctype html>
<html lang="pt-BR">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <?php require_once 'config.php'; ?><title><?= e($loja['nome']) ?> | Início</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">

    <div class="container">

      <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">

        <img
          src="imagens/logo.png.webp"
          alt="Logo Urbanize"
          class="logo-boneco"
        >

        <span style="font-size: 3.5rem;">URBANIZE</span>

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

      <div class="collapse navbar-collapse" id="menu">

        <ul class="navbar-nav ms-auto">

          <li class="nav-item">
            <a class="nav-link active" href="index.php">
              Início
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="produtos.php">
              Produtos
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="contato.php">
              Contato
            </a>
          </li>

        </ul>

      </div>

    </div>

  </nav>

  <header class="hero py-5">

    <div class="container py-4">

      <div class="row align-items-center">

        <div class="col-12">

          <h1 class="display-4 fw-bold">
            <?= e($loja['slogan']) ?>
          </h1>

          <p class="lead">
            Roupas casuais e urbanas para quem quer conforto sem abrir mão da personalidade.
          </p>

          <a href="produtos.php" class="btn btn-dark btn-lg">
            Ver produtos
          </a>

          <a href="contato.php" class="btn btn-outline-dark btn-lg ms-2">
            Fale conosco
          </a>

        </div>

      </div>

    </div>

  </header>

  <main>

    <section class="vitrine py-4">

      <div class="container">

        <div class="row g-4">

          <div class="col-12 col-sm-6 col-lg">

            <div class="product-card card h-100">

              <div class="product-image">

                <img
                  src="imagens/camiseta.png"
                  alt="Camiseta Urbanize Basic"
                >

              </div>

              <div class="card-body text-center">

                <h3 class="product-name">
                  Camiseta Urbanize Basic
                </h3>

                <p class="product-price">
                  R$ 79,90
                </p>

                <a href="produtos.php" class="btn btn-outline-dark">
                  Ver detalhes
                </a>

              </div>

            </div>

          </div>

          <div class="col-12 col-sm-6 col-lg">

            <div class="product-card card h-100">

              <div class="product-image">

                <img
                  src="imagens/moleton.png"
                  alt="Moletom Urbanize Classic"
                >

              </div>

              <div class="card-body text-center">

                <h3 class="product-name">
                  Moletom Urbanize Classic
                </h3>

                <p class="product-price">
                  R$ 159,90
                </p>

                <a href="produtos.php" class="btn btn-outline-dark">
                  Ver detalhes
                </a>

              </div>

            </div>

          </div>

          <div class="col-12 col-sm-6 col-lg">

            <div class="product-card card h-100">

              <div class="product-image">

                <img
                  src="imagens/bone2.png"
                  alt="Boné Urbanize Strapback"
                >

              </div>

              <div class="card-body text-center">

                <h3 class="product-name">
                  Boné Urbanize Strapback
                </h3>

                <p class="product-price">
                  R$ 69,90
                </p>

                <a href="produtos.php" class="btn btn-outline-dark">
                  Ver detalhes
                </a>

              </div>

            </div>

          </div>

          <div class="col-12 col-sm-6 col-lg">

            <div class="product-card card h-100">

              <div class="product-image">

                <img
                  src="imagens/calçacargo.png"
                  alt="Calça Cargo Urbanize"
                >

              </div>

              <div class="card-body text-center">

                <h3 class="product-name">
                  Calça Cargo Urbanize
                </h3>

                <p class="product-price">
                  R$ 179,90
                </p>

                <a href="produtos.php" class="btn btn-outline-dark">
                  Ver detalhes
                </a>

              </div>

            </div>

          </div>

          <div class="col-12 col-sm-6 col-lg">

            <div class="product-card card h-100">

              <div class="product-image">

                <img
                  src="imagens/mochila.png"
                  alt="Mochila Urbanize Street"
                >

              </div>

              <div class="card-body text-center">

                <h3 class="product-name">
                  Mochila Urbanize Street
                </h3>

                <p class="product-price">
                  R$ 129,90
                </p>

                <a href="produtos.php" class="btn btn-outline-dark">
                  Ver detalhes
                </a>

              </div>

            </div>

          </div>

        </div>

        <div class="text-center mt-4">

          <a href="produtos.php" class="btn btn-dark btn-lg">
            Ver todos os produtos
          </a>

        </div>

      </div>

    </section>

  </main>

  <footer class="bg-dark text-white py-4">

    <div class="container text-center">

      <p class="mb-1 fw-semibold">
        Urbanize — Loja de Roupas
      </p>

      <small>
        Projeto acadêmico — Robério e Isaac
      </small>

    </div>

  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>