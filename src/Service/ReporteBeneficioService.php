<?php

namespace App\Service;

use App\Entity\Beneficio;
use App\Entity\DetalleVenta;
use App\Entity\Producto;
use App\Entity\Usuario;
use App\Entity\Venta;
use App\Enum\Status;
use App\Repository\BeneficioRepository;

class ReporteBeneficioService
{
    public function __construct(
        private readonly BeneficioRepository $beneficioRepository,
    ) {}

    /**
     * Consulta 1: Beneficios activos del administrador con métricas agregadas.
     *
     * @return array<int, array{
     *     beneficio: Beneficio,
     *     montoTotalRecaudado: float,
     *     cantidadVentas: int,
     *     cantidadProductosVendidos: int
     * }>
     */

    public function obtenerBeneficiosConMetricas(string $creador){

        $beneficios->findBeneficioWithMetricas($creador);

        $resultado = [];
        foreach ($beneficios as $beneficio) {
            $resultado[] = [
                'beneficio' => $beneficio,
                ...$this->calcularMetricasBeneficio($beneficio),
            ];
        }

        return $resultado;
    }

    /**
     * Consulta 2 + Reporte 3: Vendedores de un beneficio activo con rendiciones.
     *
     * @return array<int, array{
     *     vendedor: Usuario,
     *     cantidadVentas: int,
     *     productosVendidos: int,
     *     montoRecaudado: float,
     *     totalRendido: float,
     *     montoPendiente: float
     * }>
     */
    public function obtenerVendedoresPorBeneficio(Beneficio $beneficio): array
    {
        $producto = $beneficio->getProducto();
        if (!$producto instanceof Producto) {
            return [];
        }

        /** @var array<int, array{vendedor: Usuario, ventas: array<int, Venta>, productosVendidos: int, montoRecaudado: float, totalRendido: float, montoPendiente: float}> $porVendedor */
        $porVendedor = [];

        /** @var DetalleVenta $detalle */
        foreach ($producto->getVentas() as $detalle) {
            $venta = $detalle->getIdVenta();
            if (!$venta instanceof Venta || $venta->getId() === null) {
                continue;
            }

            $vendedor = $venta->getIdUsuario();
            if (!$vendedor instanceof Usuario || $vendedor->getId() === null) {
                continue;
            }

            $vendedorId = $vendedor->getId();
            if (!isset($porVendedor[$vendedorId])) {
                $porVendedor[$vendedorId] = [
                    'vendedor' => $vendedor,
                    'ventas' => [],
                    'productosVendidos' => 0,
                    'montoRecaudado' => 0.0,
                    'totalRendido' => 0.0,
                    'montoPendiente' => 0.0,
                ];
            }

            $porVendedor[$vendedorId]['ventas'][$venta->getId()] = $venta;
        }

        $salida = [];
        foreach ($porVendedor as $fila) {
            $productosVendidos = 0;
            $montoRecaudado = 0.0;
            $totalRendido = 0.0;
            $montoPendiente = 0.0;

            foreach ($fila['ventas'] as $venta) {
                $montoVenta = (float) ($venta->getMonto() ?? 0);
                $detalles = $venta->getDetalle();
                $totalDetalles = $detalles->count();

                $cantidadVenta = $totalDetalles > 0
                    ? $totalDetalles
                    : (int) ($venta->getCantidad() ?? 0);

                $rendidoVenta = 0.0;
                if ($totalDetalles > 0) {
                    $rendidos = 0;
                    /** @var DetalleVenta $item */
                    foreach ($detalles as $item) {
                        if ($item->isPagado() && $item->isEntregado()) {
                            $rendidos++;
                        }
                    }
                    $rendidoVenta = round($montoVenta * ($rendidos / $totalDetalles), 2);
                }

                $pendienteVenta = max(0.0, round($montoVenta - $rendidoVenta, 2));

                $productosVendidos += $cantidadVenta;
                $montoRecaudado += $montoVenta;
                $totalRendido += $rendidoVenta;
                $montoPendiente += $pendienteVenta;
            }

            $salida[] = [
                'vendedor' => $fila['vendedor'],
                'cantidadVentas' => count($fila['ventas']),
                'productosVendidos' => $productosVendidos,
                'montoRecaudado' => round($montoRecaudado, 2),
                'totalRendido' => round($totalRendido, 2),
                'montoPendiente' => round($montoPendiente, 2),
            ];
        }

        return $salida;
    }

    /**
     * Reporte 2: Detalle del producto asociado al beneficio.
     *
     * @return array<int, array{
     *     producto: Producto,
     *     stockInicial: int,
     *     cantidadVendida: int,
     *     stockActual: int
     * }>
     */
    public function obtenerDetalleProductosBeneficio(Beneficio $beneficio): array
    {
        $producto = $beneficio->getProducto();
        if (!$producto instanceof Producto) {
            return [];
        }

        $stockInicial = (int) ($producto->getStockInicial() ?? 0);
        $stockActual = (int) ($producto->getStockActual() ?? 0);
        $cantidadVendida = max(0, $stockInicial - $stockActual);

        return [[
            'producto' => $producto,
            'stockInicial' => $stockInicial,
            'cantidadVendida' => $cantidadVendida,
            'stockActual' => $stockActual,
        ]];
    }

    /**
     * @return array{montoTotalRecaudado: float, cantidadVentas: int, cantidadProductosVendidos: int}
     */
    public function calcularMetricasBeneficio(Beneficio $beneficio): array
    {
        $producto = $beneficio->getProducto();
        if (!$producto instanceof Producto) {
            return [
                'montoTotalRecaudado' => 0.0,
                'cantidadVentas' => 0,
                'cantidadProductosVendidos' => 0,
            ];
        }

        /** @var array<int, Venta> $ventasUnicas */
        $ventasUnicas = [];

        /** @var DetalleVenta $detalle */
        foreach ($producto->getVentas() as $detalle) {
            $venta = $detalle->getIdVenta();
            if ($venta instanceof Venta && $venta->getId() !== null) {
                $ventasUnicas[$venta->getId()] = $venta;
            }
        }

        $montoTotal = 0.0;
        $productosVendidos = 0;

        foreach ($ventasUnicas as $venta) {
            $montoTotal += (float) ($venta->getMonto() ?? 0);
            $productosVendidos += $venta->getDetalle()->count() > 0
                ? $venta->getDetalle()->count()
                : (int) ($venta->getCantidad() ?? 0);
        }

        return [
            'montoTotalRecaudado' => round($montoTotal, 2),
            'cantidadVentas' => count($ventasUnicas),
            'cantidadProductosVendidos' => $productosVendidos,
        ];
    }
}
