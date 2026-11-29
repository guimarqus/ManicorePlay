<?php
require_once __DIR__ . '/Midia.php';
/**
 Classe: Catalogo
 Responsavel: Maria Clara Freire DI Domenico (2026106090042)
 Descricao: Guarda as mídias do sistema.
 */
class Catalogo
{
    private array $midias = [];
    public function adicionarMidia(Midia $midia): void
    {
        $this->midias[$midia->getId()] = $midia;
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
    public function filtrarPorGenero(string $genero): array
    {
        $resultado = [];
        foreach ($this->midias as $midia) {
            if ($midia->getGenero() === $genero) {
                $resultado[] = $midia;
            }
        }
        return $resultado;
    }
}