<?php

namespace App\Service;

use App\Entity\Venta;
use App\Repository\VentaRepository;
use Doctrine\ORM\EntityManagerInterface;

class VentaService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private VentaRepository $ventaRepository
    ) {}

    public function obtenerVentaPorUsuarioConDetalles(int $usuarioId): array
    {
        return $this->ventaRepository->findVentaByUsuarioConDetalles($usuarioId);
    }

     public function obtenerVentaPorCreador(int $creadorId): array
    {
        return $this->ventaRepository->findVentaByCreador($creadorId);
    }

    public function obtenerVentaPorBeneficio(int $beneficioId): array
    {
        return $this->ventaRepository->findVentaByBeneficioConRelaciones($beneficioId);
    }

    public function obtenerVentaDelDia(?\DateTimeImmutable $fecha = null): array
    {
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();

        return $this->ventaRepository->findVentaDelDia($fechaConsulta);
    }

    public function obtenerVentaDelDiaByUsuario(int $usuarioId, ?\DateTimeImmutable $fecha = null): array
    {
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();

        return $this->ventaRepository->findVentaDelDiaByUsuario($usuarioId, $fechaConsulta);
    }

    public function obtenerVentaDelDiaByBeneficio(int $beneficioId, ?\DateTimeImmutable $fecha = null): array
    {
        $fechaConsulta = $fecha ?? new \DateTimeImmutable();
        
        return $this->ventaRepository->findVentaDelDiaByBeneficio($beneficioId, $fechaConsulta);
    }

    public function obtenerVentaPorId(int $ventaId): Venta
    {
        $venta = $this->ventaRepository->find($ventaId);

        if (!$venta) {
            throw new NotFoundHttpException('Venta no encontrada.');
        }

        return $venta;
    }

    public function crear(Venta $venta): Venta
    {
        $this->validarParaCrear($venta);

        return $this->entityManager->wrapInTransaction(function () use ($venta): Venta {
            $this->entityManager->persist($venta);
            $this->entityManager->flush();

            return $venta;

        });
    }

    private function validarParaCrear(Venta $venta): void
    {
        //
    }

    public function editar(Venta $venta,): Venta
    {
        $this->validarParaEditar($venta);

        return $this->entityManager->wrapInTransaction(function () use ($venta): Venta {
            $this->entityManager->flush();

            return $venta;

        });
    }

    private function validarParaEditar(Venta $venta): void
    {
        //
    }

    public function borrar(Venta $venta): void
    {
        $this->validarParaBorrar($venta);

        $this->entityManager->wrapInTransaction(function () use ($venta): void {
            foreach ($venta->getDetalles() as $detalle) {
                $this->entityManager->remove($detalle);
            }
            $this->entityManager->remove($venta);
            $this->entityManager->flush();
        });
    }

    private function validarParaBorrar(Venta $venta): void
    {
        //
    }
}