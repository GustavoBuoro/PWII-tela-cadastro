
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require "../classe/Aluno.class.php";
$aluno = new Aluno();
$con = $aluno ->conectar();
if($con){
    if (isset($_POST['cadastrar'])){
        $nome=$_POST['nome'];
        $email=$_POST['email'];
        $senha=$_POST['senha'];
        $rm=$_POST['rm'];
        $cpf=$_POST['cpf'];

        $aluno = new Aluno();
        $aluno->cadastrar($rm, $nome, $email, $cpf,$senha);
    }
}else{
    echo "<script>confirm('Você não está conectado.Tente mais tarde')";
}

