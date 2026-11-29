<?php

namespace App\Users\Vendedor\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\HistorialService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/vendedor')]
#[IsGranted('ROLE_VENDEDOR')]
class VendedorHistorialController extends AbstractBaseController
{
    public function __construct(
        private HistorialService $historialService
    ) {}

    #[Route('/historial/lista/{id}', name: 'historial_lista_vendedor')]
    public function historialListaVendedor(int $usuarioId): Response
    {
        return $this->render('/historial/lista.html.twig', [
            'historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }
}