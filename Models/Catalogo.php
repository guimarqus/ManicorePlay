<?php
require_once __DIR__ . '/Midia.php';
require_once __DIR__ . '/../exceptions/TipoMidiaInvalidoException.php';
/**
 Classe: Catalogo
 Responsavel: Maria Clara Freire DI Domenico (2026106090042)
 Descricao: Guarda as mídias do sistema e permite listar, buscar e filtrar.
 */
class Catalogo
{
    private const CLASSES_POR_TIPO = [
        'filme'        => 'Filme',
        'serie'        => 'Serie',
        'documentario' => 'Documentario',
    ];
    private array $midias = [];
    public function adicionarMidia(Midia $midia): void
    {
        $id = $midia->getId();
        if ($id === null || $id < 1) {
            throw new InvalidArgumentException('A mídia precisa ter um id válido para entrar no catálogo.');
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
        $tipo = strtolower(trim($tipo));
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
    public function buscarPorTitulo(string $termo): array
    {
        $termo = trim($termo);
        if ($termo === '') {
            return $this->listarTodas();
        }
        $resultado = [];
        foreach ($this->midias as $midia) {
            if (mb_stripos($midia->getTitulo(), $termo, 0, 'UTF-8') !== false) {
                $resultado[] = $midia;
            }
        }
        return $resultado;
    }
    public function listarGeneros(): array
    {
        $generos = [];
        foreach ($this->midias as $midia) {
            $genero = trim($midia->getGenero());
            if ($genero !== '' && !in_array($genero, $generos, true)) {
                $generos[] = $genero;
            }
        }
        sort($generos);
        return $generos;
    }
}
