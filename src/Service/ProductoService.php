<?php

namespace App\Service;

use App\Repository\ProductoRepository;

class ProductoService
{
    public function __construct(
        private ProductoRepository $productoRepository
    ) {}

    public function obtenerProductoPorBeneficio(int $beneficioId): array
    {
        return $this->productoRepository->findByBeneficio($beneficioId);
    }

    public function obtenerProductoPorVenta(int $ventaId): array
    {
        return $this->productoRepository->findByVenta($ventaId);
    }

    public function obtenerProductos(): array
    {
        return $this->productoRepository->findProductosAlfabeticamente();
    }

    public function obtenerProductoPorId(int $productoId): Producto
    {
        $producto = $this->productoRepository->find($productoId);

        if (!$producto) {
            throw new NotFoundHttpException('Producto no encontrado.');
        }

        return $producto;
    }

    public function obtenerProductoPorCreador(?string $creador = null): array
    {
        if ($creador === null || trim($creador) === '') {
            return $this->productoRepository->findBy([], ['id' => 'DESC']);
        }

        return $this->productoRepository->findByCreador($creador);
    }
}