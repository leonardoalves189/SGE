<?php
session_start();

if (!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}

date_default_timezone_set('America/Sao_Paulo');
$data_atual = date('d/m/Y');

require_once 'dados.php';
require_once 'funcoes.php';
require_once 'cadastrar.php';

$jsonAlunos = [];

if (file_exists('alunos.json')) {
    $jsonAlunos = json_decode(
        file_get_contents('alunos.json'),
        true
    ) ?? [];
}

$alunos = array_merge($alunos, $jsonAlunos);
$totalAlunos = isset($alunos) ? count($alunos) : 0;

$aprovados = 0;
$recuperacao = 0;
$reprovados = 0;

foreach ($alunos as $aluno) {
    $media = calcularMedia($aluno['n1'], $aluno['n2'], $aluno['n3']);
    $situacao = classificarAluno($media);

    if ($situacao === 'Aprovado') {
        $aprovados++;
    } elseif ($situacao === 'Recuperação') {
        $recuperacao++;
    } else {
        $reprovados++;
    }
}

$aprovadosList = filtarListaEncontrados($alunos, "Aprovado");
$recuperacaoList = filtarListaEncontrados($alunos, "Recuperação");
$reprovadosList = filtarListaEncontrados($alunos, "Reprovado");

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/icon.ico">
    <link rel="stylesheet" href="css.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Sistema de Gestão Escolar | SGE</title>
