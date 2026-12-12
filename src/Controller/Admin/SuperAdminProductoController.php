<?php

namespace App\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\UsuarioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
class SuperAdminProductoController extends AbstractController
{
    public function __construct(
        private ProductoService $productoService
    ) {}

    #[Route('/producto/listar', name: 'producto_lista_super_admin', methods: ['GET'])]
    public function productoListaSuperAdmin(): Response
    {
        return $this->render('super_admin/producto/listar.html.twig', [
            'productos' => $this->productoService->obtenerProductos(),
        ]);
    }

    #[Route('/producto/{id}/detalle', name: 'producto_detalle_super_admin')]
    public function productoDetalleSuperAdmin(int $productoId): Response
    {
        return $this->render('/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }
}