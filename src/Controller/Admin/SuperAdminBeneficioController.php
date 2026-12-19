<?php

namespace App\Controller\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\BeneficioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\Request;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminBeneficioController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/beneficio/lista', name: 'beneficio_lista_super_admin', methods: ['GET'])]
    public function beneficioListaSuperAdmin(
        Request $request
    ): Response
    {

        $queryOrItems = $this->beneficioService->obtenerBeneficios();

        $beneficios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('super-admin/beneficio/lista.html.twig', [
            'beneficios' => $beneficios,
        ]);
    }

    #[Route('/beneficio/detalle/{beneficioId}', 'beneficio_detalle_super_admin')]
    public function beneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('super-admin/beneficio/detalle.html.twig', [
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