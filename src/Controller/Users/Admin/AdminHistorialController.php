<?php

namespace App\Controller\Users\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\HistorialService;
use App\Entity\Usuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_ADMINISTRADOR')]
#[Route('/admin')]
class AdminHistorialController extends AbstractBaseController
{
    public function __construct(
        private HistorialService $historialService,
        private readonly PaginatorInterface $paginator
    ) {}
    
    #[Route('/historial/lista/{beneficioId}', name: 'historial_lista_beneficio_admin')]
    public function historialListaBeneficioAdmin(
        int $beneficioId,
        Request $request
    ): Response
    {
        $queryOrItems = $this->historialService->obtenerHistorialPorBeneficio($beneficioId);
        $historiales = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('admin/historial/lista.html.twig', [
            'historiales' => $historiales,
        ]);
    }

    #[Route('/historial/lista/', name: 'historial_lista_admin')]
    public function historialListaAdmin(
        Request $request
    ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $creador= $usuario->getEmail();

        $queryOrItems = $this->historialService->obtenerHistorialPorCreador($creador);
        $historiales = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('admin/historial/lista.html.twig', [
            'historiales' => $historiales
        ]);
    }

    #[Route('/historial/lista/{usuarioId}', name: 'historial_lista_usuario_admin')]
    public function historialListaUsuarioAdmin(int $usuarioId): Response
    {
        $queryOrItems = $this->historialService->obtenerHistorialPorUsuario($usuarioId);
        $historiales = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        return $this->render('/historial/lista.html.twig', [
            'historial' => $historiales,
        ]);
    }
}