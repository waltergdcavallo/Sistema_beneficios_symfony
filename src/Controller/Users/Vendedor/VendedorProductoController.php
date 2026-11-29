<?php

namespace App\Users\Vendedor\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\ProductoService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/vendedor')]
#[IsGranted('ROLE_VENDEDOR')]
class VendedorProductoController extends AbstractBaseController
{
    public function __construct(
        private ProductoService $productoService
    ) {}

    #[Route('/producto/{id}/detalle', name: 'producto_detalle_vendedor')]
    public function productoDetalleVendedor(int $productoId): Response
    {
        return $this->render('/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }
}