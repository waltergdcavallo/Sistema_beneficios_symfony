<?php

namespace App\Controller\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\HistorialService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminHistorialController extends AbstractController
{
    public function __construct(
        private HistorialService $historialService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/historiales', name: 'super_admin_historiales', methods: ['GET'])]
    public function historiales(): Response
    {
        return $this->render('super_admin/historiales/listar.html.twig', [
            'historiales' => $this->historialService->obtenerHistoriales(),
        ]);
    }
}