<?php

namespace App\Controller;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\BeneficioService;
use Symfony\Component\HttpFoundation\Request;

final class DefaultController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/', name: 'app_default')]
    public function index(
        Request $request
    ): Response
    {
        $estado = 'ACTIVO';
        $queryOrItems = $this->beneficioService->obtenerBeneficioPorEstado($estado);

        $beneficios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        return $this->render('default/index.html.twig', [
            'beneficios' => $beneficios,
        ]);
    }
    #[Route('/info', name: 'info_default')]
    public function info_default(): Response
    {
        return $this->render('default/info.html.twig');
    }
}
