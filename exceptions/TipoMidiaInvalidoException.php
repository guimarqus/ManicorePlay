<?php
class TipoMidiaInvalidoException extends InvalidArgumentException
{
    public function __construct(string $tipo = '')
    {
        parent::__construct("Tipo de mídia inválido: '{$tipo}'.");
    }
}