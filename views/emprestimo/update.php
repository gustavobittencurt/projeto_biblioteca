
<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Emprestimo (bean)
    $emprestimo = new Emprestimo();

    // Definir os valores dos atributos a partir do form
    $emprestimo->setData_emprestimo($_POST['data_emprestimo']);
    $emprestimo->setData_devolucao($_POST['data_devolucao']);
    $emprestimo->setId($_POST['id_emprestimo']);

    // Instanciar um objeto do Aluno
    $aluno = new Aluno();
    $aluno->setId($_POST['id_aluno']);

    // Definir o aluno no empréstimo
    $emprestimo->setAluno($aluno);

    // Instanciar um objeto da classe EmprestimoDAO
    $dao = new EmprestimoDAO();

    // Invocar o método update
    $dao->update($emprestimo);

    // Redirecionar para o index
    header('Location: index.php');
