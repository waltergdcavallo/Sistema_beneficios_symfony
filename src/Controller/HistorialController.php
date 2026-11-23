<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\HistorialService;
use Symfony\Component\HttpFoundation\Request;

final class HistorialController extends AbstractController
{
    public function __construct(
        private HistorialService $historialService
    ) {}

    #[Route('/admin/historial/lista/{id}', name: 'historial_lista_beneficio_admin')]
    public function historialListaBeneficioAdmin(int $beneficioId): Response
    {
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/admin/historial/lista/{id}', name: 'historial_lista_usuario_admin')]
    public function historialListaUsuarioAdmin(int $usuarioId): Response
    {
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }

    #[Route('/vendedor/historial/lista/{id}', name: 'historial_lista_vendedor')]
    public function historialListaVendedor(int $usuarioId): Response
    {
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }


}
