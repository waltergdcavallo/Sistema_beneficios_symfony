<?php

namespace App\Service;

use App\Repository\BeneficioRepository;

class BeneficioService
{
    public function __construct(
        private BeneficioRepository $beneficioRepository
    ) {}

    public function obtenerBeneficioPorProducto(int $productoId): array
    {
        return $this->beneficioRepository->findByProducto($productoId);
    }

    public function obtenerBeneficioDesdeHistorial(?int $usuarioId = null): array
    {
        return $this->beneficioRepository->findFromHistorial($usuarioId);
    }

    public function obtenerBeneficioPorEstado(string $estado): array
    {
        return $this->beneficioRepository->findByEstado($estado);
    }

    public function obtenerBeneficioPorVenta(int $ventaId): array
    {
        return $this->beneficioRepository->findByVenta($ventaId);
    }

    public function obtenerBeneficioPorCreador(?string $creador = null): array
    {
        if ($creador === null || trim($creador) === '') {
            return $this->beneficioRepository->findBy([], ['id' => 'DESC']);
        }

        return $this->beneficioRepository->findByCreador($creador);
    }
}