
<?php
    require "../../autoload.php";

    $daoAluno = new AlunoDAO();
?>

<!doctype html>
<html lang="pt-BR" data-bs-theme="auto">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Cadastrar Empréstimo</title>

        <link href="../../css/bootstrap.min.css" rel="stylesheet" />
        <link href="../../css/dashboard.css" rel="stylesheet" />
    </head>

    <body>
        <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow"
                data-bs-theme="dark">
            <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white"
               href="#">
                Biblioteca
            </a>
        </header>

        <div class="container-fluid">
            <div class="row">
                <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">
                    <?php include "../menu/navbar.php" ?>
                </div>

                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">Cadastrar Empréstimo</h1>
                    </div>

                    <div class="table-responsive small">
                        <form action="insert.php" method="post">

                            <div class="form-group">
                                <label for="data_emprestimo">Data do Empréstimo</label>
                                <input type="date" name="data_emprestimo" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="data_devolucao">Data da Devolução</label>
                                <input type="date" name="data_devolucao" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label for="id_aluno">Aluno</label>
                                <select name="id_aluno" class="form-control" required>
                                    <option value="">Selecione um aluno</option>

                                    <?php foreach($daoAluno->read() as $aluno) : ?>
                                        <option value="<?= $aluno->getId() ?>">
                                            <?= htmlspecialchars($aluno->getNome()) ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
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
