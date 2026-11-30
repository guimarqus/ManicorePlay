<?php
/**
 Classe: app.php
 Responsaveis:
 - Antonio Sidnei Flores Marques Neto Murcia (2026106090018)
 - Lademila Geovanna da Silva Abreu (2026106090005)
 - Guilherme Marques Guimaraes (2026106090041)
 - Maria Clara Freire DI Domenico (2026106090042)
 Descricao: Executa no terminal uma demonstracao de cadastro, catalogo e avaliacoes de midias.
 */
if (PHP_SAPI === 'cli') {
    system(PHP_OS_FAMILY === 'Windows' ? 'cls' : 'clear');
}

require_once __DIR__ . '/Models/Usuario.php';
require_once __DIR__ . '/Models/Avaliacao.php';
require_once __DIR__ . '/Models/Catalogo.php';
require_once __DIR__ . '/Factories/MidiaFactory.php';
require_once __DIR__ . '/Exceptions/AvaliacaoDuplicadaException.php';

function ler(string $mensagem): string
{
    echo $mensagem;
    return trim(fgets(STDIN) ?: '');
}

$catalogo = new Catalogo();
foreach ([
    ['tipo' => 'filme', 'id' => 1, 'titulo' => 'O Auto da Compadecida', 'genero' => 'Comedia', 'ano' => 2000, 'duracao' => 104],
    ['tipo' => 'filme', 'id' => 2, 'titulo' => 'Central do Brasil', 'genero' => 'Drama', 'ano' => 1998, 'duracao' => 113],
    ['tipo' => 'serie', 'id' => 3, 'titulo' => 'Cidade Invisivel', 'genero' => 'Fantasia', 'ano' => 2021, 'temporadas' => 2, 'episodios' => 12],
    ['tipo' => 'documentario', 'id' => 4, 'titulo' => 'Minecraft - O Filme', 'genero' => 'Aventura', 'ano' => 2023, 'tema' => 'Jogos', 'duracao' => 80],
] as $dados) {
    $catalogo->adicionarMidia(MidiaFactory::criar($dados['tipo'], $dados));
}

$usuarios = [];
$avaliacoes = [];
$usuarioAtual = null;
$proximoIdAvaliacao = 1;

echo "Equipe do projeto:\n";
echo "- Antônio Sidnei Flores Marques Neto Murcia — 2026106090018\n";
echo "- Lademila Geovanna da Silva Abreu — 2026106090005\n";
echo "- Guilherme Marques Guimarães — 2026106090041\n";
echo "- Maria Clara Freire DI Domenico — 2026106090042\n";

while (true) {
    if ($usuarioAtual === null) {
        echo "\nManicorePlay\n1. Criar conta\n2. Entrar\n0. Sair\n";
        $opcao = ler('Escolha: ');
        if ($opcao === '0') break;

        if ($opcao === '1') {
            $nome = ler('Nome: ');
            $email = ler('E-mail: ');
            $senha = ler('Senha (minimo 6 caracteres): ');
            $emailExiste = false;
            foreach ($usuarios as $usuario) {
                if (strtolower($usuario->getEmail()) === strtolower($email)) $emailExiste = true;
            }
            if ($nome === '') {
                echo "Informe seu nome.\n";
                continue;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "E-mail invalido. Informe um endereco completo, por exemplo nome@email.com.\n";
                continue;
            }
            if ($emailExiste) {
                echo "Este e-mail ja foi usado para criar uma conta nesta execucao.\n";
                continue;
            }
            if (strlen($senha) < Usuario::TAMANHO_MINIMO_SENHA) {
                echo "A senha precisa ter pelo menos " . Usuario::TAMANHO_MINIMO_SENHA . " caracteres.\n";
                continue;
            }
            $usuarioAtual = new Usuario($nome, $email, password_hash($senha, PASSWORD_DEFAULT));
            $usuarios[] = $usuarioAtual;
            echo "Conta criada. Bem-vindo, {$usuarioAtual->getNome()}!\n";
        } elseif ($opcao === '2') {
            $email = ler('E-mail: ');
            $senha = ler('Senha: ');
            foreach ($usuarios as $usuario) {
                if (strtolower($usuario->getEmail()) === strtolower($email) && $usuario->verificarSenha($senha)) {
                    $usuarioAtual = $usuario;
                    break;
                }
            }
            if ($usuarioAtual === null) echo "E-mail ou senha incorretos.\n";
        }
        continue;
    }

    echo "\nOla, {$usuarioAtual->getNome()}!\n1. Ver catalogo\n2. Avaliar uma midia\n3. Ver comentarios\n4. Sair da conta\n0. Encerrar\n";
    $opcao = ler('Escolha: ');
    if ($opcao === '0') break;
    if ($opcao === '4') { $usuarioAtual = null; continue; }

    if ($opcao === '1' || $opcao === '2' || $opcao === '3') {
        foreach ($catalogo->listarTodas() as $midia) {
            echo "ID {$midia->getId()}: {$midia->getDetalhes()} ({$midia->getGenero()}, {$midia->getAno()})\n";
        }
    }

    if ($opcao === '2') {
        $idMidia = filter_var(ler('ID da midia: '), FILTER_VALIDATE_INT);
        $midia = $idMidia === false ? null : $catalogo->buscarPorId($idMidia);
        if ($midia === null) { echo "Midia nao encontrada.\n"; continue; }
        foreach ($avaliacoes as $avaliacao) {
            if ($avaliacao->getUsuarioId() === $usuarioAtual->getId() && $avaliacao->getMidiaId() === $idMidia) {
                echo "Voce ja avaliou esta midia.\n";
                continue 2;
            }
        }
        try {
            $nota = (int) ler('Nota (1 a 5): ');
            $comentario = ler('Comentario (opcional, ate 500 caracteres): ');
            $avaliacoes[] = new Avaliacao($usuarioAtual->getId(), $idMidia, $nota, $comentario, $proximoIdAvaliacao++);
            echo "Avaliacao registrada.\n";
        } catch (InvalidArgumentException $erro) {
            echo $erro->getMessage() . "\n";
        }
    } elseif ($opcao === '3') {
        $idMidia = filter_var(ler('ID da midia para ver comentarios: '), FILTER_VALIDATE_INT);
        if ($idMidia === false || $catalogo->buscarPorId($idMidia) === null) { echo "Midia nao encontrada.\n"; continue; }
        $encontrou = false;
        foreach ($avaliacoes as $avaliacao) {
            if ($avaliacao->getMidiaId() === $idMidia) {
                $autor = array_values(array_filter($usuarios, fn($u) => $u->getId() === $avaliacao->getUsuarioId()))[0] ?? null;
                echo ($autor?->getNome() ?? 'Usuario') . " - {$avaliacao->getEstrelas()}/5: " . ($avaliacao->getComentario() ?? '(sem comentario)') . "\n";
                $encontrou = true;
            }
        }
        if (!$encontrou) echo "Ainda nao ha avaliacoes para esta midia.\n";
    }
}

echo "Ate logo!\n";
