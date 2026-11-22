<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\HistorialService;
use Symfony\Bundle\FrameworkBundle\Controller\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class HistorialController extends AbstractController
{
    public function __construct(
        private HistorialService $historialService,
        private Request $request,
        private EntityManagerInterface $em
    ) {}

    #[Route('admin/historial/lista', name: 'historial_lista_beneficio_admin')]
    public function Historial_lista_beneficio_admin(): Response
    {
        $beneficioId=null;        //cambiar
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorBeneficio($beneficioId),
        ]);
    }

    #[Route('admin/historial/lista', name: 'historial_lista_usuario_admin')]
    public function Historial_lista_usuario_admin(): Response
    {
        $usuarioId=null;        //cambiar
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }

    #[Route('vendedor/historial/lista', name: 'historial_lista_vendedor')]
    public function Historial_lista_vendedor(): Response
    {
        $usuarioId=null;        //cambiar
        return $this->render('historial/lista.html.twig', [
            'Historial' => $historial=$this->historialService->obtenerHistorialPorUsuario($usuarioId),
        ]);
    }


}
