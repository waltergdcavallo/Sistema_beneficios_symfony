<?php

namespace App\Controller\Users\Vendedor;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\BeneficioService;
use App\Service\HistorialService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_VENDEDOR')]
#[Route('/vendedor')]
class VendedorBeneficioController extends AbstractBaseController
{
    public function __construct(
        private BeneficioService $beneficioService,
        private HistorialService $historialService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/beneficio/lista', name: 'beneficio_lista_vendedor')]
    public function beneficioListaVendedor(
        Request $request
    ): Response
    {
        $estado="ACTIVO";
        $queryOrItems = $this->beneficioService->obtenerBeneficioPorEstado($estado);
        
        $beneficios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        return $this->render('vendedor/beneficio/lista.html.twig', [
            'beneficios' => $beneficios,
        ]);
    }

    #[Route('/beneficio/detalle/{beneficioId}', name: 'beneficio_detalle_vendedor', methods: ['GET'])]
    public function beneficioDetalleVendedor(int $beneficioId): Response
    {
        $beneficio = $this->beneficioService->obtenerBeneficioPorId($beneficioId);

        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        $yaAnotado = false;
        if ($usuario && $beneficio) {
            $yaAnotado = $this->historialService->estaAnotado($usuario, $beneficio);
        }

        return $this->render('vendedor/beneficio/detalle.html.twig', [
            'beneficio' => $beneficio,
            'yaAnotado' => $yaAnotado,
        ]);
    }
}