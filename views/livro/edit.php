
<?php
  require "../../autoload.php";

  $dao = new LivroDAO();
  $livro = $dao->find($_GET['id']);

  $daoEditora = new EditoraDAO();
  $daoCategoria = new CategoriaDAO();
  $daoAutor = new AutorDAO();
?>

<!doctype html>
<html lang="pt-BR" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Dashboard Template · Bootstrap v5.3</title>

    <script src="../../js/color-modes.js"></script>
    <link href="../../css/bootstrap.min.css" rel="stylesheet" />
    <link href="../../css/dashboard.css" rel="stylesheet" />

  </head>

  <body>

    <header
      class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow"
      data-bs-theme="dark"
    >
      <a
        class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white"
        href="#"
      >
        Biblioteca
      </a>
    </header>

    <div class="container-fluid">
      <div class="row">

        <div
          class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary"
        >
          <div
            class="offcanvas-md offcanvas-end bg-body-tertiary"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel"
          >

            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">
                Biblioteca
              </h5>

              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu"
                aria-label="Close"
              ></button>
            </div>

            <?php include "../menu/navbar.php" ?>

          </div>
        </div>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

          <div
            class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"
          >
            <h1 class="h2">Atualizar Livro</h1>
          </div>

          <div class="table-responsive small">

            <form action="update.php" method="post">

              <div class="form-group">
                <label for="titulo">Título</label>
                <input
                  type="text"
                  name="titulo"
                  value="<?= $livro->getTitulo() ?>"
                  class="form-control"
                >
              </div>

              <div class="form-group">
                <label for="isbn">ISBN</label>
                <input
                  type="text"
                  name="isbn"
                  value="<?= $livro->getIsbn() ?>"
                  class="form-control"
                >
              </div>

              <div class="form-group">
                <label for="id_editora">Editora</label>

                <select name="id_editora" class="form-control">

                  <?php foreach($daoEditora->read() as $editora) : ?>

                    <?php if($editora->getId() == $livro->getEditora()->getId()) : ?>

                      <option selected value="<?= $editora->getId() ?>">
                        <?= $editora->getNome() ?>
                      </option>

                    <?php else : ?>

                      <option value="<?= $editora->getId() ?>">
                        <?= $editora->getNome() ?>
                      </option>

                    <?php endif ?>

                  <?php endforeach ?>

                </select>
              </div>

              <div class="form-group">
                <label for="id_categoria">Categoria</label>

                <select name="id_categoria" class="form-control">

                  <?php foreach($daoCategoria->read() as $categoria) : ?>

                    <?php if($categoria->getId() == $livro->getCategoria()->getId()) : ?>

                      <option selected value="<?= $categoria->getId() ?>">
                        <?= $categoria->getDescricao() ?>
                      </option>

                    <?php else : ?>

                      <option value="<?= $categoria->getId() ?>">
                        <?= $categoria->getDescricao() ?>
                      </option>

                    <?php endif ?>

                  <?php endforeach ?>

                </select>
              </div>

              <div class="form-group">
                <label for="id_autor">Autor</label>

                <select name="id_autor" class="form-control">

                  <?php foreach($daoAutor->read() as $autor) : ?>

                    <?php if($autor->getId() == $livro->getAutor()->getId()) : ?>

                      <option selected value="<?= $autor->getId() ?>">
                        <?= $autor->getNome() ?>
                      </option>

                    <?php else : ?>

                      <option value="<?= $autor->getId() ?>">
                        <?= $autor->getNome() ?>
                      </option>

                    <?php endif ?>

                  <?php endforeach ?>

                </select>
              </div>

              <div>
                <input type="hidden" name="id" value="<?= $livro->getId() ?>">
              </div>

              <div class="form-group">
                <input type="reset" value="Limpar" class="btn">

                <input type="submit" value="Salvar" class="btn btn-success">
              </div>

            </form>

          </div>

        </main>
      </div>
    </div>

    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>

  </body>
</html>
