<?php

namespace App\Users\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\VentaService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminVentaController extends AbstractBaseController
{
    public function __construct(
        private VentaService $ventaService
    ) {}

    #[Route('/venta/lista/{id}', name: 'venta_beneficio_lista_admin')]
    public function ventaBeneficioListaAdmin(int $beneficioId): Response
    {
        return $this->render('/venta/lista.html.twig', [
            'ventas' => $venta=$this->obtenerVentaPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/venta/lista/{id}', name: 'venta_usuario_lista_admin')]
    public function ventaUsuarioListaAdmin(int $usuarioId): Response
    {
        return $this->render('/venta/lista.html.twig', [
            'ventas' => $venta=$this->obtenerVentaPorUsuarioConDetalles($usuarioId),
        ]);
    }
        #[Route('/venta/lista', name: 'venta_lista_admin')]
    public function ventaListaAdmin(string $creador, VentaService $ventaService): Response
    {
        return $this->render('venta/lista.html.twig', [
            'ventas' => $ventaService->obtenerVentaPorCreador($creador),
        ]);
    }


    #[Route('/venta/crear', name: 'venta_crear_admin', methods: ['GET', 'POST'])]
    public function ventaCrearAdmin(Request $request): Response
    {
        $venta = new Venta();
        $form = $this->createForm(VentaType::class, $venta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->ventaService->crear($venta);

                $this->addFlash('success', 'Venta creada correctamente.');

                return $this->redirectToRoute('venta_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('/venta/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}