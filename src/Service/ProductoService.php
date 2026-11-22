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
    public function obtenerProductoPorId(int $id): Producto
    {
        $producto = $this->productoRepository->find($id);

        if (!$producto) {
            throw new NotFoundHttpException('Producto no encontrado.');
        }

        return $producto;
    }
}