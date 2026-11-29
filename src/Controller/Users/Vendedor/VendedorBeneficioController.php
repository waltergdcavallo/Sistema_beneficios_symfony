<?php

namespace App\Users\Vendedor\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\BeneficioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/vendedor')]
#[IsGranted('ROLE_VENDEDOR')]
class VendedorBeneficioController extends AbstractBaseController
{
    public function __construct(
        private BeneficioService $beneficioService
    ) {}

    #[Route('/beneficio/lista', name: 'beneficio_lista_vendedor')]
    public function beneficioListaVendedor(string $estado): Response
    {
        return $this->render('/beneficio/lista.html.twig', [
            'beneficios' => $beneficios=$this->beneficioService->obtenerBeneficiosPorEstado($estado),
        ]);
    }

    #[Route('/beneficio/detalle/{id}', 'beneficio_detalle_vendedor')]
    public function beneficioDetalleVendedor(int $beneficioId): Response
    {
        return $this->render('/beneficio/detalle.html.twig', [
            'beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }
}