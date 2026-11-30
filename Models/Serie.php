<?php
/**
* Classe: Serie
* Responsável: Antônio Sidnei Flores Marques Neto Murcia
* RA: 2026106090018
* Descrição: representa uma série do catálogo.
*/
require_once __DIR__ . '/Midia.php';
class Serie extends Midia
{
public function __construct(
string $titulo,
string $genero,
int $ano,
string $sinopse,
string $imagem,
private int $temporadas,
private int $episodios,
?int $id = null,
string $trailerUrl = ''
) {
parent::__construct($titulo, $genero, $ano, $sinopse, $imagem, $id, $trailerUrl);
}
public function getDetalhes(): string
{
return "{$this->titulo} - {$this->temporadas} temporadas, "
. "{$this->episodios} episódios";
}
}
