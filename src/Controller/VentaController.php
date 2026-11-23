<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\VentaService;
use Symfony\Component\HttpFoundation\Request;

final class VentaController extends AbstractController
{
    public function __construct(
        private VentaService $ventaService
    ) {}

    #[Route('/admin/venta/lista/{id}', name: 'venta_beneficio_lista_admin')]
    public function ventaBeneficioListaAdmin(int $beneficioId): Response
    {
        return $this->render('venta/lista.html.twig', [
            'Ventas' => $venta=$this->obtenerVentaPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/admin/venta/lista/{id}', name: 'venta_usuario_lista_admin')]
    public function ventaUsuarioListaAdmin(int $usuarioId): Response
    {
        return $this->render('venta/lista.html.twig', [
            'Ventas' => $venta=$this->obtenerVentaPorUsuarioConDetalles($usuarioId),
        ]);
    }

    #[Route('/vendedor/venta/lista/{id}', name: 'venta_usuario_lista_vendedor')]
    public function ventaUsuarioListaVendedor(int $usuarioId): Response
    {
        return $this->render('venta/lista.html.twig', [
            'Ventas' => $venta=$this->obtenerVentaPorUsuarioConDetalles($usuarioId),
        ]);
    }
}
