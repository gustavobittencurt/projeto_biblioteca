
<?php
    // Incluir o arquivo de autoload
    require "../../autoload.php";

    // Instanciar um objeto da classe Livro (bean)
    $livro = new Livro();

    // Definir os valores dos atributos a partir do form
    $livro->setTitulo($_POST['titulo']);
    $livro->setIsbn($_POST['isbn']);
    $livro->setId($_POST['id']);

    // Instanciar um objeto da Editora
    $editora = new Editora();
    $editora->setId($_POST['id_editora']);

    // Definir a editora no livro
    $livro->setEditora($editora);

    // Instanciar um objeto do Autor
    $autor = new Autor();
    $autor->setId($_POST['id_autor']);

    // Definir o autor no livro
    $livro->setAutor($autor);

    // Instanciar um objeto da Categoria
    $categoria = new Categoria();
    $categoria->setId($_POST['id_categoria']);

    // Definir a categoria no livro
    $livro->setCategoria($categoria);

    // Instanciar um objeto da classe LivroDAO
    $dao = new LivroDAO();

    // Invocar o método update
    $dao->update($livro);

    // Redirecionar para o index
    header('Location: index.php');
