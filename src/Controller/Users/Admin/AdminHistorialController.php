<?php

namespace App\Users\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\HistorialService;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminHistorialController extends AbstractBaseController
{
    public function __construct(
        private HistorialService $historialService
    ) {}
    
    #[Route('/historial/lista/{id}', name: 'historial_lista_beneficio_admin')]
    public function historialListaBeneficioAdmin(int $beneficioId): Response
    {
        return $this->render('admin/historial/lista.html.twig', [
            'historial' => $historial=$this->historialService->obtenerHistorialPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/historial/lista/{id}', name: 'historial_lista_usuario_admin')]
    public function historialListaUsuarioAdmin(int $usuarioId): Response
    {
        return $this->render('/historial/lista.html.twig', [
            'historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }
}