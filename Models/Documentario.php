<?php
/**
* Classe: Documentario
* Responsável: Antônio Sidnei Flores Marques Neto Murcia
* RA: 2026106090018
* Descrição: representa um documentário do catálogo.
*/
require_once __DIR__ . '/Midia.php';
class Documentario extends Midia
{
public function __construct(
string $titulo,
string $genero,
int $ano,
string $sinopse,
string $imagem,
private string $tema,
private int $duracao,
?int $id = null,
string $trailerUrl = ''
) {
parent::__construct($titulo, $genero, $ano, $sinopse, $imagem, $id, $trailerUrl);
}
public function getDetalhes(): string
{
return "{$this->titulo} - {$this->tema}, "
. "{$this->duracao} min";
}
}
