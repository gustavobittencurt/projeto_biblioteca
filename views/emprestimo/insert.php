
<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Emprestimo (bean)
    $emprestimo = new Emprestimo();

    // Definir os valores dos atributos a partir do form
    $emprestimo->setData_emprestimo($_POST['data_emprestimo']);
    $emprestimo->setData_devolucao($_POST['data_devolucao']);

    // Instanciar um objeto da classe Aluno
    $aluno = new Aluno();
    $aluno->setId($_POST['id_aluno']);

    // Definir o aluno no empréstimo
    $emprestimo->setAluno($aluno);

    // Instanciar um objeto da classe EmprestimoDAO
    $dao = new EmprestimoDAO();

    // Invocar o método create
    $dao->create($emprestimo);

    // Redirecionar para o index
    header('Location: index.php');
    exit;
