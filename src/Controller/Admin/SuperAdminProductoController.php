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

    #[Route('/productos/listar', name: 'super_admin_productos', methods: ['GET'])]
    public function productos(): Response
    {
        return $this->render('super_admin/producto/listar.html.twig', [
            'productos' => $this->productoService->obtenerProductos(),
        ]);
    }
}