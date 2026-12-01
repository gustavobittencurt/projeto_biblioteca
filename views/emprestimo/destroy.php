
<?php
    require "../../autoload.php";

    // Coletar o valor do id pela U
    $id = $_GET['id'];

    // Instanciar um objeto da classe emprestimoDAO
    $dao = new EmprestimoDAO();

    // Invocar o método para excluir
    $dao->destroy($id);

    // Redirecionar para o index
    header('Location: index.php');
?>
