<?php
    class AlunoService{
        private $aluno;
        private $conexao;

        public function __construct(Aluno $aluno, Conexao $conexao){
            $this->conexao= $conexao->conectar();
            $this->aluno= $aluno;
        }

        public function inserir(){
            $query = 'insert into aluno (nome, idade, serie, foto)
                      values(?,?,?,?)';

            $stmt = $this->conexao->prepare($query);
            $stmt->bindValue(1,$this->aluno->__get('nome'));
            $stmt->bindValue(2,$this->aluno->__get('idade'));
            $stmt->bindValue(3,$this->aluno->__get('serie'));
            $stmt->bindValue(4,$this->aluno->__get('foto'));

            if($stmt->execute()){
                $diretorio = 'fotoAluno/';
                move_uploaded_file($_FILES['foto']['tmp_name'],
                $diretorio.$this->aluno->__get('foto'));
            }
        }

            public function recuperar(){
            $query = 'select id, nome, idade, serie, foto
                      from aluno';
            $stmt=$this->conexao->prepare($query);
            $stmt->execute();  
            return $stmt->fetchALL(PDO::FETCH_OBJ);       
        }
        public function recuperarAluno($id){
            $query = 'select id, nome, idade, serie, foto
                      from aluno
                      where id = ?';
            $stmt=$this->conexao->prepare($query);
            $stmt->bindValue(1,$id);
            $stmt->execute();  
            return $stmt->fetchALL(PDO::FETCH_OBJ);          
        }
        public function alterar(){
            $query = 'update aluno
                      set nome = ?, idade= ?, serie=?, foto=?
                      where id = ?';
            $stmt = $this->conexao->prepare($query);  
            $stmt->bindValue(1,$this->aluno->__get('nome'));
            $stmt->bindValue(2,$this->aluno->__get('idade'));
            $stmt->bindValue(3,$this->aluno->__get('serie'));
            $stmt->bindValue(4,$this->aluno->__get('foto')); 
            $stmt->bindValue(5,$this->aluno->__get('id'));  
            if($stmt->execute()){
                if($_SESSION['foto']!=$this->aluno->__get('foto')){
                    unlink('fotoAluno\\'.$_SESSION['foto']);
                    $diretorio = 'fotoAluno/';
                    move_uploaded_file($_FILES['foto']['tmp_name'],
                    $diretorio.$this->aluno->__get('foto'));
                }
            }  
        }
        public function excluir(){
            $query = 'delete from aluno where id = ?';
            $stmt=$this->conexao->prepare($query); 
            $stmt->bindValue(1,$this->aluno->__get('id'));      
            if($stmt->execute()){
                unlink('fotoAluno\\'.$_SESSION['foto']);
            }
         }
         public function pesquisar(){
            $query = 'select id, nome, idade, serie, foto
                      from aluno limit 5';
            $stmt=$this->conexao->prepare($query);
            $stmt->execute();
            return $stmt->fetchALL(PDO::FETCH_OBJ);
    }
}
