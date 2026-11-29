<?php

namespace App\Users\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\BeneficioService;
use App\Entity\Beneficio;
use App\Form\BeneficioType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminBeneficioController extends AbstractBaseController
{
    public function __construct(
        private BeneficioService $beneficioService,
    ) {}
    
    #[Route('/beneficio/lista', name: 'beneficio_lista_admin')]
    public function beneficioListaAdmin(string $creador): Response
    {
        return $this->render('admin/beneficio/lista.html.twig', [
            'beneficios' => $beneficios=$this->beneficioService->obtenerBeneficioPorCreador($creador),
        ]);
    }

    #[Route('/beneficio/crear', name: 'beneficio_crear_admin', methods: ['GET', 'POST'])]
    public function beneficioCrearAdmin(Request $request): Response
    {
        $beneficio = new Beneficio();
        $form = $this->createForm(BeneficioType::class, $beneficio);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->beneficioService->crear($beneficio);

                $this->addFlash('success', 'Beneficio creado correctamente.');

                return $this->redirectToRoute('beneficio_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('admin/beneficio/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/beneficio/{id}/editar', name: 'beneficio_editar_admin', methods: ['GET', 'POST'])]
    public function beneficioEditarAdmin(Request $request, Beneficio $beneficio): Response
    {
        $form = $this->createForm(BeneficioType::class, $beneficio);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->beneficioService->editar($beneficio);
    
                $this->addFlash('success', 'Beneficio actualizado correctamente.');
    
                return $this->redirectToRoute('beneficio_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }
    
        return $this->render('/beneficio/editar.html.twig', [
            'beneficio' => $beneficio,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/beneficio/detalle/{id}', 'beneficio_detalle_admin')]
    public function beneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('admin/beneficio/detalle.html.twig', [
            'beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }
}