<?php

namespace App\Service;

use App\Entity\Venta;
use App\Repository\VentaRepository;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Producto;
use App\Entity\Usuario;
use App\Service\PdfService;

class VentaService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private VentaRepository $ventaRepository
    ) {}

    public function obtenerVentasPorUsuario(int $usuarioId): array
    {
        return $this->ventaRepository->findVentasByUsuario($usuarioId);
    }

    public function obtenerVentaConDetalle(int $ventaId): ?Venta
    {
        return $this->ventaRepository->findVentaWithDetalle($ventaId);
    }

     public function obtenerVentaPorCreador(string $creador): array
    {
        return $this->ventaRepository->findVentaByCreador($creador);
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

    public function crear(Venta $venta, array $productosPermitidos = []): Venta
    {
        $this->validarParaCrear($venta, $productosPermitidos);

        return $this->entityManager->wrapInTransaction(function () use ($venta): Venta {
            foreach ($venta->getDetalle() as $detalle) {
                $detalle->setIdVenta($venta);
                $this->entityManager->persist($detalle);
            }

            $this->entityManager->persist($venta);
            $this->entityManager->flush();

            return $venta;
        });
    }

    private function validarParaCrear(Venta $venta, array $productosPermitidos): void
    {
        if ($venta->getIdUsuario() === null) {
            throw new \DomainException('La venta debe tener un usuario asignado.');
        }

        if ($venta->getDetalle()->isEmpty()) {
            throw new \DomainException('Agregá al menos un producto al detalle.');
        }

        $idsPermitidos = array_map(
            static fn (Producto $p): ?int => $p->getId(),
            $productosPermitidos
        );

        foreach ($venta->getDetalle() as $detalle) {
            $producto = $detalle->getIdProducto();
            if ($producto === null || !in_array($producto->getId(), $idsPermitidos, true)) {
                throw new \DomainException('Seleccionaste un producto que no pertenece a un beneficio en el que estás anotado.');
            }
        }
    }

    public function editar(Venta $venta): Venta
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
            foreach ($venta->getDetalle() as $detalle) {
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


    /**
     * @return array{
     *     ventas: Venta[],
     *     totalVentas: int,
     *     totalProductosVendidos: int,
     *     montoTotal: float,
     *     montoRendido: float,
     *     montoPendiente: float,
     *     filas: array<int, array{
     *         venta: Venta,
     *         cantidadProductos: int,
     *         montoVenta: float,
     *         montoRendido: float,
     *         montoPendiente: float,
     *         estadoRendicion: string,
     *     }>
     * }
     */
    public function construirResumenPdfVendedor(Usuario $vendedor): array
    {
        $ventas = $this->ventaRepository->findBy(
            ['Id_usuario' => $vendedor],
            ['Fecha_venta' => 'DESC', 'id' => 'DESC']
        );

        $filas = [];
        $totalProductosVendidos = 0;
        $montoTotal = 0.0;
        $montoRendido = 0.0;
        $montoPendiente = 0.0;

        foreach ($ventas as $venta) {
            $detalles = $venta->getDetalle();
            $cantidadDetalle = $detalles->count();
            $cantidadProductos = $cantidadDetalle > 0
                ? $cantidadDetalle
                : (int) ($venta->getCantidad() ?? 0);

            $montoVenta = (float) ($venta->getMonto() ?? 0);

            // Si hay detalles, prorrateamos o marcamos según Pagado/Entregado;
            // si todos están pagados y entregados, se considera rendido al 100%.
            $todosRendidos = false;
            $algunoRendido = false;

            if ($cantidadDetalle > 0) {
                $rendidosCount = 0;
                /** @var DetalleVenta $detalle */
                foreach ($detalles as $detalle) {
                    if ($detalle->isPagado() && $detalle->isEntregado()) {
                        $rendidosCount++;
                    }
                }
                $proporcion = $rendidosCount / $cantidadDetalle;
                $rendidoVenta = round($montoVenta * $proporcion, 2);
                $todosRendidos = $rendidosCount === $cantidadDetalle;
                $algunoRendido = $rendidosCount > 0;
            } else {
                $rendidoVenta = 0.0;
            }

            $pendienteVenta = max(0.0, round($montoVenta - $rendidoVenta, 2));

            $estadoRendicion = match (true) {
                $todosRendidos && $montoVenta > 0 => 'Rendido / Entregado',
                $algunoRendido => 'Parcial',
                default => 'Pendiente',
            };

            $filas[] = [
                'venta' => $venta,
                'cantidadProductos' => $cantidadProductos,
                'montoVenta' => $montoVenta,
                'montoRendido' => $rendidoVenta,
                'montoPendiente' => $pendienteVenta,
                'estadoRendicion' => $estadoRendicion,
            ];

            $totalProductosVendidos += $cantidadProductos;
            $montoTotal += $montoVenta;
            $montoRendido += $rendidoVenta;
            $montoPendiente += $pendienteVenta;
        }

        return [
            'ventas' => $ventas,
            'totalVentas' => count($ventas),
            'totalProductosVendidos' => $totalProductosVendidos,
            'montoTotal' => round($montoTotal, 2),
            'montoRendido' => round($montoRendido, 2),
            'montoPendiente' => round($montoPendiente, 2),
            'filas' => $filas,
        ];
    }
}