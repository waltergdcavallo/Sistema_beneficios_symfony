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

    #[Route('/vendedor/venta/crear', name: 'venta_crear', methods: ['GET', 'POST'])]
    public function crear(Request $request): Response
    {
        $venta = new Venta();
        $form = $this->createForm(VentaType::class, $venta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->ventaService->crear($venta);

                $this->addFlash('success', 'Venta creado correctamente.');

                return $this->redirectToRoute('venta/lista');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('venta/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