</head>
<body>
    <div class="sge-page">
        <header class="sge-header">
            <h1>Sistema de Gestão Escolar | SGE</h1>
            <p class="sge-header-info">
                Usuário logado:
                <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong>
                |
                Data atual:
                <strong><?= $data_atual ?></strong>
                |
                <a href="logout.php">Sair</a>
            </p>
        </header>
    </div>
    <main class="sge-page">

        <section>

            <h2 class="sge-texto-esquerda">Cadastrar Alunos</h2><br>

            <form action="." method="post">

                <label>Nome</label>
                <input
                    type="text"
                    placeholder="Digite o nome"
                    name="nome"
                    required 
                    id="cadastrar"
                >

                <label>Nota 1</label>
                <input
                    type="number"
                    name="n1"
                    min="0"
                    max="10"
                    step="0.5"
                    required
                >

                <label>Nota 2</label>
                <input
                    type="number"
                    name="n2"
                    min="0"
                    max="10"
                    step="0.5"
                    required
                >

                <label>Nota 3</label>
                <input
                    type="number"
                    name="n3"
                    min="0"
                    max="10"
                    step="0.5"
                    required
                >

                <button type="submit">Cadastrar</button>

            </form>

            <?php
            require_once 'funcoes.php';

            if (isset($_GET['sucesso']) && isset($_GET['aluno'])) {

                $nomeAluno = htmlspecialchars(formatarNome($_GET['aluno']));
            
                echo "<br><p style='color:green;'>
                        Aluno(a) <strong>{$nomeAluno}</strong> cadastrado(a) com sucesso!
                    </p>";
            }

            if (!empty($erros)) {

                echo "<ul>";

                foreach ($erros as $erro) {
                    echo "<li style='color:red;'>$erro</li>";
                }

                echo "</ul>";
            }

            ?>

        </section>

        <section>

            <h2 class="sge-texto-esquerda">Buscar aluno</h2><br>

            <form action="." method="GET">

                <input type="text" name="nome" placeholder="Digite o nome"id="buscar">

                <button type="submit">Buscar Aluno(s)</button>

                <button type="button" onclick="window.location.href='.'">Limpar Busca</button>

                <button type="button" onclick="window.location.href='?filtro=aprovados'">Aprovados</button>

                <button type="button" onclick="window.location.href='?filtro=recuperacao'">Recuperação</button>
                
                <button type="button" onclick="window.location.href='?filtro=reprovados'">Reprovados</button>

            </form>
            <br>
            <p class="cor-azul">
                <b>Total de alunos cadastrados:</b> <?= $totalAlunos ?> |
                <b>Aprovados:</b> <?= $aprovados ?> |
                <b>Recuperação:</b> <?= $recuperacao ?> |
                <b>Reprovados:</b> <?= $reprovados ?>
            </p>
            <table class="tabela-situacao">

                <thead>

                    <tr>
                        <th class="tabela-th">Nome</th>
                        <th class="tabela-th">Nota 1</th>
                        <th class="tabela-th">Nota 2</th>
                        <th class="tabela-th">Nota 3</th>
                        <th class="tabela-th">Média</th>
                        <th class="tabela-th">Situação</th>
                    </tr>

                </thead>

                <tbody>
                <?php
                    require_once 'buscar.php';

                    $filtro = $_GET['filtro'] ?? '';

                    $total = count($encontrados);

                    if ($busca == '') {
                        switch ($filtro) {

                            case 'aprovados':
                                renderizaListaCompleta($aprovadosList);
                                break;

                            case 'recuperacao':
                                renderizaListaCompleta($recuperacaoList);
                                break;

                            case 'reprovados':
                                renderizaListaCompleta($reprovadosList);
                                break;

                            default:
                                renderizaListaCompleta($alunos);
                                break;
                        }

                    } else {

                        if ($total == 0) {

                            echo "
                            <tr class='linha-resultado'>
                                <td colspan='6'>
                                    Nenhum resultado para: {$busca}
                                </td>
                            </tr>";

                        } else {

                            $termo = ($total === 1)
                                ? 'Resultado encontrado'
                                : 'Resultados encontrados';

                            echo "
                            <tr class='linha-resultado'>
                                <td colspan='6'>
                                    {$total} {$termo} para: {$busca}
                                </td>
                            </tr>";

                            renderizaListaEncontrados($encontrados);
                        }
                    }
                ?>
                </tbody>
            </table>
        </section>
        <section>
            <h2 class="sge-texto-esquerda" id="sobre">Sobre o Sistema</h2><br>
            <p class="sge-texto">
            &nbsp;&nbsp;&nbsp;O <b>SGE (Sistema de Gestão Escolar)</b> é uma aplicação desenvolvida como projeto da disciplina de PWII, utilizando tecnologias como <b>PHP</b>, <b>JSON</b> e <b>HTML/CSS</b>.
            O sistema tem como objetivo facilitar a organização e o gerenciamento de informações 
            escolares, permitindo o <b>cadastro de alunos</b>, realizando o registro de suas <b>notas</b> e <b>desempenho acadêmico</b>.
            </p>
            <p class="sge-texto">
                &nbsp;&nbsp;&nbsp;Além disso, o SGE oferece funcionalidades de <b>pesquisa de alunos</b>, tornando mais rápido e prático localizar informações específicas dentro do sistema. Com uma interface simples e funcional, o projeto busca otimizar o controle escolar,
                 ajudando na administração de dados de forma eficiente e organizada.
            </p>
        </section>
        <section>
            <h2 class="sge-texto-esquerda" id="fundador">Fundador</h2><br>
            <p class="sge-texto">
                &nbsp;&nbsp;&nbsp;O fundador do SGE (Sistema de Gestão Escolar) é <b>Leonardo Nascimento Alves</b>, estudante de Desenvolvimento de Sistemas na Etec Mauá, atualmente no segundo ano do curso. Este projeto foi desenvolvido como parte de uma atividade da disciplina de PWII, com o objetivo de aplicar na prática os conhecimentos adquiridos em sala de aula, utilizando tecnologias como PHP, JSON e HTML/CSS.
            </p>
            <p class="sge-texto">
                &nbsp;&nbsp;&nbsp;O sistema foi criado como uma forma de demonstrar habilidades em programação web, lógica de sistemas e organização de dados. Além disso, o projeto reflete o processo de aprendizado contínuo do aluno, buscando simular um ambiente real de gestão escolar de maneira simples e funcional, servindo como base para futuras melhorias e evoluções no desenvolvimento de sistemas.
            </p>
            <figure class="img-center">
                    <img src="img/eu.png" class="foto-eu" alt="foto">
                    <figcaption class="cor-azul">Leonardo Nascimento Alves.<br>Estudante da Etec de Mauá.<br><br>Contato:
                        leonardo.alves9@aluno.cps.sp.gov.br<br>
                        <div class="instagramleo"><a
                                href="https://www.instagram.com/_.l.alves?igsh=MXV4dTd4ZGpmajBicw==" target="_blank"
                                rel="noopener noreferrer"><i class="fa-brands fa-instagram"></i></a>
                        </div>
                    </figcaption>
            </figure>
        </section>
        <section>
            <h2 class="sge-texto-esquerda" id="termos">Termos de Uso</h2><br>
            <p class="sge-texto">
            &nbsp;&nbsp;&nbsp;O SGE (Sistema de Gestão Escolar) é um projeto desenvolvido para fins acadêmicos na disciplina de PWII, utilizando PHP, JSON e HTML/CSS. Este sistema não possui caráter comercial e não apresenta burocracias complexas de utilização. <b>Qualquer usuário pode acessar e utilizar o sistema livremente</b>, tendo como principal objetivo a prática e demonstração de conhecimentos em desenvolvimento web.
            </p>
            <p class="sge-texto">
                &nbsp;&nbsp;&nbsp;O uso do sistema deve ser feito de forma responsável, respeitando sua finalidade educacional. Não é recomendado utilizá-lo para fins reais de gestão escolar em ambientes profissionais, já que se trata de um projeto de estudo. Além disso, eventuais alterações no código podem ser feitas para fins de aprendizado e melhoria pessoal.
            </p>
        </section>
        <section>
            <h2 class="sge-texto-esquerda" id="politica">Política de Privacidade</h2><br>
            <p class="sge-texto">
            &nbsp;&nbsp;&nbsp;O SGE não realiza coleta de dados sensíveis nem armazenamento externo de informações pessoais. Todos os dados cadastrados, como alunos e notas, são utilizados apenas dentro do próprio sistema para fins educacionais. <b>As informações não são compartilhadas com terceiros</b> e não há integração com bancos de dados externos ou serviços de terceiros, garantindo simplicidade e foco no aprendizado.
            </p>
            <p class="sge-texto">
                &nbsp;&nbsp;&nbsp;Os dados inseridos no sistema podem ser alterados ou removidos a qualquer momento pelo próprio usuário, já que o objetivo é apenas simular o funcionamento de um sistema real. Não há persistência de dados em servidores externos, reforçando o caráter educativo e seguro do projeto.
            </p>
        </section>
    </main>
    <footer class="footer">
        <div class="footer-conteudo">

            <div class="footer-section">
                <h3>Informações</h3>

                <a href="#sobre">Sobre o Sistema</a>
                <a href="#fundador">Fundador</a>
                <a href="#termos">Termos de Uso</a>
                <a href="#politica">Política de Privacidade</a>
            </div>

            <div class="footer-section">
                <h3>SGE</h3>

                <a href="#cadastrar">Cadastrar Alunos</a>
                <a href="#buscar">Buscar Alunos</a>
                <a href="logout.php">Sair</a>
            </div>

        </div>

        <div class="footer-direitos">

            <h3> © 2026 • Todos os direitos reservados à Leonardo Nascimento Alves </h3>

            <div class="footer-redes">

                <div class="h3linksfooter"><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></div>

                <div class="h3linksfooter"><a href="https://x.com/" target="_blank"><i class="fa-brands fa-square-x-twitter"></i></a></div>

                <div class="h3linksfooter"><a href="https://youtube.com/" target="_blank"><i class="fa-brands fa-youtube"></i></a></div>

                <div class="h3linksfooter"><a href="https://facebook.com/" target="_blank"><i class="fa-brands fa-facebook"></i></a></div>

            </div>

        </div>
    </footer>
</body>
</html>