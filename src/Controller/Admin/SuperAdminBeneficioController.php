<?php

namespace App\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\BeneficioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
class SuperAdminBeneficioController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService,
    ) {}

    #[Route('/beneficio/lista', name: 'beneficio_lista_super_admin', methods: ['GET'])]
    public function beneficioListaSuperAdmin(): Response
    {
        return $this->render('super_admin/beneficios/listar.html.twig', [
            'beneficios' => $this->beneficioService->obtenerBeneficios(),
        ]);
    }

    #[Route('/beneficio/detalle/{id}', 'beneficio_detalle_super_admin')]
    public function beneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('/beneficio/detalle.html.twig', [
            'beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }

    #[Route('/beneficio/{id}/editar', name: 'beneficio_editar_super_admin', methods: ['GET', 'POST'])]
    public function beneficioEditarSuperAdmin(Request $request, Beneficio $beneficio): Response
    {
        $form = $this->createForm(BeneficioType::class, $beneficio);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->beneficioService->editar($beneficio);
    
                $this->addFlash('success', 'Beneficio actualizado correctamente.');
    
                return $this->redirectToRoute('beneficio_lista_super_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }
    
        return $this->render('/beneficio/editar.html.twig', [
            'beneficio' => $beneficio,
            'form' => $form->createView(),
        ]);
    }
}