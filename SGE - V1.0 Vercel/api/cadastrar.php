<?php

require_once 'funcoes.php';
require_once 'dados.php';

$erros = [];
$nome = $n1 = $n2 = $n3 = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = htmlspecialchars(trim($_POST['nome'] ?? ''));
    $n1 = $_POST['n1'] ?? '';
    $n2 = $_POST['n2'] ?? '';
    $n3 = $_POST['n3'] ?? '';

    if (empty($nome)){
        $erros[] = "O nome é obrigatório!";
    }

    foreach(['n1' => $n1, 'n2' => $n2, 'n3' => $n3] as $chave => $valor){
        if(!is_numeric($valor) || (float)$valor < 0 || (float)$valor > 10){
            $erros[] = $chave . ' deve ser um valor entre 0 e 10.';
        }
    }

    if(empty($erros)){

        $novoAluno = [
            'nome' => $nome,
            'n1' => $n1,
            'n2' => $n2,
            'n3' => $n3
        ];

        $arquivo = 'alunos.json';

        $alunosJson = [];

        if(file_exists($arquivo)){
            $alunosJson = json_decode(
                file_get_contents($arquivo),
                true
            ) ?? [];
        }

        $alunosJson[] = $novoAluno;

        file_put_contents(
            $arquivo,
            json_encode(
                $alunosJson,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            )
        );
        
        header('Location: index.php?sucesso=1&aluno=' . urlencode($nome));
        exit;
    }
}
?>