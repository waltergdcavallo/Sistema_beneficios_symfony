<?php

namespace App\Admin\AdminController;

use App\Service\HistorialService;
use App\Service\ProductoService;
use App\Service\UsuarioService;
use App\Service\BeneficioService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/super-admin')]
class SuperAdminController extends AbstractController
{
    public function __construct(
        private ProductoService $productoService,
        private UsuarioService $usuarioService,
        private HistorialService $historialService,
        private BeneficioService $beneficioService
    ) {}

    #[Route('/productos', name: 'super_admin_productos', methods: ['GET'])]
    public function productos(): Response
    {
        return $this->render('super_admin/producto/listar.html.twig', [
            'productos' => $this->productoService->obtenerProductos(),
        ]);
    }

    #[Route('/usuarios', name: 'super_admin_usuarios', methods: ['GET'])]
    public function usuarios(): Response
    {
        return $this->render('super_admin/usuario/listar.html.twig', [
            'usuarios' => $this->usuarioService->obtenerUsuarios(),
        ]);
    }

    #[Route('/historiales', name: 'super_admin_historiales', methods: ['GET'])]
    public function historiales(): Response
    {
        return $this->render('super_admin/historiales/listar.html.twig', [
            'historiales' => $this->historialService->obtenerHistoriales(),
        ]);
    }

    #[Route('/beneficios', name: 'super_admin_beneficios', methods: ['GET'])]
    public function beneficios(): Response
    {
        return $this->render('super_admin/beneficios/listar.html.twig', [
            'beneficios' => $this->beneficioService->obtenerBeneficios(),
        ]);
    }
}