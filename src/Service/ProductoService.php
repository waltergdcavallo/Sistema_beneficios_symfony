<?php

namespace App\Service;

use App\Entity\Producto;
use App\Repository\ProductoRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProductoService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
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

    public function crear(Producto $producto): Producto
    {
        $this->validarParaCrear($producto);

        $this->entityManager->persist($producto);
        $this->entityManager->flush();

        return $producto;
    }

    private function validarParaCrear(Producto $producto): void
    {
        $nombre = trim((string) $producto->getNombre());
        if ($nombre === '') {
            throw new \DomainException('El producto debe tener un nombre.');
        }

        if ($this->productoRepository->findOneBy(['Nombre' => $nombre]) !== null) {
            throw new \DomainException('Ya existe un producto con ese nombre.');
        }

        $precio = $producto->getPrecio();
        if ($precio === null) {
            throw new \DomainException('Debés asignar un precio al producto.');
        }
    }

    public function editar(Producto $producto): Producto
    {
        $this->validarParaEditar($producto);

        $this->entityManager->flush();

        return $producto;
    }

    private function validarParaEditar(Producto $producto): void
    {
        //
    }

    public function borrar(Producto $producto): void
    {
        $this->validarParaBorrar($producto);

        $this->entityManager->wrapInTransaction(function () use ($producto): void {
            /** @var array<int, \App\Entity\Venta> $ventasAsociadas */
            $ventasAsociadas = [];

            foreach ($producto->getVentas() as $detalleVenta) {
                $venta = $detalleVenta->getIdVenta();
                if ($venta && $venta->getId() !== null) {
                    $ventasAsociadas[$venta->getId()] = $venta;
                }

                $this->entityManager->remove($detalleVenta);
            }

            $beneficio = $producto->getIdBeneficio();
            if ($beneficio !== null) {
                $beneficio->setProducto(null);
                $producto->setIdBeneficio(null);
            }

            $this->entityManager->flush();

            foreach ($ventasAsociadas as $venta) {
                foreach ($venta->getDetalle() as $otroDetalle) {
                    $this->entityManager->remove($otroDetalle);
                }
                $this->entityManager->remove($venta);
            }

            $this->entityManager->remove($producto);
            $this->entityManager->flush();
        });
    }

    private function validarParaBorrar(Producto $producto): void
    {
        //
    }
}