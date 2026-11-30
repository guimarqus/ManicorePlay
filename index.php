<?php
/**
 Classe: index.php
 Responsaveis:
 - Antonio Sidnei Flores Marques Neto Murcia (2026106090018)
 - Lademila Geovanna da Silva Abreu (2026106090005)
 - Guilherme Marques Guimaraes (2026106090041)
 - Maria Clara Freire DI Domenico (2026106090042)
 Descricao: Apresenta a interface para cadastro, login, consulta ao catalogo e publicacao de avaliacoes.
 */
require_once __DIR__ . '/Models/Usuario.php';
require_once __DIR__ . '/Models/Avaliacao.php';
require_once __DIR__ . '/Models/Catalogo.php';
require_once __DIR__ . '/Factories/MidiaFactory.php';
require_once __DIR__ . '/Exceptions/AvaliacaoDuplicadaException.php';
session_start();

$_SESSION['usuarios'] ??= [];
$_SESSION['avaliacoes'] ??= [];

$catalogo = new Catalogo();
foreach ([
    ['tipo' => 'filme', 'id' => 1, 'titulo' => 'O Auto da Compadecida', 'genero' => 'Comédia', 'ano' => 2000, 'duracao' => 104, 'sinopse' => 'As aventuras de João Grilo e Chicó no sertão nordestino.', 'imagem' => 'https://image.tmdb.org/t/p/original/xWCKF7hgOicb3A0XiY13SdlwRcn.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=x7ISUk6Y35Q'],
    ['tipo' => 'filme', 'id' => 2, 'titulo' => 'Central do Brasil', 'genero' => 'Drama', 'ano' => 1998, 'duracao' => 113, 'sinopse' => 'Uma viagem pelo Brasil aproxima duas pessoas de mundos diferentes.', 'imagem' => 'https://media.bcc.org.br/imagem/cartaz/jpg/CN_1750.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=yPMFHzd1Ffs'],
    ['tipo' => 'serie', 'id' => 3, 'titulo' => 'Cidade Invisível', 'genero' => 'Fantasia', 'ano' => 2021, 'temporadas' => 2, 'episodios' => 12, 'sinopse' => 'Lendas do folclore brasileiro aparecem na cidade do Rio de Janeiro.', 'imagem' => 'https://conteudo.imguol.com.br/c/splash/05/2021/01/07/poster-de-cidade-invisivel-da-netflix-1610026703985_v2_3x4.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=GodwQKNXIYk'],
    ['tipo' => 'filme', 'id' => 4, 'titulo' => 'Vida de Inseto', 'genero' => 'Animação', 'ano' => 1998, 'duracao' => 95, 'imagem' => 'https://image.tmdb.org/t/p/original/78DguPOgZwaYmXA3lHNrCEsYO4d.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=L6CbIRt0wmY'],
    ['tipo' => 'filme', 'id' => 5, 'titulo' => 'Minecraft: O Filme', 'genero' => 'Aventura', 'ano' => 2025, 'duracao' => 101, 'imagem' => 'https://xscapetheatres.com/customFilmImages/97477_1.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=gmHMuG4rt48'],
    ['tipo' => 'filme', 'id' => 6, 'titulo' => 'Internet: O Filme', 'genero' => 'Comédia', 'ano' => 2017, 'duracao' => 96, 'imagem' => 'https://ingresso-a.akamaihd.net/img/cinema/cartaz/18865-cartaz.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=AaxgO8qJXZ4'],
    ['tipo' => 'filme', 'id' => 7, 'titulo' => 'Emoji: O Filme', 'genero' => 'Animação', 'ano' => 2017, 'duracao' => 86, 'imagem' => 'https://www.ucicinemas.com.br/Content/Upload/Filmes/Posters/7464/filme_7464.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=meaq8aY0B5k'],
    ['tipo' => 'serie', 'id' => 8, 'titulo' => 'Lanternas', 'genero' => 'Drama e ficção científica', 'ano' => 2026, 'temporadas' => 1, 'episodios' => 8, 'imagem' => 'https://image.tmdb.org/t/p/w500/gpC7h43xPMEV3goYMQShfJbTtLq.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=7UIBOsuUwc4'],
    ['tipo' => 'filme', 'id' => 9, 'titulo' => 'Guerreiras do K-Pop', 'genero' => 'Animação', 'ano' => 2025, 'duracao' => 96, 'imagem' => 'https://cdn.fstatic.com/media/groups/2025/05/24/guerreiras-do-kpop-925627071.webp', 'trailerUrl' => 'https://www.youtube.com/watch?v=pIb3zixhP3A'],
    ['tipo' => 'documentario', 'id' => 10, 'titulo' => 'Suzane von Richthofen: O que o Tempo Não Apaga', 'genero' => 'Crime real', 'ano' => 2026, 'tema' => 'Caso Suzane von Richthofen', 'duracao' => 100, 'imagem' => 'https://f.i.uol.com.br/fotografia/2025/10/31/176195258069054344f3aff_1761952580_3x2_md.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=5fqDgm4II34'],
    ['tipo' => 'documentario', 'id' => 11, 'titulo' => 'Elize Matsunaga: Era Uma Vez um Crime', 'genero' => 'Crime real', 'ano' => 2021, 'tema' => 'Caso Elize Matsunaga', 'duracao' => 200, 'sinopse' => 'A história do crime que chocou o Brasil, com a primeira entrevista concedida por Elize Matsunaga.', 'imagem' => 'https://br.web.img2.acsta.net/r_1280_720/pictures/21/06/15/18/37/2105164.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=g-E-ZSEFk_s'],
    ['tipo' => 'documentario', 'id' => 12, 'titulo' => 'Senna', 'genero' => 'Biografia e esporte', 'ano' => 2010, 'tema' => 'Trajetória de Ayrton Senna na Fórmula 1', 'duracao' => 106, 'sinopse' => 'A trajetória brilhante e emocionante de Ayrton Senna dentro e fora das pistas da Fórmula 1.', 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/8/89/Senna_film_poster.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=eqmwe1zxDeQ'],
    ['tipo' => 'documentario', 'id' => 13, 'titulo' => 'O Dilema das Redes', 'genero' => 'Tecnologia e sociedade', 'ano' => 2020, 'tema' => 'Impacto das redes sociais e algoritmos', 'duracao' => 94, 'sinopse' => 'Especialistas de tecnologia explicam como as redes sociais influenciam nosso comportamento e a sociedade.', 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/2/27/Social_dilemma_xlg.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=uaaC57tcci0'],
    ['tipo' => 'serie', 'id' => 14, 'titulo' => 'Harry Potter', 'genero' => 'Fantasia', 'ano' => 2026, 'temporadas' => 1, 'episodios' => 8, 'sinopse' => 'Nova adaptação fiel aos livros da saga Harry Potter, começando por A Pedra Filosofal (estreia em dezembro de 2026).', 'imagem' => 'https://upload.wikimedia.org/wikipedia/commons/d/d4/Harry_Potter_TV_series_logo.png', 'trailerUrl' => 'https://www.youtube.com/watch?v=f_Z7y0x-1Lk'],
    ['tipo' => 'serie', 'id' => 15, 'titulo' => 'Neuromancer', 'genero' => 'Ficção científica', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 10, 'sinopse' => 'Baseada no clássico cyberpunk de William Gibson, acompanha o hacker Case em uma missão no ciberespaço (estreia em janeiro de 2027).', 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/4/4b/Neuromancer_%28Book%29.jpg', 'trailerUrl' => 'https://www.youtube.com/watch?v=g79GPZSQHBk'],
    ['tipo' => 'serie', 'id' => 16, 'titulo' => 'Tomb Raider', 'genero' => 'Ação e aventura', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 8, 'sinopse' => 'Nova série live-action estrelada por Sophie Turner como a arqueóloga e aventureira Lara Croft (estreia prevista para 2027).', 'imagem' => 'https://upload.wikimedia.org/wikipedia/pt/2/20/Tomb_raider_2018_poster.jpg', 'trailerUrl' => 'https://www.youtube.com/results?search_query=Tomb+Raider+Prime+Video+series+teaser'],
    ['tipo' => 'serie', 'id' => 17, 'titulo' => 'God of War', 'genero' => 'Ação e fantasia', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 10, 'sinopse' => 'Adaptação dos jogos acompanhando a jornada de Kratos e seu filho Atreus pela mitologia nórdica (estreia prevista para 2027).', 'imagem' => 'https://upload.wikimedia.org/wikipedia/en/a/a7/God_of_War_4_cover.jpg', 'trailerUrl' => 'https://www.youtube.com/results?search_query=God+of+War+Prime+Video+series+teaser'],
    ['tipo' => 'serie', 'id' => 18, 'titulo' => "Assassin's Creed", 'genero' => 'Ação e aventura', 'ano' => 2027, 'temporadas' => 1, 'episodios' => 8, 'sinopse' => 'Série live-action inspirada nos jogos sobre a guerra secreta entre a Irmandade dos Assassinos e os Templários (estreia prevista para 2027).', 'imagem' => 'https://cloudfront-us-east-1.images.arcpublishing.com/estadao/XNAKHZRYIVNVDEG6KBBWOVDQVQ.jpg', 'trailerUrl' => 'https://www.youtube.com/results?search_query=Assassins+Creed+Netflix+series+teaser'],
] as $dados) {
    $catalogo->adicionarMidia(MidiaFactory::criar($dados['tipo'], $dados));
}

$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']);
$usuarioAtual = isset($_SESSION['usuario_id']) ? ($_SESSION['usuarios'][$_SESSION['usuario_id']] ?? null) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'cadastro') {
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $emailExiste = false;
        foreach ($_SESSION['usuarios'] as $usuario) {
            if (strcasecmp($usuario->getEmail(), $email) === 0) $emailExiste = true;
        }
        if ($nome === '') {
            $_SESSION['mensagem'] = 'Informe seu nome.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['mensagem'] = 'Informe um e-mail válido.';
        } elseif ($emailExiste) {
            $_SESSION['mensagem'] = 'Este e-mail já possui uma conta.';
        } elseif (strlen($senha) < Usuario::TAMANHO_MINIMO_SENHA) {
            $_SESSION['mensagem'] = 'A senha precisa ter pelo menos 6 caracteres.';
        } else {
            $ids = array_keys($_SESSION['usuarios']);
            $id = $ids ? max($ids) + 1 : 1;
            $usuario = new Usuario($nome, $email, password_hash($senha, PASSWORD_DEFAULT), $id);
            $_SESSION['usuarios'][$id] = $usuario;
            $_SESSION['usuario_id'] = $id;
            $_SESSION['mensagem'] = 'Conta criada. Boas-vindas, ' . $nome . '!';
        }
    } elseif ($acao === 'login') {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        foreach ($_SESSION['usuarios'] as $usuario) {
            if (strcasecmp($usuario->getEmail(), $email) === 0 && $usuario->verificarSenha($senha)) {
                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['mensagem'] = 'Login realizado. Olá, ' . $usuario->getNome() . '!';
                break;
            }
        }
        if (!isset($_SESSION['usuario_id'])) $_SESSION['mensagem'] = 'E-mail ou senha incorretos.';
    } elseif ($acao === 'logout') {
        unset($_SESSION['usuario_id']);
        $_SESSION['mensagem'] = 'Você saiu da sua conta.';
    } elseif ($acao === 'avaliar' && $usuarioAtual !== null) {
        $idMidia = filter_var($_POST['midia_id'] ?? '', FILTER_VALIDATE_INT);
        $midia = $idMidia === false ? null : $catalogo->buscarPorId($idMidia);
        if ($midia === null) {
            $_SESSION['mensagem'] = 'Mídia não encontrada.';
        } else {
            $duplicada = false;
            foreach ($_SESSION['avaliacoes'] as $avaliacao) {
                if ($avaliacao->getUsuarioId() === $usuarioAtual->getId() && $avaliacao->getMidiaId() === $idMidia) $duplicada = true;
            }
            if ($duplicada) {
                $_SESSION['mensagem'] = 'Você já avaliou esta mídia.';
            } else {
                try {
                    $ids = array_map(fn($avaliacao) => $avaliacao->getId(), $_SESSION['avaliacoes']);
                    $idAvaliacao = $ids ? max($ids) + 1 : 1;
                    $_SESSION['avaliacoes'][] = new Avaliacao(
                        $usuarioAtual->getId(),
                        $idMidia,
                        (int) ($_POST['nota'] ?? 0),
                        $_POST['comentario'] ?? '',
                        $idAvaliacao,
                        date('Y-m-d H:i:s')
                    );
                    $_SESSION['mensagem'] = 'Sua avaliação foi publicada.';
                } catch (InvalidArgumentException $erro) {
                    $_SESSION['mensagem'] = $erro->getMessage();
                }
            }
        }
    }

    header('Location: index.php');
    exit;
}

$tipoFiltro = strtolower(trim((string) ($_GET['tipo'] ?? '')));
$generoFiltro = trim((string) ($_GET['genero'] ?? ''));
$busca = trim((string) ($_GET['busca'] ?? ''));
$erroFiltro = '';
$generosDisponiveis = $catalogo->listarGeneros();
$midiasExibidas = $catalogo->listarTodas();

if ($tipoFiltro !== '') {
    try {
        $midiasExibidas = $catalogo->filtrarPorTipo($tipoFiltro);
    } catch (TipoMidiaInvalidoException $erro) {
        $erroFiltro = $erro->getMessage();
        $tipoFiltro = '';
    }
}

if ($generoFiltro !== '') {
    $idsGenero = array_map(fn(Midia $m) => $m->getId(), $catalogo->filtrarPorGenero($generoFiltro));
    $midiasExibidas = array_values(array_filter(
        $midiasExibidas,
        fn(Midia $m) => in_array($m->getId(), $idsGenero, true)
    ));
}

if ($busca !== '') {
    $idsBusca = array_map(fn(Midia $m) => $m->getId(), $catalogo->buscarPorTitulo($busca));
    $midiasExibidas = array_values(array_filter(
        $midiasExibidas,
        fn(Midia $m) => in_array($m->getId(), $idsBusca, true)
    ));
}

function h(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="Imagens/manicoreplay-favicon.png">
    <title>ManicorePlay | Catálogo</title>
    <style>
        :root { color-scheme: dark; --ink:#eef0fa; --muted:#a3abc2; --brand:#9589ff; --paper:#11131b; --line:#2b3040; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--paper); color:var(--ink); font:16px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif; }
        header { background:#191c27; border-bottom:1px solid var(--line); }
        .topbar, main { width:min(1050px, calc(100% - 32px)); margin:auto; }
        .topbar { min-height:72px; display:flex; align-items:center; justify-content:space-between; gap:16px; }
        .brand { display:flex; align-items:center; text-decoration:none; }
        .brand img { display:block; width:min(260px, 65vw); max-height:54px; object-fit:contain; object-position:left center; }
        main { padding:34px 0 60px; }
        h1,h2,h3,p { margin-top:0; }
        .intro { margin-bottom:24px; }
        .intro p,.muted { color:var(--muted); }
        .notice { padding:12px 16px; border-radius:10px; background:#292541; color:#d3ceff; margin:0 0 22px; }
        .auth { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:16px; margin-bottom:30px; }
        .panel,.card { background:#191c27; border:1px solid var(--line); border-radius:14px; padding:20px; box-shadow:0 5px 20px #0003; }
        label { display:block; font-size:.9rem; font-weight:650; margin:12px 0 5px; }
        input,textarea,select { width:100%; border:1px solid #3a4053; border-radius:8px; padding:10px 11px; font:inherit; background:#11131b; color:var(--ink); }
        textarea { resize:vertical; }
        button { border:0; border-radius:8px; padding:10px 14px; background:var(--brand); color:white; font:inherit; font-weight:700; cursor:pointer; }
        button:hover { background:#7869ed; }
        .watch { display:inline-block; margin-top:4px; border-radius:8px; padding:10px 14px; background:var(--brand); color:#171326; text-decoration:none; font-weight:750; }
        .watch:hover { background:#b1a9ff; }
        .quiet { background:#292541; color:#c9c2ff; }
        .filters { display:flex; flex-wrap:wrap; gap:8px; margin:0 0 14px; }
        .filter-link { display:inline-block; padding:8px 14px; border-radius:999px; background:#292541; color:#c9c2ff; text-decoration:none; font-size:.9rem; font-weight:650; }
        .filter-link:hover { background:#373257; }
        .filter-link.active { background:var(--brand); color:#171326; }
        .search-bar { display:flex; flex-wrap:wrap; gap:10px; margin:0 0 22px; align-items:center; }
        .search-bar input { flex:2 1 220px; width:auto; }
        .search-bar select { flex:1 1 180px; width:auto; }
        .catalog { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:16px; }
        .card h3 { margin-bottom:4px; }
        .poster { display:block; width:100%; height:300px; margin:0 0 16px; object-fit:contain; background:#11131b; border-radius:9px; }
        .tag { display:inline-block; border-radius:999px; padding:3px 9px; background:#292541; color:#c9c2ff; font-size:.8rem; font-weight:700; }
        .review { border-top:1px solid var(--line); padding-top:12px; margin-top:14px; }
        .review p { margin:4px 0; }
        .review-form { margin-top:16px; }
        .signed { display:flex; align-items:center; gap:12px; color:var(--muted); }
        .signed form { margin:0; }
        .small { font-size:.87rem; }
        @media(max-width:520px) { .topbar { align-items:flex-start; padding:14px 0; flex-direction:column; } .signed { width:100%; justify-content:space-between; } }
        footer { margin-top:34px; padding:20px; border-top:1px solid var(--line); color:var(--muted); }
        footer ul { padding-left:20px; margin-bottom:0; }
    </style>
</head>
<body>
<header>
    <div class="topbar">
        <a class="brand" href="index.php" aria-label="ManicorePlay — início"><img src="Imagens/manicoreplay-logo.png" alt="ManicorePlay"></a>
        <?php if ($usuarioAtual !== null): ?>
            <div class="signed">
                <span>Olá, <?= h($usuarioAtual->getNome()) ?></span>
                <form method="post"><input type="hidden" name="acao" value="logout"><button class="quiet" type="submit">Sair</button></form>
            </div>
        <?php else: ?>
            <span class="muted small">Catálogo de filmes, séries e documentários</span>
        <?php endif; ?>
    </div>
</header>
<main>
    <section class="intro">
        <h1>Descubra algo para assistir</h1>
        <p>Explore o catálogo e compartilhe sua opinião com a comunidade.</p>
    </section>

    <?php if ($mensagem !== ''): ?><div class="notice" role="status"><?= h($mensagem) ?></div><?php endif; ?>

    <?php if ($usuarioAtual === null): ?>
        <section class="auth" aria-label="Acesso à conta">
            <form class="panel" method="post">
                <h2>Entrar</h2>
                <input type="hidden" name="acao" value="login">
                <label for="login-email">E-mail</label><input id="login-email" name="email" type="email" required>
                <label for="login-senha">Senha</label><input id="login-senha" name="senha" type="password" required>
                <p style="margin:16px 0 0"><button type="submit">Entrar</button></p>
            </form>
            <form class="panel" method="post">
                <h2>Criar conta</h2>
                <input type="hidden" name="acao" value="cadastro">
                <label for="cadastro-nome">Nome</label><input id="cadastro-nome" name="nome" autocomplete="name" required>
                <label for="cadastro-email">E-mail</label><input id="cadastro-email" name="email" type="email" autocomplete="email" required>
                <label for="cadastro-senha">Senha</label><input id="cadastro-senha" name="senha" type="password" minlength="6" autocomplete="new-password" required>
                <p class="muted small">A senha deve ter pelo menos 6 caracteres.</p>
                <button type="submit">Criar conta</button>
            </form>
        </section>
    <?php else: ?>
        <h2>Catálogo</h2>
    <?php endif; ?>

    <nav class="filters" aria-label="Filtrar catálogo por tipo">
        <a class="filter-link<?= $tipoFiltro === '' ? ' active' : '' ?>" href="index.php">Todos</a>
        <a class="filter-link<?= $tipoFiltro === 'filme' ? ' active' : '' ?>" href="index.php?tipo=filme">Filmes</a>
        <a class="filter-link<?= $tipoFiltro === 'serie' ? ' active' : '' ?>" href="index.php?tipo=serie">Séries</a>
        <a class="filter-link<?= $tipoFiltro === 'documentario' ? ' active' : '' ?>" href="index.php?tipo=documentario">Documentários</a>
    </nav>
    <form class="search-bar" method="get" action="index.php" aria-label="Buscar e filtrar por gênero">
        <?php if ($tipoFiltro !== ''): ?><input type="hidden" name="tipo" value="<?= h($tipoFiltro) ?>"><?php endif; ?>
        <input type="search" name="busca" value="<?= h($busca) ?>" placeholder="Buscar por título..." aria-label="Buscar por título">
        <select name="genero" aria-label="Filtrar por gênero">
            <option value="">Todos os gêneros</option>
            <?php foreach ($generosDisponiveis as $genero): ?>
                <option value="<?= h($genero) ?>"<?= strcasecmp($generoFiltro, $genero) === 0 ? ' selected' : '' ?>><?= h($genero) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtrar</button>
        <?php if ($tipoFiltro !== '' || $generoFiltro !== '' || $busca !== ''): ?>
            <a class="filter-link" href="index.php">Limpar</a>
        <?php endif; ?>
    </form>
    <?php if ($erroFiltro !== ''): ?><div class="notice" role="alert"><?= h($erroFiltro) ?></div><?php endif; ?>

    <section class="catalog" aria-label="Catálogo de mídias">
        <?php if (count($midiasExibidas) === 0): ?>
            <p class="muted">Nenhuma mídia encontrada para este filtro.</p>
        <?php endif; ?>
        <?php foreach ($midiasExibidas as $midia): ?>
            <article class="card">
                <?php if ($midia->getImagem() !== ''): ?><img class="poster" src="<?= h($midia->getImagem()) ?>" alt="Pôster de <?= h($midia->getTitulo()) ?>" loading="lazy"><?php endif; ?>
                <span class="tag"><?= h($midia::class === 'Filme' ? 'Filme' : ($midia::class === 'Serie' ? 'Série' : 'Documentário')) ?></span>
                <h3 style="margin-top:10px"><?= h($midia->getTitulo()) ?></h3>
                <p class="muted small"><?= h($midia->getGenero()) ?> · <?= h((string) $midia->getAno()) ?> · <?= h($midia->getDetalhes()) ?></p>
                <?php if ($midia->getSinopse() !== ''): ?><p><?= h($midia->getSinopse()) ?></p><?php endif; ?>
                <?php if ($midia->getTrailerUrl() !== ''): ?><a class="watch" href="<?= h($midia->getTrailerUrl()) ?>" target="_blank" rel="noopener noreferrer" aria-label="Assistir ao trailer de <?= h($midia->getTitulo()) ?>">▶ Assistir</a><?php endif; ?>

                <h4>Avaliações</h4>
                <?php
                $temAvaliacao = false;
                foreach ($_SESSION['avaliacoes'] as $avaliacao):
                    if ($avaliacao->getMidiaId() !== $midia->getId()) continue;
                    $temAvaliacao = true;
                    $autor = $_SESSION['usuarios'][$avaliacao->getUsuarioId()] ?? null;
                ?>
                    <div class="review">
                        <strong><?= h($autor?->getNome() ?? 'Usuário') ?> · <?= h((string) $avaliacao->getEstrelas()) ?>/5</strong>
                        <p><?= h($avaliacao->getComentario() ?? '(Sem comentário)') ?></p>
                    </div>
                <?php endforeach; ?>
                <?php if (!$temAvaliacao): ?><p class="muted small">Ainda não há avaliações.</p><?php endif; ?>

                <?php if ($usuarioAtual !== null): ?>
                    <?php
                    $jaAvaliou = false;
                    foreach ($_SESSION['avaliacoes'] as $avaliacao) {
                        if ($avaliacao->getUsuarioId() === $usuarioAtual->getId() && $avaliacao->getMidiaId() === $midia->getId()) $jaAvaliou = true;
                    }
                    ?>
                    <?php if (!$jaAvaliou): ?>
                        <form class="review-form" method="post">
                            <input type="hidden" name="acao" value="avaliar">
                            <input type="hidden" name="midia_id" value="<?= h((string) $midia->getId()) ?>">
                            <label for="nota-<?= h((string) $midia->getId()) ?>">Sua nota</label>
                            <select id="nota-<?= h((string) $midia->getId()) ?>" name="nota" required>
                                <option value="">Escolha de 1 a 5</option>
                                <?php for ($nota = 1; $nota <= 5; $nota++): ?><option value="<?= $nota ?>"><?= $nota ?> estrela<?= $nota > 1 ? 's' : '' ?></option><?php endfor; ?>
                            </select>
                            <label for="comentario-<?= h((string) $midia->getId()) ?>">Comentário</label>
                            <textarea id="comentario-<?= h((string) $midia->getId()) ?>" name="comentario" maxlength="500" rows="3" placeholder="Conte o que achou (opcional)"></textarea>
                            <p style="margin:12px 0 0"><button type="submit">Publicar avaliação</button></p>
                        </form>
                    <?php else: ?>
                        <p class="muted small">Você já avaliou esta mídia.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
    <footer>
        <strong>Integrantes do projeto</strong>
        <ul>
            <li>Antônio Sidnei Flores Marques Neto Murcia — RA 2026106090018</li>
            <li>Lademila Geovanna da Silva Abreu — RA 2026106090005</li>
            <li>Guilherme Marques Guimarães — RA 2026106090041</li>
            <li>Maria Clara Freire DI Domenico — RA 2026106090042</li>
        </ul>
    </footer>
</main>
</body>
</html>
