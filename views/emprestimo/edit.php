
<?php
require "../../autoload.php";

// Validar ID recebido pela URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ID do empréstimo inválido.");
}

// Buscar empréstimo
$dao = new EmprestimoDAO();
$emprestimo = $dao->find($id);

if (!$emprestimo) {
    die("Empréstimo não encontrado.");
}

// Buscar aluno atual
$aluno = $emprestimo->getAluno();

// Buscar lista de alunos
$daoAluno = new AlunoDAO();
$listaAluno = $daoAluno->read();
?>

<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Editar Empréstimo</title>

    <script src="../../js/color-modes.js"></script>

    <link href="../../css/bootstrap.min.css" rel="stylesheet">
    <link href="../../css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body>

    <!-- Cabeçalho -->
    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow"
            data-bs-theme="dark">

        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white">
            Biblioteca
        </a>

    </header>

    <div class="container-fluid">

        <div class="row">

            <!-- Menu lateral -->
            <div class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary">

                <div class="offcanvas-md offcanvas-end bg-body-tertiary"
                     tabindex="-1"
                     id="sidebarMenu">

                    <?php include "../menu/navbar.php"; ?>

                </div>

            </div>

            <!-- Conteúdo principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">

                    <h1 class="h2">Editar Empréstimo</h1>

                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>

                </div>

                <p class="text-muted">
                    Atualize as informações do empréstimo.
                </p>

                <!-- Formulário -->
                <div class="card shadow-sm p-4 mt-4">

                    <form action="update.php" method="POST">

                        <!-- ID do empréstimo -->
                        <input type="hidden"
                               name="id_emprestimo"
                               value="<?= htmlspecialchars((string)$emprestimo->getId()) ?>">

                        <!-- Data do empréstimo -->
                        <div class="mb-3">

                            <label for="data_emprestimo" class="form-label">
                                Data do Empréstimo
                            </label>

                            <input type="date"
                                   class="form-control"
                                   id="data_emprestimo"
                                   name="data_emprestimo"
                                   value="<?= htmlspecialchars(substr((string)$emprestimo->getData_emprestimo(), 0, 10)) ?>"
                                   required>

                        </div>

                        <!-- Data da devolução -->
                        <div class="mb-3">

                            <label for="data_devolucao" class="form-label">
                                Data de Devolução
                            </label>

                            <input type="date"
                                   class="form-control"
                                   id="data_devolucao"
                                   name="data_devolucao"
                                   value="<?= htmlspecialchars(substr((string)$emprestimo->getData_devolucao(), 0, 10)) ?>"
                                   required>

                        </div>

                        <!-- Selecionar aluno -->
                        <div class="mb-3">

                            <label for="id_aluno" class="form-label">
                                Aluno
                            </label>

                            <select name="id_aluno"
                                    id="id_aluno"
                                    class="form-select"
                                    required>

                                <?php foreach ($listaAluno as $alunoItem): ?>

                                    <option value="<?= htmlspecialchars((string)$alunoItem->getId()) ?>"
                                        <?= ($aluno && $alunoItem->getId() == $aluno->getId()) ? 'selected' : '' ?>>

                                        <?= htmlspecialchars($alunoItem->getNome()) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- Botões -->
                        <div class="d-flex gap-2">

                            <a href="index.php" class="btn btn-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-circle"></i>
                                Salvar Alterações
                            </button>

                        </div>

                    </form>

                </div>

            </main>

        </div>

    </div>

    <!-- Scripts -->
    <script src="../../js/bootstrap.bundle.min.js"></script>
    <script src="../../js/dashboard.js"></script>

</body>
</html>
