<?php

namespace App\Controller\Users\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use App\Form\UsuarioType;
use App\Entity\Usuario;
use App\Enum\UserRole;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Filesystem\Filesystem;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_ADMINISTRADOR')]
#[Route('/admin')]
class AdminUsuarioController extends AbstractBaseController
{
    public function __construct(
        protected UsuarioService $usuarioService,
        private readonly PaginatorInterface $paginator
    ) {}

    #[Route('/inicio', name: 'inicio_admin')]
    public function inicio(): Response
    {
        return $this->render('admin/inicio.html.twig');
    }

    #[Route('/usuario/editar', name: 'usuario_editar_admin', methods: ['GET', 'POST'])]
    public function editar(Request $request, SluggerInterface $slugger): Response
    {
        if ($this->getUser() == null) {
            return $this->redirectToRoute('inicio');
        }

        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        $fotoActual = $usuario->getFoto();

        $form = $this->createForm(UsuarioType::class, $usuario, [
            'es_edicion' => true,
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

                    return $this->render('admin/usuario/editar.html.twig', [
                        'form' => $form->createView(),
                        'usuario' => $usuario,
                    ]);
                }
                
            } else {
                $usuario->setFoto($fotoActual);
            }
            
            $plainPassword = $form->get('plainPassword')->getData();

            try {
                $this->usuarioService->editar($usuario, is_string($plainPassword) ? $plainPassword : null);

                $this->addFlash('success', 'Usuario actualizado correctamente.');

                return $this->redirectToRoute('perfil_admin');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }
        return $this->render('admin/usuario/editar.html.twig', [
            'usuarios' => $usuario,
            'form' => $form,
        ]);
    }

    #[Route('/usuario/detalle/{usuarioId}', name: 'usuario_detalle_admin', methods: ['GET'])]
    public function usuarioDetalleAdmin(int $usuarioId): Response
    {
        return $this->render('admin/usuario/detalle.html.twig', [
            'usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorId($usuarioId),
        ]);
    }

    #[Route('/usuario/{id}/lista', name: 'usuario_beneficio_lista_admin')]
    public function usuarioBeneficioListaAdmin(int $beneficioId): Response
    {
        return $this->render('/usuario/lista.html.twig', [
            'usuarios' => $usuario=$this->usuarioService->obtenerUsuarioPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/usuario/detalle', name: 'perfil_admin')]
    public function perfil_admin(): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('admin/usuario/detalle.html.twig', [
            'usuario' => $usuario,
        ]);
    }

    private const FOTO_POR_DEFECTO = 'images/default/admin/avatar-admin.png';

    #[Route('/usuario/editar/foto-default', name: 'usuario_borrar_foto_admin', methods: ['POST'])]
    public function usuarioBorrarFotoAdmin(Request $request, Filesystem $filesystem): Response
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

        return $this->redirectToRoute('perfil_admin');
    }

    #[Route('/usuario/lista/pendientes', name: 'usuario_pendiente_lista_admin', methods: ['GET'])]
    public function usuarioPendienteListaAdmin(Request $request): Response {

        $queryOrItems = $this->usuarioService->obtenerPendientes();

        $usuarios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('admin/usuario/lista.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/{id}/validar-rol', name: 'usuario_validar_rol_admin', methods: ['POST'])]
     public function validarRolAdmin(
         Usuario $usuario,
         Request $request,
         UsuarioService $usuarioService,
     ): Response {
         $token = (string) $request->request->get('_token');
         if (!$this->isCsrfTokenValid('validar_rol_' . $usuario->getId(), $token)) {
             $this->addFlash('error', 'Token de seguridad inválido.');
             return $this->redirectToRoute('usuario_pendiente_lista_admin');
         }
 
         $rolValor = (string) $request->request->get('rol');
         $nuevoRol = UserRole::tryFrom($rolValor);
 
         if ($nuevoRol === null) {
             $this->addFlash('error', 'El rol seleccionado no es válido.');
             return $this->redirectToRoute('usuario_pendiente_lista_admin');
         }
 
         $usuarioService->cambiarRol($usuario, $nuevoRol);
         $this->addFlash('success', sprintf(
             'Se actualizó el rol de %s a %s.',
             $usuario->getNombreYApellido(),
             $nuevoRol->value
         ));
 
         return $this->redirectToRoute('usuario_pendiente_lista_admin');
     }
}