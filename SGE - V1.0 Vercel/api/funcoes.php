<?php 

function formatarNome($nome) {
            $nome_normalizado = trim($nome);
            return ucwords(strtolower($nome_normalizado));
    }

function calcularMedia($n1 = 0, $n2 = 0, $n3 = 0){
    return round(($n1 + $n2 + $n3) / 3);
}

function classificarAluno($media){
    if ($media >= 7){
        return "Aprovado";
    }

    elseif ($media >= 5 && $media < 7){
        return "Recuperação";
    }
    else{
        return "Reprovado";
        }
}

function corSituacao($situacao){
    if($situacao === "Aprovado") return '#27F52A';
    if($situacao === "Reprovado") return "red";
    return "gray";
}

function renderizaListaCompleta($alunos = []){
    foreach($alunos as $aluno){
        $nome = formatarNome($aluno['nome']);
        $media = calcularMedia($aluno['n1'], $aluno['n2'], $aluno['n3']);
        $situacao = classificarAluno($media);
        $cor = corSituacao($situacao);

        echo "
            <tr style= 'background:{$cor}'>
                <td class= 'tabela-td'>{$nome}</td>
                <td class= 'tabela-td'>{$aluno['n1']}</td>
                <td class= 'tabela-td'>{$aluno['n2']}</td>
                <td class= 'tabela-td'>{$aluno['n3']}</td>
                <td class= 'tabela-td'>{$media}</td>
                <td class= 'tabela-td'>{$situacao}</td>
            </tr>
        ";
    }
}
        
function renderizaListaEncontrados($encontrados = []){
    foreach($encontrados as $encontrado){
        $nome = formatarNome($encontrado['nome']);
        $media = calcularMedia($encontrado['n1'], $encontrado['n2'], $encontrado['n3']);
        $situacao = classificarAluno($media);
        $cor = corSituacao($situacao);

        echo "
            <tr style= 'background:{$cor}'>
                <td class= 'tabela-td'>{$nome}</td>
                <td class= 'tabela-td'>{$encontrado['n1']}</td>
                <td class= 'tabela-td'>{$encontrado['n2']}</td>
                <td class= 'tabela-td'>{$encontrado['n3']}</td>
                <td class= 'tabela-td'>{$media}</td>
                <td class= 'tabela-td'>{$situacao}</td>
            </tr>
        ";
    }
}

function filtarListaEncontrados($alunos, $tipo){
    $resultado = [];

    foreach($alunos as $aluno){
        $media = calcularMedia($aluno['n1'], $aluno['n2'], $aluno['n3']);
        $situacao = classificarAluno($media);

        if($situacao === $tipo){
            $resultado[] = $aluno;
        }
    }

    return $resultado;
}

?>