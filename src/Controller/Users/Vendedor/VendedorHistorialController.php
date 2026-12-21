<?php

namespace App\Controller\Users\Vendedor;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\HistorialService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_VENDEDOR')]
#[Route('/vendedor')]
class VendedorHistorialController extends AbstractBaseController
{
    public function __construct(
        private HistorialService $historialService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/historial/lista/', name: 'historial_lista_vendedor')]
    public function historialListaVendedor(Request $request): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();
        
        if (!$usuario) {
            throw $this->createAccessDeniedException();
        }

        $usuarioId=$usuario->getId();
        $queryOrItems = $this->historialService->obtenerHistorialPorUsuario($usuarioId);
        
        $historial = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('vendedor/historial/lista.html.twig', [
            'historiales' => $historial,
        ]);
    }

    #[Route('/beneficio/detalle/{beneficioId}/anotarse', name: 'beneficio_anotarse_vendedor', methods: ['POST'])]
    public function anotarseBeneficio(int $beneficioId, Request $request): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid('anotarse_beneficio_' . $beneficioId, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        try {
            $this->historialService->crear($usuario, $beneficioId);
            $this->addFlash('success', 'Te anotaste en el beneficio correctamente.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('beneficio_detalle_vendedor', ['beneficioId' => $beneficioId]);
    }
}