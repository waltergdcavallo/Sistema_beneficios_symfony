<?php

namespace App\Controller\Users\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\ProductoService;
use App\Repository\ProductoRepository;
use App\Repository\BeneficioRepository;
use App\Entity\Usuario;
use App\Entity\Producto;
use App\Form\ProductoType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_ADMINISTRADOR')]
#[Route('/admin')]
class AdminProductoController extends AbstractBaseController
{
    public function __construct(
        private ProductoService $productoService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/producto/lista', name: 'producto_lista_admin')]
    public function productosListaAdmin(
        Request $request
    ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $creador= $usuario->getEmail();
        $queryOrItems=$this->productoService->obtenerProductoPorCreador($creador);

        $productos = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        return $this->render('admin/producto/lista.html.twig', [
            'productos' => $productos,
        ]);
    }

    #[Route('/producto/crear', name: 'producto_crear_admin', methods: ['GET', 'POST'])]
    public function productoCrear(
        Request $request,
        BeneficioRepository $beneficioRepository,
        ProductoRepository $productoRepository
    ): Response {
        $usuario = $this->getUser();
        if (!$usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        $creador = method_exists($usuario, 'getEmail')
            ? (string) $usuario->getEmail()
            : $usuario->getUserIdentifier();

        $beneficiosDisponibles = $beneficioRepository->findDisponiblesSinProductoPorCreador($creador);

        $producto = new Producto();
        $form = $this->createForm(ProductoType::class, $producto, [
            'creador' => $creador,
            'beneficios' => $beneficiosDisponibles,
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $beneficio = $producto->getIdBeneficio();
                if ($beneficio === null || (string) $beneficio->getCreador() !== $creador) {
                    throw new \DomainException('Solo podés asociar el producto a un beneficio creado por vos.');
                }

                if ($productoRepository->findOneBy(['Id_beneficio' => $beneficio]) !== null) {
                    throw new \DomainException('Ese beneficio ya tiene un producto asignado.');
                }

                $this->productoService->crear($producto);

                $this->addFlash('success', 'Producto creado correctamente.');

                return $this->redirectToRoute('producto_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('admin/producto/crear.html.twig', [
            'form' => $form->createView(),
            'sin_beneficios_disponibles' => $beneficiosDisponibles === [],
        ]);
    }
    
    #[Route('/producto/{productoId}/detalle', name: 'producto_detalle_admin')]
    public function productoDetalleAdmin(int $productoId): Response
    {
        return $this->render('admin/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorId($productoId),
        ]);
    }

    #[Route('/beneficio/{id}/detalle', name: 'producto_beneficio_detalle_admin')]
    public function productoBeneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('/producto/detalle.html.twig', [
            'producto' => $producto=$this->productoService->obtenerProductoPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/producto/{id}/editar', name: 'producto_editar_admin', methods: ['GET', 'POST'])]
    public function productoEditar(
        Request $request,
         int $id,
         ProductoRepository $productoRepository
         ): Response
    {
        $producto=$productoRepository->find($id);
        $form = $this->createForm(ProductoType::class, $producto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->productoService->editar($producto);

                $this->addFlash('success', 'Producto actualizado correctamente.');

                return $this->redirectToRoute('producto_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('admin/producto/editar.html.twig', [
            'producto' => $producto,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/producto/{id}/eliminar', name: 'producto_borrar_admin', methods: ['POST'])]
    public function productoBorrarAdmin(
        Request $request,
        int $id,
        ProductoRepository $productoRepository
    ): Response {
        $token = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('delete', $token)) {
            $this->addFlash('error', 'Token CSRF inválido.');

            return $this->redirectToRoute('producto_lista_admin');
        }

        $producto = $productoRepository->find($id);
        if (!$producto) {
            $this->addFlash('error', 'El producto no existe.');

            return $this->redirectToRoute('producto_lista_admin');
        }

        $usuario = $this->getUser();
        if (!$usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        $creadorActual = method_exists($usuario, 'getEmail')
            ? (string) $usuario->getEmail()
            : $usuario->getUserIdentifier();

        $beneficio = $producto->getIdBeneficio();
        if ($beneficio !== null && (string) $beneficio->getCreador() !== $creadorActual) {
            throw $this->createAccessDeniedException('No podés eliminar un producto cuyo beneficio no creaste.');
        }

        try {
            $this->productoService->borrar($producto);

            $this->addFlash('success', 'Producto y ventas asociadas eliminados correctamente.');
        } catch (DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('producto_lista_admin');
    }
}