<?php

namespace App\Service;

use App\Repository\BeneficioRepository;

class BeneficioService
{
    public function __construct(
        private BeneficioRepository $beneficioRepository
    ) {}

    public function obtenerBeneficiosAlfabeticamente(): array
    {
        return $this->beneficioRepository->findBybeneficiosAlfabeticamente();
    }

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
            return $this->beneficioRepository->findBy([], ['id' => 'DESC']);        //cambiar
        }

        return $this->beneficioRepository->findByCreador($creador);
    }

    public function obtenerBeneficioPorId(int $id): Beneficio
    {
        $beneficio = $this->beneficioRepository->find($id);

        if (!$beneficio) {
            throw new NotFoundHttpException('Beneficio no encontrado.');
        }

        return $beneficio;
    }
}