<?php

namespace App\Controller;

use App\Service\BeneficioService;
use App\Entity\Beneficio;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Form\BeneficioType;

final class BeneficioController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService
    ) {}

    #[Route('vendedor/beneficio/lista', name: 'beneficio_lista_vendedor')]
    public function beneficioListaVendedor(string $estado): Response
    {
        return $this->render('beneficio/lista.html.twig', [
            'Beneficios' => $beneficios=$this->beneficioService->obtenerBeneficiosPorEstado($estado),
        ]);
    }

    #[Route('admin/beneficio/lista', name: 'beneficio_lista_admin')]
    public function beneficioListaAdmin(string $creador): Response
    {
        return $this->render('admin/beneficio/lista.html.twig', [
            'Beneficios' => $beneficios=$this->beneficioService->obtenerBeneficioPorCreador($creador),
        ]);
    }

    #[Route('admin/beneficio/detalle/{id}', 'beneficio_detalle_admin')]
    public function beneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('beneficio/detalle.html.twig', [
            'Beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }

    #[Route('vendedor/beneficio/detalle/{id}', 'beneficio_detalle_vendedor')]
    public function beneficioDetalleVendedor(int $beneficioId): Response
    {
        return $this->render('beneficio/detalle.html.twig', [
            'Beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }
}
