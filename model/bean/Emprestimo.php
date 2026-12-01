
<?php

class Emprestimo {

    private $id;
    private $data_emprestimo;
    private $data_devolucao;
    private $aluno;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getData_emprestimo() {
        return $this->data_emprestimo;
    }

    public function setData_emprestimo($data_emprestimo) {
        $this->data_emprestimo = $data_emprestimo;
            }
        public function getData_devolucao() {
            return $this->data_devolucao;
        }

        public function setData_devolucao($data_devolucao) {
            $this->data_devolucao = $data_devolucao;
        }

    public function getAluno() {
        return $this->aluno;
    }

    public function setAluno($aluno) {
        $this->aluno = $aluno;
    }

}
