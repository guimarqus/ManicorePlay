<?php

require_once __DIR__ . '/../Models/Filme.php';
require_once __DIR__ . '/../Models/Serie.php';
require_once __DIR__ . '/../Models/Documentario.php';
require_once __DIR__ . '/../Exceptions/TipoMidiaInvalidoException.php';

/**
 * Classe: MidiaFactory
 * Responsável: Antônio Sidnei Flores Marques Neto Murcia 
 * RA: 2026106090018
 * Descrição: cria objetos do catálogo a partir do tipo e dos dados da mídia.
 */
final class MidiaFactory
{
    /**
     * Cada mídia recebe título, gênero, ano e os dados específicos do tipo.
     * Sinopse e imagem podem ficar em branco. O catálogo exige ID na inclusão.
     */
    public static function criar(string $tipo, array $dados): Midia
    {
        // As chaves são os nomes dos parâmetros dos construtores do projeto.
        [$classe, $especificos] = match ($tipo) {
            'filme' => [Filme::class, [
                'duracao' => self::inteiro($dados, 'duracao'),
            ]],
            'serie' => [Serie::class, [
                'temporadas' => self::inteiro($dados, 'temporadas'),
                'episodios' => self::inteiro($dados, 'episodios'),
            ]],
            'documentario' => [Documentario::class, [
                'tema' => self::texto($dados, 'tema'),
                'duracao' => self::inteiro($dados, 'duracao'),
            ]],
            default => throw new TipoMidiaInvalidoException($tipo),
        };

        $argumentos = [
            'titulo' => self::texto($dados, 'titulo'),
            'genero' => self::texto($dados, 'genero'),
            'ano' => self::inteiro($dados, 'ano'),
            'sinopse' => self::texto($dados, 'sinopse', ''),
            'imagem' => self::texto($dados, 'imagem', ''),
            'id' => isset($dados['id']) ? self::inteiro($dados, 'id') : null,
            'trailerUrl' => self::texto($dados, 'trailerUrl', ''),
        ] + $especificos;

        return new $classe(...$argumentos);
    }

    private static function texto(array $dados, string $campo, ?string $padrao = null): string
    {
        $valor = $dados[$campo] ?? $padrao;
        if (!is_string($valor)) {
            throw new InvalidArgumentException("Informe um texto para o campo '$campo'.");
        }
        return $valor;
    }

    private static function inteiro(array $dados, string $campo): int
    {
        $valor = $dados[$campo] ?? null;
        if (is_int($valor)) {
            return $valor;
        }
        if (is_string($valor)) {
            $numero = filter_var($valor, FILTER_VALIDATE_INT);
            if ($numero !== false) {
                return $numero;
            }
        }
        throw new InvalidArgumentException("Informe um inteiro para o campo '$campo'.");
    }
}
