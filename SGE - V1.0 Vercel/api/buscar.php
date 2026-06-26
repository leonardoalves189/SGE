<?php 

require_once "dados.php";

$busca = isset($_GET['nome']) ? htmlspecialchars(trim($_GET['nome'])) : '';

$encontrados = array_filter($alunos, function($aluno) use ($busca){
    if ($busca === "") return true;
    return stripos($aluno['nome'], $busca) !== false;
})

?>