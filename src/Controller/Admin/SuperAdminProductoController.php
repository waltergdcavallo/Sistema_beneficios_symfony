<?php

namespace App\Controller\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\ProductoService;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminProductoController extends AbstractController
{
    public function __construct(
        private ProductoService $productoService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/producto/lista', name: 'producto_lista_super_admin')]
    public function productoListaSuperAdmin(
        Request $request
    ): Response
    {

        $queryOrItems = $this->productoService->obtenerProductos();

        $productos = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('super-admin/producto/lista.html.twig', [
            'productos' => $productos,
        ]);
    }

    #[Route('/producto/detalle/{productoId}', name: 'producto_detalle_super_admin')]
    public function productoDetalleSuperAdmin(int $productoId): Response
    {
        return $this->render('super-admin/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }
}