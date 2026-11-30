<?php
require_once __DIR__ . '/Midia.php';
require_once __DIR__ . '/../Exceptions/TipoMidiaInvalidoException.php';
/**
 Classe: Catalogo
 Responsavel: Maria Clara Freire DI Domenico (2026106090042)
 Descricao: Guarda as mídias do sistema e permite listar, buscar e filtrar.
 */
class Catalogo
{
    //falta criar as subclasses de midia, como filme, serie e documentario, para poder filtrar por tipo.
    private const CLASSES_POR_TIPO = [
        'filme'        => 'Filme',
        'serie'        => 'Serie',
        'documentario' => 'Documentario',
    ];
    private array $midias = [];
    public function adicionarMidia(Midia $midia): void
    {
        $id = $midia->getId();
        if ($id === null) {
            throw new InvalidArgumentException('A mídia precisa ter um id para entrar no catálogo.');
        }
        if (isset($this->midias[$id])) {
            throw new InvalidArgumentException("Já existe uma mídia com o id {$id}.");
        }
        $this->midias[$id] = $midia;
    }
    public function removerMidia(int $id): void
    {
        unset($this->midias[$id]);
    }
    public function buscarPorId(int $id): ?Midia
    {
        return $this->midias[$id] ?? null;
    }
    public function listarTodas(): array
    {
        return array_values($this->midias);
    }
    public function contarMidias(): int
    {
        return count($this->midias);
    }
    public function filtrarPorGenero(string $genero): array
    {
        $genero = mb_strtolower(trim($genero), 'UTF-8');
        $resultado = [];
        foreach ($this->midias as $midia) {
            if (mb_strtolower($midia->getGenero(), 'UTF-8') === $genero) {
                $resultado[] = $midia;
            }
        }
        return $resultado;
    }
    public function filtrarPorTipo(string $tipo): array
    {
        if (!isset(self::CLASSES_POR_TIPO[$tipo])) {
            throw new TipoMidiaInvalidoException($tipo);
        }
        $classe = self::CLASSES_POR_TIPO[$tipo];
        $resultado = [];
        foreach ($this->midias as $midia) {
            if ($midia instanceof $classe) {
                $resultado[] = $midia;
            }
        }
        return $resultado;
    }
}
