<?php

namespace App\Controller\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\VentaService;
use App\Repository\VentaRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminVentaController extends AbstractController
{

    public function __construct(
        private VentaService $ventaService,
        private VentaRepository $ventaRepository,
        private readonly PaginatorInterface $paginator,
    ) {}

    #[Route('/venta/lista', name: 'venta_lista_super_admin')]
    public function ventaListaSuperAdmin(
        Request $request
    ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario) {
            throw $this->createAccessDeniedException();
        }

        $queryOrItems = $this->ventaRepository->findAll();

        $venta = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('super-admin/venta/lista.html.twig', [
            'ventas' => $venta,
        ]);
    }

    #[Route('/super-admin/venta/{ventaId}/detalle', name: 'venta_detalle_super_admin', methods: ['GET'])]
    public function ventaDetalleSuperAdmin(int $ventaId): Response
    {
        $resultado = $this->ventaService->obtenerVentaConDetalle($ventaId);

        if (!$resultado) {
            throw $this->createNotFoundException('La venta solicitada no existe.');
        }

        $venta = is_array($resultado) ? ($resultado['venta'] ?? $resultado[0] ?? null) : $resultado;

        if (!$venta) {
            throw $this->createNotFoundException('La venta solicitada no existe.');
        }

        return $this->render('vendedor/venta/detalle.html.twig', [
            'venta' => $venta,
            'detalleVentaConRelaciones' => $resultado,
        ]);
    }

}