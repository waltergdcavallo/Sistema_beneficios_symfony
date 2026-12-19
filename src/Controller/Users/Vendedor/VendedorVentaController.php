<?php

namespace App\Controller\Users\Vendedor;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\VentaService;
use App\Repository\ProductoRepository;
use App\Repository\VentaRepository;
use App\Entity\DetalleVenta;
use App\Entity\Usuario;
use App\Service\PdfService;
use App\Form\VentaType;
use App\Entity\Venta;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_VENDEDOR')]
#[Route('/vendedor')]
class VendedorVentaController extends AbstractBaseController
{
    public function __construct(
        private VentaService $ventaService,
        private readonly PaginatorInterface $paginator,
        private ProductoRepository $productoRepository,
    ) {}

    #[Route('/venta/lista', name: 'venta_lista_vendedor')]
    public function ventaListaVendedor(): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $usuarioId = $usuario->getId();

        return $this->render('vendedor/venta/lista.html.twig', [
            'ventas' => $venta=$this->ventaService->obtenerVentasPorUsuario($usuarioId),
        ]);
    }

    #[Route('/venta/crear', name: 'venta_crear_vendedor', methods: ['GET', 'POST'])]
    public function ventaCrearVendedor(Request $request, ProductoRepository $productoRepository): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $productosPermitidos = $productoRepository->findDisponiblesForUsuario($usuario);

        $venta = new Venta();
        $venta->setIdUsuario($usuario);
        $venta->addDetalle(new DetalleVenta());

        $form = $this->createForm(VentaType::class, $venta, [
            'productos' => $productosPermitidos,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->ventaService->crear($venta, $productosPermitidos);

                $this->addFlash('success', 'Venta creada correctamente.');

                return $this->redirectToRoute('venta_lista_vendedor');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('vendedor/venta/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/vendedor/venta/{ventaId}/detalle', name: 'venta_detalle_vendedor', methods: ['GET'])]
    public function ventaDetalleVendedor(int $ventaId): Response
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

    #[Route('/vendedor/venta/{ventaId}/editar', name: 'venta_editar_vendedor', methods: ['GET', 'POST'])]
    public function ventaEditarVendedor(
        Request $request,
        ProductoRepository $productoRepository,
        VentaService $ventaService,
        VentaRepository $ventaRepository,
        Venta $ventaId,
    ): Response {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        $venta = $ventaRepository->find($ventaId);

        if ($venta->getIdUsuario()?->getId() !== $usuario->getId()) {
            throw $this->createAccessDeniedException('No podés editar una venta que no te pertenece.');
        }

        $productosDisponibles = $productoRepository->findDisponiblesForUsuario($usuario);

        $form = $this->createForm(VentaType::class, $venta, [
            'productos' => $productosDisponibles,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $ventaService->editar($venta, $productosDisponibles);
                $this->addFlash('success', 'Venta actualizada correctamente.');

                return $this->redirectToRoute('venta_lista_vendedor');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('vendedor/venta/editar.html.twig', [
            'form' => $form,
            'venta' => $venta,
        ]);
    }

    #[Route('/vendedor/venta/{id}/eliminar', name: 'venta_borrar_vendedor', methods: ['POST'])]
    public function ventaBorrarVendedor(
        Request $request,
        int $id,
        VentaRepository $ventaRepository
    ): Response {
        $token = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('delete', $token)) {
            $this->addFlash('error', 'Token CSRF inválido.');

            return $this->redirectToRoute('venta_lista_vendedor');
        }

        $venta = $ventaRepository->find($id);

        if (!$venta instanceof Venta) {
            throw $this->createNotFoundException('La venta no existe.');
        }

        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();
        if ($usuario instanceof Usuario && $venta->getIdUsuario()?->getId() !== $usuario->getId()) {
            throw $this->createAccessDeniedException('No podés eliminar una venta que no te pertenece.');
        }

        try {
            $this->ventaService->borrar($venta);

            $this->addFlash('success', 'Venta eliminada correctamente.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('venta_lista_vendedor');
    }

    #[Route('/vendedor/reporte/resumen/pdf', name: 'venta_reporte_vendedor', methods: ['GET'])]
    public function reporteResumenPdf(
        VentaService $ventaService,
        PdfService $pdfService
    ): Response {
        $usuario = $this->getUser();
        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        $resumen = $ventaService->construirResumenPdfVendedor($usuario);
        $fechaEmision = new \DateTimeImmutable('now');

        $nombreCompleto = method_exists($usuario, 'getNombreYApellido')
            ? (string) $usuario->getNombreYApellido()
            : trim((string) ($usuario->getNombre() ?? '') . ' ' . (string) ($usuario->getApellido() ?? ''));

        $filename = sprintf('reporte-resumen-vendedor-%d-%s.pdf', $usuario->getId(), $fechaEmision->format('Ymd'));

        return $pdfService->renderPdf(
            'vendedor/venta/resumen.html.twig',
            [
                'vendedor' => $usuario,
                'nombreCompleto' => $nombreCompleto !== '' ? $nombreCompleto : $usuario->getUserIdentifier(),
                'fechaEmision' => $fechaEmision,
                'resumen' => $resumen,
            ],
            $filename,
            download: false
        );
    }
}