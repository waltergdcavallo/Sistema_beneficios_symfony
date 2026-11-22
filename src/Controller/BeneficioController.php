<?php

namespace App\Controller;

use App\Service\BeneficioService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\FrameworkBundle\Controller\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;

final class BeneficioController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService,
        private Request $request,
        private EntityManagerInterface $em
    ) {}

    #[Route('vendedor/beneficio/lista', name: 'beneficio_lista_vendedor')]
    public function beneficioListaVendedor(): Response
    {
        $estado=null;       //cambiar
        return $this->render('beneficio/lista.html.twig', [
            'Beneficios' => $beneficios=$this->beneficioService->obtenerBeneficiosPorEstado($estado),
        ]);
    }

    #[Route('admin/beneficio/lista', name: 'beneficio_lista_admin')]
    public function beneficioListaAdmin(): Response
    {
        $creador=null;      //cambiar
        return $this->render('admin/beneficio/lista.html.twig', [
            'Beneficios' => $beneficios=$this->beneficioService->obtenerBeneficioPorCreador($creador),
        ]);
    }

    #[Route('admin/beneficio/detalle/{id}', 'beneficio_detalle_admin')]
    public function beneficioDetalleAdmin(): Response
    {
        $beneficioId = $request->attributes->get('id');
        return $this->render('beneficio/detalle.html.twig', [
            'Beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }

    #[Route('vendedor/beneficio/detalle/{id}', 'beneficio_detalle_vendedor')]
    public function beneficioDetalleVendedor(): Response
    {
        $beneficioId = $request->attributes->get('id');
        return $this->render('beneficio/detalle.html.twig', [
            'Beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }
}
