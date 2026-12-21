<?php

namespace App\Controller\Users\Vendedor;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use App\Entity\Usuario;
use App\Form\UsuarioType;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Filesystem\Filesystem;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_VENDEDOR')]
#[Route('/vendedor')]
class VendedorUsuarioController extends AbstractBaseController
{
    public function __construct(
        protected UsuarioService $usuarioService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/inicio', name: 'inicio_vendedor')]
    public function inicio(): Response
    {
        return $this->render('vendedor/inicio.html.twig');
    }

    #[Route('/usuario/detalle', name: 'usuario_detalle_vendedor')]
    public function usuarioDetalleVendedor(int $usuarioId): Response
    {
        return $this->render('/usuario/detalle.html.twig', [
            'usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorId($usuarioId),
        ]);
    }

    #[Route('/usuario/editar', name: 'usuario_editar_vendedor', methods: ['GET', 'POST'])]
    public function usuarioEditarVendedor(Request $request, SluggerInterface $slugger): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $fotoActual = $usuario->getFoto();

        $form = $this->createForm(UsuarioType::class, $usuario, [
            'es_edicion' => true,
            'mostrar_rol' => false,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile|null $fotoFile */
            $fotoFile = $form->has('Foto') ? $form->get('Foto')->getData() : null;

            if ($fotoFile) {
                $originalFilename = pathinfo($fotoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $filename = $safeFilename . '-' . uniqid() . '.' . $fotoFile->guessExtension();

                try {
                    $fotoFile->move(
                        $this->getParameter('fotos_directory'),
                        $filename
                    );
                    $usuario->setFoto('uploads/foto/' . $filename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'No se pudo subir la nueva foto: ' . $e->getMessage());

                    return $this->render('vendedor/usuario/editar.html.twig', [
                        'form' => $form->createView(),
                        'usuario' => $usuario,
                    ]);
                }
                
            } else {
                $usuario->setFoto($fotoActual);
            }

            $plainPassword = $form->has('plainPassword') ? $form->get('plainPassword')->getData() : null;
            $passwordLimpia = is_string($plainPassword) && trim($plainPassword) !== ''
                ? $plainPassword
                : null;

            try {
                $this->usuarioService->editar($usuario, $passwordLimpia);

                $this->addFlash('success', 'Usuario actualizado correctamente.');

                return $this->redirectToRoute('perfil_vendedor');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('vendedor/usuario/editar.html.twig', [
            'form' => $form->createView(),
            'usuario' => $usuario,
        ]);
    }

    #[Route('/detalle', name: 'perfil_vendedor')]
    public function perfilVendedor(): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('vendedor/usuario/detalle.html.twig', [
            'usuario' => $usuario,
        ]);
    }

    private const FOTO_POR_DEFECTO = 'images/default/vendedor/avatar-vendedor.png';

    #[Route('/usuario/editar/foto-default', name: 'usuario_borrar_foto_vendedor', methods: ['POST'])]
    public function usuarioBorrarFotoVendedor(Request $request, Filesystem $filesystem): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        if (!$this->isCsrfTokenValid('foto_defecto_' . $usuario->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Token CSRF inválido.');
        }

        $fotoActual = $usuario->getFoto();

        if ($fotoActual && $fotoActual !== self::FOTO_POR_DEFECTO) {
            $rutaAbsoluta = $this->getParameter('kernel.project_dir') . '/public/' . ltrim($fotoActual, '/');

            if ($filesystem->exists($rutaAbsoluta)) {
                $filesystem->remove($rutaAbsoluta);
            }
        }

        $usuario->setFoto(self::FOTO_POR_DEFECTO);
        $this->usuarioService->editar($usuario);

        $this->addFlash('success', 'Se restableció la foto por defecto.');

        return $this->redirectToRoute('perfil_vendedor');
    }

    #[Route('/vendedor/administradores', name: 'usuario_admin_lista_vendedor', methods: ['GET'])]
    public function usuarioAdminListaVendedor(UsuarioService $usuarioService, Request $request): Response
    {
        /** @var Usuario|null $vendedor */
        $vendedor = $this->getUser();

        if (!$vendedor instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        $queryOrItems = $usuarioService->obtenerAdministradoresCreadores();
        
        $usuarios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('vendedor/usuario/lista.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }
}