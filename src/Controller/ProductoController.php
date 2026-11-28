<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\ProductoService;
use Symfony\Component\HttpFoundation\Request;

final class ProductoController extends AbstractController
{
    public function __construct(
        private ProductoService $productoService
    ) {}

    #[Route('/admin/producto', name: 'productos_lista_admin')]
    public function productosListaAdmin(string $creador): Response
    {
        return $this->render('producto/lista.html.twig', [
            'Productos' => $productos=$this->productoService->obtenerProductoPorCreador($creador),
        ]);
    }

    #[Route('/admin/producto/{id}', name: 'producto_detalle_admin')]
    public function productoDetalleAdmin(int $productoId): Response
    {
        return $this->render('producto/lista.html.twig', [
            'Producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }

    #[Route('/vendedor/producto/{id}', name: 'producto_detalle_vendedor')]
    public function productoDetalleVendedor(int $productoId): Response
    {
        return $this->render('producto/lista.html.twig', [
            'Producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }

    #[Route('/admin/producto/crear', name: 'producto_crear', methods: ['GET', 'POST'])]
    public function crear(Request $request): Response
    {
        $producto = new Producto();
        $form = $this->createForm(ProductoType::class, $producto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->productoService->crear($producto);

                $this->addFlash('success', 'Producto creado correctamente.');

                return $this->redirectToRoute('admin/producto/listar');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('producto/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
