<?php

namespace App\Users\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\ProductoService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminProductoController extends AbstractBaseController
{
    public function __construct(
        private ProductoService $productoService
    ) {}

    #[Route('/producto/lista', name: 'producto_lista_admin')]
    public function productosListaAdmin(string $creador): Response
    {
        return $this->render('/producto/lista.html.twig', [
            'productos' => $productos=$this->productoService->obtenerProductoPorCreador($creador),
        ]);
    }

    #[Route('/producto/crear', name: 'producto_crear_admin', methods: ['GET', 'POST'])]
    public function productoCrear(Request $request): Response
    {
        $producto = new Producto();
        $form = $this->createForm(ProductoType::class, $producto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->productoService->crear($producto);

                $this->addFlash('success', 'Producto creado correctamente.');

                return $this->redirectToRoute('producto_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('/producto/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    
    #[Route('/producto/{id}/detalle', name: 'producto_detalle_admin')]
    public function productoDetalleAdmin(int $productoId): Response
    {
        return $this->render('/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }

    #[Route('/beneficio/{id}/detalle', name: 'producto_beneficio_detalle_admin')]
    public function productoBeneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/producto/{id}/editar', name: 'producto_editar_admin', methods: ['GET', 'POST'])]
    public function productoEditar(Request $request, Producto $producto): Response
    {
        $form = $this->createForm(ProductoType::class, $producto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->productoService->editar($producto);

                $this->addFlash('success', 'Producto actualizado correctamente.');

                return $this->redirectToRoute('producto_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('/producto/editar.html.twig', [
            'producto' => $producto,
            'form' => $form->createView(),
        ]);
    }
}