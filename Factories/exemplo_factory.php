<?php

header('Content-Type: text/plain; charset=UTF-8');
require_once __DIR__ . '/MidiaFactory.php';
require_once __DIR__ . '/Catalogo.php';
/**
 * Classe: MidiaFactory
 * Responsável: Antônio Sidnei Flores Marques Neto Murcia 
 * RA: 2026106090018
 * Descrição: cria objetos do catálogo a partir do tipo e dos dados da mídia.
 */

$registros = [
    [
        'tipo' => 'filme', 'id' => 1, 'titulo' => 'Horizonte',
        'genero' => 'Drama', 'ano' => 2024, 'duracao' => 120,
    ],
    [
        'tipo' => 'serie', 'id' => 2, 'titulo' => 'Fronteira',
        'genero' => 'Aventura', 'ano' => 2023, 'temporadas' => 2, 'episodios' => 16,
    ],
    [
        'tipo' => 'documentario', 'id' => 3, 'titulo' => 'Rios da Amazônia',
        'genero' => 'Documental', 'ano' => 2025, 'tema' => 'Natureza', 'duracao' => 52,
    ],
];

$catalogo = new Catalogo();
foreach ($registros as $registro) {
    try {
        $midia = MidiaFactory::criar($registro['tipo'], $registro);
        $catalogo->adicionarMidia($midia);
    } catch (TipoMidiaInvalidoException $erro) {
        echo $erro->getMessage(), PHP_EOL;
    }
}

foreach ($catalogo->listarTodas() as $midia) {
    echo $midia->getDetalhes(), PHP_EOL;
}
