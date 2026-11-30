
<?php
/**
 Classe: Midia
 Responsavel: Guilherme Marques Guimaraes (2026106090041)
 Descricao: Classe abstrata que define propriedades e metodos comuns para os tipos de midia do catalogo.
 */
abstract class Midia
{
    protected ?int $id;
    protected string $titulo;
    protected string $genero;
    protected int $ano;
    protected string $sinopse;
    protected string $imagem;
    protected string $trailerUrl;

    public function __construct(
        string $titulo,
        string $genero,
        int $ano,
        string $sinopse,
        string $imagem,
        ?int $id = null,
        string $trailerUrl = ''
    ) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->ano = $ano;
        $this->sinopse = $sinopse;
        $this->imagem = $imagem;
        $this->trailerUrl = $trailerUrl;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getGenero(): string
    {
        return $this->genero;
    }

    public function getAno(): int
    {
        return $this->ano;
    }

    public function getSinopse(): string
    {
        return $this->sinopse;
    }

    public function getImagem(): string
    {
        return $this->imagem;
    }

    public function getTrailerUrl(): string
    {
        return $this->trailerUrl;
    }

    public function setTrailerUrl(string $trailerUrl): void
    {
        $this->trailerUrl = $trailerUrl;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function setGenero(string $genero): void
    {
        $this->genero = $genero;
    }

    public function setAno(int $ano): void
    {
        $this->ano = $ano;
    }

    public function setSinopse(string $sinopse): void
    {
        $this->sinopse = $sinopse;
    }

    public function setImagem(string $imagem): void
    {
        $this->imagem = $imagem;
    }

    abstract public function getDetalhes(): string;
}
