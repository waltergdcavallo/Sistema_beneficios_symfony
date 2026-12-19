<?php

namespace App\Service;

use App\Entity\Beneficio;
use App\Enum\Status;
use App\Entity\DetalleVenta;
use App\Entity\Venta;
use App\Repository\BeneficioRepository;
use Doctrine\ORM\EntityManagerInterface;

class BeneficioService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly BeneficioRepository $beneficioRepository
    ) {}

    public function obtenerBeneficios(): array
    {
        return $this->beneficioRepository->findbeneficiosAlfabeticamente();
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
        return $this->beneficioRepository->findByCreador($creador);
    }

    public function obtenerBeneficioPorId(int $beneficioId): Beneficio
    {
        $beneficio = $this->beneficioRepository->find($beneficioId);

        if (!$beneficio) {
            throw new NotFoundHttpException('Beneficio no encontrado.');
        }

        return $beneficio;
    }

    public function crear(Beneficio $beneficio): Beneficio
    {
        $this->validarParaCrear($beneficio);

        if ($beneficio->getImagen() === null || trim($beneficio->getImagen()) === '') {
            $beneficio->setImagen('images/default/beneficio/avatar-beneficio.png');
        }


        $this->entityManager->persist($beneficio);
        $this->entityManager->flush();

        return $beneficio;
    }

    private function validarParaCrear(Beneficio $beneficio): void
    {
        $nombre = trim((string) $beneficio->getNombre());
        if ($nombre === '') {
            throw new \DomainException('El beneficio debe tener un nombre.');
        }

        if ($this->beneficioRepository->findOneBy(['Nombre' => $nombre]) !== null) {
            throw new \DomainException('Ya existe un beneficio con ese nombre.');
        }

        $estado = $beneficio->getEstado();
        if ($estado === null) {
            throw new \DomainException('Debés asignar un estado al beneficio.');
        }

        if ($estado === Status::TERMINADO) {
            throw new \DomainException('No podés crear un beneficio directamente en estado TERMINADO.');
        }
    }

    public function editar(Beneficio $beneficio): Beneficio
    {
        $this->validarParaEditar($beneficio);

        $this->entityManager->flush();

        return $beneficio;
    }

    private function validarParaEditar(Beneficio $beneficio): void
    {
        $estado = $beneficio->getEstado();
        if ($estado === null) {
            throw new \DomainException('Debés asignar un estado al beneficio.');
        }
    }

     public function borrar(Beneficio $beneficio): void
    {
        $this->validarParaBorrar($beneficio);

        $this->entityManager->wrapInTransaction(function () use ($beneficio): void {
            foreach ($beneficio->getHistorial() as $historial) {
                $this->entityManager->remove($historial);
            }

            $producto = $beneficio->getProducto();
            if ($producto !== null) {
                /** @var array<int, Venta> $ventasAfectadas */
                $ventasAfectadas = [];

                /** @var DetalleVenta $detalle */
                foreach ($producto->getVentas() as $detalle) {
                    $venta = $detalle->getIdVenta();
                    if ($venta instanceof Venta) {
                        $ventasAfectadas[$venta->getId()] = $venta;
                        $venta->removeDetalle($detalle);
                    }
                    $this->entityManager->remove($detalle);
                }

                $this->entityManager->flush();

                foreach ($ventasAfectadas as $venta) {
                    if ($venta->getDetalle()->isEmpty()) {
                        $this->entityManager->remove($venta);
                    }
                }

                $beneficio->setProducto(null);
                $this->entityManager->remove($producto);
            }

            $this->entityManager->remove($beneficio);
            $this->entityManager->flush();
        });
    }

    private function validarParaBorrar(Beneficio $beneficio): void
    {
        //
    }

}