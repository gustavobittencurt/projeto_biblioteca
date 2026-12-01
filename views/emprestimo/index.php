
<?php
    // Incluir o arquivo para carregamento das classes
    require "../../autoload.php";

    // Instanciar o DAO
    $dao = new EmprestimoDAO();

    // Buscar lista de empréstimos
    $listaEmprestimo = $dao->read();
?>

<!doctype html>
<html lang="pt-br" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Gerenciamento de Emprestimo</title>

    <script src="../../js/color-modes.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/dashboard.css" rel="stylesheet">
</head>

<body>

    <!-- Cabeçalho -->
    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow"
        data-bs-theme="dark">

        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white" href="#">
            Biblioteca
        </a>

        <ul class="navbar-nav flex-row d-md-none">
            <li class="nav-item text-nowrap">
                <button
                    class="nav-link px-3 text-white"
                    type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu"
                    aria-controls="sidebarMenu"
                    aria-label="Abrir menu">

                    <i class="bi bi-list"></i>

                </button>
            </li>
        </ul>

    </header>

    <div class="container-fluid">

        <div class="row">

            <!-- Menu lateral -->
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">

                <div
                    class="offcanvas-md offcanvas-end bg-body-tertiary"
                    tabindex="-1"
                    id="sidebarMenu"
                    aria-labelledby="sidebarMenuLabel">

                    <div class="offcanvas-header">

                        <h5 class="offcanvas-title" id="sidebarMenuLabel">
                            Biblioteca
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="offcanvas"
                            data-bs-target="#sidebarMenu"
                            aria-label="Fechar">
                        </button>

                    </div>

                    <?php include "../menu/navbar.php"; ?>

                </div>

            </div>

            <!-- Conteúdo principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

                <!-- Título -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">

                    <h1 class="h2">Gerenciamento de Empréstimos</h1>

                </div>

                <!-- Botão cadastrar -->
                <p>
                    <a href="create.php">Novo Empréstimo</a>
                </p>

                <!-- Tabela -->
                <div class="table-responsive small">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Data Empréstimo</th>
                                <th>Data Devolução</th>
                                <th>Aluno</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($listaEmprestimo)): ?>

                                <?php foreach ($listaEmprestimo as $emprestimo): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars((string) $emprestimo->getId()) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars((string) $emprestimo->getData_emprestimo()) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars((string) $emprestimo->getData_devolucao()) ?>
                                        </td>

                                        <td>
                                            <?php
                                                $aluno = $emprestimo->getAluno();

                                                echo htmlspecialchars(
                                                    (string) ($aluno ? $aluno->getNome() : 'Não informada')
                                                );
                                            ?>
                                        </td>

                                        <td>

                                            <!-- Editar -->
                                            <a title="Editar"
                                                href="edit.php?id=<?= urlencode((string) $emprestimo->getId()) ?>">

                                                <i class="bi bi-pencil"></i>

                                            </a>

                                            <!-- Excluir -->
                                            <a class="link-danger"
                                                title="Excluir"
                                                href="destroy.php?id=<?= urlencode((string) $emprestimo->getId()) ?>"
                                                onclick="return confirm('Tem certeza que deseja excluir este empréstimo?');">

                                                <i class="bi bi-trash"></i>

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Nenhum empréstimo cadastrado.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </main>

        </div>

    </div>

    <!-- Scripts -->
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>

</body>
</html>
