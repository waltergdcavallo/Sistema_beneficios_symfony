<?php

namespace App\Service;

use App\Repository\VentaRepository;

class VentaService
{
    public function __construct(
        private VentaRepository $ventaRepository
    ) {}

    public function obtenerVentaPorUsuarioConDetalles(int $usuarioId): array
    {
        return $this->ventaRepository->findByUsuarioWithDetalles($usuarioId);
    }

    public function obtenerVentaPorBeneficio(int $beneficioId): array
    {
        return $this->ventaRepository->findByBeneficioConRelaciones($beneficioId);
    }

    public function obtenerVentaDelDia(?\DateTimeImmutable $fecha = null): array
    {
        return $this->ventaRepository->findVentasDelDia($fecha ?? new \DateTimeImmutable('today'));
    }

    public function obtenerVentaPorId(int $id): Venta
    {
        $venta = $this->ventaRepository->find($id);

        if (!$venta) {
            throw new NotFoundHttpException('Venta no encontrada.');
        }

        return $venta;
    }
}