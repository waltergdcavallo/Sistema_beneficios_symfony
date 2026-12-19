<?php

namespace App\Controller\Users\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\BeneficioService;
use App\Repository\BeneficioRepository;
use App\Entity\Beneficio;
use App\Entity\Usuario;
use App\Form\BeneficioType;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_ADMINISTRADOR')]
#[Route('/admin')]
class AdminBeneficioController extends AbstractBaseController
{
    public function __construct(
        private BeneficioService $beneficioService,
        private readonly PaginatorInterface $paginator
    ) {}
    
    #[Route('/beneficio/lista', name: 'beneficio_lista_admin')]
    public function beneficioListaAdmin(
        Request $request
    ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $creador= $usuario->getEmail();
        
        $queryOrItems = $this->beneficioService->obtenerBeneficioPorCreador($creador);
        $beneficios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        
        return $this->render('admin/beneficio/lista.html.twig', [
            'beneficios' => $beneficios
        ]);
    }

    #[Route('/beneficio/crear', name: 'beneficio_crear_admin', methods: ['GET', 'POST'])]
    public function beneficioCrearAdmin(
        Request $request,
        SluggerInterface $slugger
    ): Response {
        $usuario = $this->getUser();
        if (!$usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        $creador = method_exists($usuario, 'getEmail')
            ? (string) $usuario->getEmail()
            : $usuario->getUserIdentifier();

        $beneficio = new Beneficio();
        $beneficio->setCreador($creador);

        $form = $this->createForm(BeneficioType::class, $beneficio, [
            'es_edicion' => false,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imagenFile */
            $imagenFile = $form->get('imagen')->getData();

            if ($imagenFile) {
                $originalFilename = pathinfo($imagenFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $imagenFile->guessExtension();

                try {
                    $imagenFile->move(
                        $this->getParameter('beneficios_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'No se pudo subir la imagen: ' . $e->getMessage());

                    return $this->render('admin/beneficio/crear.html.twig', [
                        'form' => $form->createView(),
                    ]);
                }

                $beneficio->setImagen($newFilename);
            }

            $beneficio->setCreador($creador);

            try {
                $this->beneficioService->crear($beneficio);

                $this->addFlash('success', 'Beneficio creado correctamente.');

                return $this->redirectToRoute('beneficio_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('admin/beneficio/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/beneficio/{beneficioId}/editar', name: 'beneficio_editar_admin', methods: ['GET', 'POST'])]
    public function beneficioEditarAdmin(
        Request $request,
        int $beneficioId,
        BeneficioRepository $beneficioRepository,
        SluggerInterface $slugger
    ): Response {
        $beneficio = $beneficioRepository->find($beneficioId);
        if (!$beneficio instanceof Beneficio) {
            throw $this->createNotFoundException('El beneficio no existe.');
        }

        $imagenActual = $beneficio->getImagen();
        $form = $this->createForm(BeneficioType::class, $beneficio, [
            'es_edicion' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $imagenFile */
            $imagenFile = $form->get('Imagen')->getData();

            if ($imagenFile) {
                $originalFilename = pathinfo($imagenFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $filename = "uploads/beneficios/" . $safeFilename . '-' . uniqid() . '.' . $imagenFile->guessExtension();

                try {
                    $imagenFile->move(
                        $this->getParameter('beneficios_directory'),
                        $filename
                    );

                    $beneficio->setImagen($filename);

                    if (
                        $imagenActual
                        && !str_starts_with($imagenActual, 'images/')
                        && $imagenActual !== $filename
                    ) {
                        $rutaAnterior = rtrim((string) $this->getParameter('beneficios_directory'), '/\\')
                            . DIRECTORY_SEPARATOR
                            . basename($imagenActual);
                        if (is_file($rutaAnterior)) {
                            @unlink($rutaAnterior);
                        }
                    }
                } catch (FileException $e) {
                    $this->addFlash('error', 'No se pudo subir la nueva imagen: ' . $e->getMessage());

                    return $this->render('admin/beneficio/editar.html.twig', [
                        'form' => $form->createView(),
                        'beneficio' => $beneficio,
                    ]);
                }
            } else {
                $beneficio->setImagen($imagenActual);
            }

            try {
                $this->beneficioService->editar($beneficio);

                $this->addFlash('success', 'Beneficio actualizado correctamente.');

                return $this->redirectToRoute('beneficio_lista_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('admin/beneficio/editar.html.twig', [
            'beneficio' => $beneficio,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/beneficio/detalle/{beneficioId}', 'beneficio_detalle_admin')]
    public function beneficioDetalleAdmin(int $beneficioId): Response
    {
        return $this->render('admin/beneficio/detalle.html.twig', [
            'beneficio' => $beneficio=$this->beneficioService->obtenerBeneficioPorId($beneficioId),
        ]);
    }

    #[Route('/beneficio/{id}/eliminar', name: 'beneficio_borrar_admin', methods: ['POST'])]
    public function beneficioBorrarAdmin(
        Request $request,
        int $id,
        BeneficioRepository $beneficioRepository
    ): Response {
        $token = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('delete', $token)) {
            $this->addFlash('error', 'CSRF inválido en beneficioBorrarAdmin.');
            return $this->redirectToRoute('beneficio_lista_admin');
        }

        $beneficio = $beneficioRepository->find($id);
        if (!$beneficio) {
            $this->addFlash('error', 'El beneficio no existe.');

            return $this->redirectToRoute('beneficio_lista_admin');
        }

        $usuario = $this->getUser();
        if (!$usuario) {
            throw $this->createAccessDeniedException('Tenés que iniciar sesión.');
        }

        $imagenAnterior = $beneficio->getImagen();

        try {
            $this->beneficioService->borrar($beneficio);

            if (
                $imagenAnterior
                && !str_starts_with($imagenAnterior, 'images/')
            ) {
                $rutaArchivo = rtrim((string) $this->getParameter('beneficios_directory'), '/\\')
                    . DIRECTORY_SEPARATOR
                    . basename($imagenAnterior);
                if (is_file($rutaArchivo)) {
                    @unlink($rutaArchivo);
                }
            }

            $this->addFlash('success', 'Beneficio eliminado correctamente.');
        } catch (DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('beneficio_lista_admin');
    }

}