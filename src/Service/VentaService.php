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
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();

        return $this->ventaRepository->findVentasDelDia($fechaConsulta);
    }

    public function obtenerVentaDelDiaByUsuario(int $usuarioId, ?\DateTimeImmutable $fecha = null): array
    {
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();

        return $this->ventaRepository->findVentasDelDia($usuarioId, $fechaConsulta);
    }

    public function obtenerVentaDelDiaByBeneficio(int $beneficioId, ?\DateTimeImmutable $fecha = null): array
    {
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();
        
        return $this->ventaRepository->findVentasDelDia($beneficioId, $fechaConsulta);
    }

    public function obtenerVentaPorId(int $ventaId): Venta
    {
        $venta = $this->ventaRepository->find($ventaId);

        if (!$venta) {
            throw new NotFoundHttpException('Venta no encontrada.');
        }

        return $venta;
    }
}