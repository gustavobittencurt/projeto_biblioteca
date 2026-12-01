
<?php
    require "../../autoload.php";

    $daoCategoria = new CategoriaDAO();
?>

<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cadastrar Livro</title>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/dashboard.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .formulario {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-top: 20px;
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <header class="navbar sticky-top bg-dark p-0 shadow"
            data-bs-theme="dark">

        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white"
           href="#">
            Locadora em Classe
        </a>

    </header>

    <div class="container-fluid">
            <div class="row">
                <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                    <?php include "../menu/navbar.php" ?>
                </div>

                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Cadastrar Livros</h1>
                    </div>

                    <div class="table-responsive small">
                        <form action="insert.php" method="post">

                            <div class="form-group">
                                <label for="titulo">Título do Livro</label>
                                <input type="name" name="titulo" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="isbn">ISBN</label>
                                <input type="text" name="isbn" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="editora">Editora</label>
                                <input type="number" name="editora" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="id_categoria">Categoria</label>
                                <select name="id_categoria" class="form-control" required>
                                    <option value="">Selecione uma Categoria</option>
                                    <?php foreach($daoCategoria->read() as $categoria) : ?>
                                        <option value="<?= $categoria->getId() ?>">
                                          <?= htmlspecialchars($categoria->getNome()) ?>
                                        </option>
                                    <?php endforeach ?>>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="id_autor">ID do Autor</label>
                                <input type="number" name="id_autor" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <input type="reset" value="Limpar" class="btn btn-success">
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
