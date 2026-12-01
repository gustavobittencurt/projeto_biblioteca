
<?php
    class EmprestimoDAO {
        public function create($emprestimo) {
            try {
                $query = BD::getConexao()->prepare(
                    "INSERT INTO emprestimo(data_emprestimo, data_devolucao, id_aluno)
                    VALUES (:de, :dd, :a)"
                );

                $query->bindValue(':de', $emprestimo->getData_emprestimo(), PDO::PARAM_STR);
                $query->bindValue(':dd', $emprestimo->getData_devolucao(), PDO::PARAM_STR);

                // Bind para a chave estrangeira
                $query->bindValue(':a', $emprestimo->getAluno()->getId(), PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #1: " . $e->getMessage();
            }
        }

        public function read() {
            try {
                $query = BD::getConexao()->prepare("SELECT * FROM emprestimo");

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $listaEmprestimo = array();

                foreach($query->fetchAll(PDO::FETCH_ASSOC) as $linha) {
                    $emprestimo = new Emprestimo(); // Classe bean
                    $emprestimo->setId($linha['id_emprestimo']);
                    $emprestimo->setData_emprestimo($linha['data_emprestimo']);
                    $emprestimo->setData_devolucao($linha['data_devolucao']);

                    // Atributo da associação (com Aluno)
                    $daoAluno = new AlunoDAO();
                    $aluno = $daoAluno->find($linha['id_aluno']);
                    $emprestimo->setAluno($aluno);

                    array_push($listaEmprestimo, $emprestimo);
                }

                return $listaEmprestimo;
            }
            catch(PDOException $e) {
                echo "Erro #2: " . $e->getMessage();
            }
        }

        public function find($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "SELECT * FROM emprestimo WHERE id_emprestimo = :i"
                );
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }

                $emprestimo = null;

                if($linha = $query->fetch(PDO::FETCH_ASSOC)) {
                    $emprestimo = new Emprestimo(); // Classe bean
                    $emprestimo->setId($linha['id_emprestimo']);
                    $emprestimo->setData_emprestimo($linha['data_emprestimo']);
                    $emprestimo->setData_devolucao($linha['data_devolucao']);

                    // Atributo da associação (com Aluno)
                    $daoAluno = new AlunoDAO();
                    $aluno = $daoAluno->find($linha['id_aluno']);
                    $emprestimo->setAluno($aluno);
                }

                return $emprestimo;
            }
            catch(PDOException $e) {
                echo "Erro #3: " . $e->getMessage();
            }
        }

        public function update($emprestimo) {
            try {
                $query = BD::getConexao()->prepare(
                    "UPDATE emprestimo
                    SET data_emprestimo = :de, data_devolucao = :dd, id_aluno = :a
                    WHERE id_emprestimo = :i"
                );

                $query->bindValue(':de', $emprestimo->getData_emprestimo(), PDO::PARAM_STR);
                $query->bindValue(':dd', $emprestimo->getData_devolucao(), PDO::PARAM_STR);
                $query->bindValue(':a', $emprestimo->getAluno()->getId(), PDO::PARAM_INT);
                $query->bindValue(':i', $emprestimo->getId(), PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #4: " . $e->getMessage();
            }
        }

        public function destroy($id) {
            try {
                $query = BD::getConexao()->prepare(
                    "DELETE FROM emprestimo
                    WHERE id_emprestimo = :i"
                );
                $query->bindValue(':i', $id, PDO::PARAM_INT);

                if(!$query->execute()) {
                    print_r($query->errorInfo());
                }
            }
            catch(PDOException $e) {
                echo "Erro #5: " . $e->getMessage();
            }
        }
    }
