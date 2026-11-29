<?php

namespace App\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\HistorialService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
class SuperAdminHistorialController extends AbstractController
{
    public function __construct(
        private HistorialService $historialService
    ) {}

    #[Route('/historiales', name: 'super_admin_historiales', methods: ['GET'])]
    public function historiales(): Response
    {
        return $this->render('super_admin/historiales/listar.html.twig', [
            'historiales' => $this->historialService->obtenerHistoriales(),
        ]);
    }
}