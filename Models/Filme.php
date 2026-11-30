<?php
/**
* Classe: Filme
* Responsável: Antônio Sidnei Flores Marques Neto Murcia
* RA: 2026106090018
* Descrição: representa um filme do catálogo.
*/
require_once __DIR__ . '/Midia.php';
class Filme extends Midia
{
public function __construct(
string $titulo,
string $genero,
int $ano,
string $sinopse,
string $imagem,
private int $duracao,
?int $id = null,
string $trailerUrl = ''
) {
parent::__construct($titulo, $genero, $ano, $sinopse, $imagem, $id, $trailerUrl);
}
public function getDetalhes(): string
{
return "{$this->titulo} - {$this->duracao} min";
}
}
