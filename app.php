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
    ['tipo' => 'filme', 'id' => 1, 'titulo' => 'O Auto da Compadecida', 'genero' => 'Comedia', 'ano' => 2000, 'duracao' => 104, 'imagem' => 'https://image.tmdb.org/t/p/original/xWCKF7hgOicb3A0XiY13SdlwRcn.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=x7ISUk6Y35Q'],
    ['tipo' => 'filme', 'id' => 2, 'titulo' => 'Central do Brasil', 'genero' => 'Drama', 'ano' => 1998, 'duracao' => 113, 'imagem' => 'https://media.bcc.org.br/imagem/cartaz/jpg/CN_1750.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=yPMFHzd1Ffs'],
    ['tipo' => 'serie', 'id' => 3, 'titulo' => 'Cidade Invisivel', 'genero' => 'Fantasia', 'ano' => 2021, 'temporadas' => 2, 'episodios' => 12, 'imagem' => 'https://conteudo.imguol.com.br/c/splash/05/2021/01/07/poster-de-cidade-invisivel-da-netflix-1610026703985_v2_3x4.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=GodwQKNXIYk'],
    ['tipo' => 'filme', 'id' => 4, 'titulo' => 'Vida de Inseto', 'genero' => 'Animacao', 'ano' => 1998, 'duracao' => 95, 'imagem' => 'https://image.tmdb.org/t/p/original/78DguPOgZwaYmXA3lHNrCEsYO4d.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=L6CbIRt0wmY'],
    ['tipo' => 'filme', 'id' => 5, 'titulo' => 'Minecraft: O Filme', 'genero' => 'Aventura', 'ano' => 2025, 'duracao' => 101, 'imagem' => 'https://xscapetheatres.com/customFilmImages/97477_1.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=gmHMuG4rt48'],
    ['tipo' => 'filme', 'id' => 6, 'titulo' => 'Internet: O Filme', 'genero' => 'Comedia', 'ano' => 2017, 'duracao' => 96, 'imagem' => 'https://ingresso-a.akamaihd.net/img/cinema/cartaz/18865-cartaz.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=AaxgO8qJXZ4'],
    ['tipo' => 'filme', 'id' => 7, 'titulo' => 'Emoji: O Filme', 'genero' => 'Animacao', 'ano' => 2017, 'duracao' => 86, 'imagem' => 'https://www.ucicinemas.com.br/Content/Upload/Filmes/Posters/7464/filme_7464.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=meaq8aY0B5k'],
    ['tipo' => 'serie', 'id' => 8, 'titulo' => 'Lanternas', 'genero' => 'Drama e ficcao cientifica', 'ano' => 2026, 'temporadas' => 1, 'episodios' => 8, 'imagem' => 'https://image.tmdb.org/t/p/w500/gpC7h43xPMEV3goYMQShfJbTtLq.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=7UIBOsuUwc4'],
    ['tipo' => 'filme', 'id' => 9, 'titulo' => 'Guerreiras do K-Pop', 'genero' => 'Animacao', 'ano' => 2025, 'duracao' => 96, 'imagem' => 'https://cdn.fstatic.com/media/groups/2025/05/24/guerreiras-do-kpop-925627071.webp', 'trailerUrl' => 'https://www.youtube.com/watch?v=pIb3zixhP3A'],
    ['tipo' => 'documentario', 'id' => 10, 'titulo' => 'Suzane von Richthofen: O que o Tempo Nao Apaga', 'genero' => 'Crime real', 'ano' => 2026, 'tema' => 'Caso Suzane von Richthofen', 'duracao' => 100, 'imagem' => 'https://f.i.uol.com.br/fotografia/2025/10/31/176195258069054344f3aff_1761952580_3x2_md.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=5fqDgm4II34'],
    ['tipo' => 'documentario', 'id' => 11, 'titulo' => 'Elize Matsunaga: Era Uma Vez um Crime', 'genero' => 'Crime real', 'ano' => 2021, 'tema' => 'Caso Elize Matsunaga', 'duracao' => 200, 'imagem' => 'https://image.tmdb.org/t/p/original/tTz0M16j1b0zZ29k132O8V2zK8u.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=g-E-ZSEFk_s'],
    ['tipo' => 'documentario', 'id' => 12, 'titulo' => 'Senna', 'genero' => 'Biografia e esporte', 'ano' => 2010, 'tema' => 'Trajetoria de Ayrton Senna na Formula 1', 'duracao' => 106, 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/8/89/Senna_film_poster.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=eqmwe1zxDeQ'],
    ['tipo' => 'documentario', 'id' => 13, 'titulo' => 'O Dilema das Redes', 'genero' => 'Tecnologia e sociedade', 'ano' => 2020, 'tema' => 'Impacto das redes sociais e algoritmos', 'duracao' => 94, 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/2/27/Social_dilemma_xlg.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=uaaC57tcci0'],
    ['tipo' => 'serie', 'id' => 14, 'titulo' => 'Harry Potter', 'genero' => 'Fantasia', 'ano' => 2026, 'temporadas' => 1, 'episodios' => 8, 'imagem' => 'https://upload.wikimedia.org/wikipedia/commons/d/d4/Harry_Potter_TV_series_logo.png', 'trailerUrl' => 'https://www.youtube.com/watch?v=f_Z7y0x-1Lk'],
    ['tipo' => 'serie', 'id' => 15, 'titulo' => 'Neuromancer', 'genero' => 'Ficcao cientifica', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 10, 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/4/4b/Neuromancer_%28Book%29.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=g79GPZSQHBk'],
    ['tipo' => 'serie', 'id' => 16, 'titulo' => 'Tomb Raider', 'genero' => 'Acao e aventura', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 8, 'imagem' => 'https://upload.wikimedia.org/wikipedia/pt/2/20/Tomb_raider_2018_poster.jpg', 'trailerUrl' => 'https://www.youtube.com/results?search_query=Tomb+Raider+Prime+Video+series+teaser'],
    ['tipo' => 'serie', 'id' => 17, 'titulo' => 'God of War', 'genero' => 'Acao e fantasia', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 10, 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/a/a7/God_of_War_4_cover.jpg', 'trailerUrl' => 'https://www.youtube.com/results?search_query=God+of+War+Prime+Video+series+teaser'],
    ['tipo' => 'serie', 'id' => 18, 'titulo' => "Assassin's Creed", 'genero' => 'Acao e aventura', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 8, 'imagem' => 'https://upload.wikimedia.org/wikipedia/commons/4/44/Assassin%27s_Creed_Logo.png', 'trailerUrl' => 'https://www.youtube.com/results?search_query=Assassins+Creed+Netflix+series+teaser'],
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
            if ($midia->getImagem() !== '') echo "Pôster: {$midia->getImagem()}\n";
            if ($midia->getTrailerUrl() !== '') echo "Assistir trailer: {$midia->getTrailerUrl()}\n";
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
