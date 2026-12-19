<?php

namespace App\Controller\Users\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\VentaService;
use App\Entity\Usuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Venta;
use App\Form\VentaType;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_ADMINISTRADOR')]
#[Route('/admin')]
class AdminVentaController extends AbstractBaseController
{
    public function __construct(
        private VentaService $ventaService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/venta/lista/{beneficioId}', name: 'venta_beneficio_lista_admin')]
    public function ventaBeneficioListaAdmin(int $beneficioId): Response
    {
        return $this->render('/venta/lista.html.twig', [
            'ventas' => $venta=$this->obtenerVentaPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/venta/lista/{usuarioId}', name: 'venta_usuario_lista_admin')]
    public function ventaUsuarioListaAdmin(int $usuarioId): Response
    {
        return $this->render('/venta/lista.html.twig', [
            'ventas' => $venta=$this->obtenerVentaPorUsuario($usuarioId),
        ]);
    }

    #[Route('/venta/lista', name: 'venta_lista_admin')]
    public function ventaListaAdmin(
        Request $request
    ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $creador= $usuario->getEmail();
        
        $queryOrItems = $this->ventaService->obtenerVentaPorCreador($creador);
        $ventas = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('admin/venta/lista.html.twig', [
            'ventas' => $ventas,
        ]);
    }

    #[Route('/venta/crear', name: 'venta_crear_admin', methods: ['GET', 'POST'])]
    public function ventaCrearAdmin(Request $request): Response
    {
        $venta = new Venta();
        $form = $this->createForm(VentaType::class, $venta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->ventaService->crear($venta);

                $this->addFlash('success', 'Venta creada correctamente.');

                return $this->redirectToRoute('venta_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('/venta/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/venta/{ventaId}/detalle', name: 'venta_detalle_admin', methods: ['GET'])]
    public function detalle(int $ventaId): Response
    {
        $resultado = $this->ventaService->obtenerVentaConDetalle($ventaId);

        if (!$resultado) {
            throw $this->createNotFoundException('La venta solicitada no existe.');
        }

        $venta = is_array($resultado) ? ($resultado['venta'] ?? $resultado[0] ?? null) : $resultado;

        if (!$venta) {
            throw $this->createNotFoundException('La venta solicitada no existe.');
        }

        return $this->render('admin/venta/detalle.html.twig', [
            'venta' => $venta,
            'detalleVentaConRelaciones' => $resultado,
        ]);
    }
}