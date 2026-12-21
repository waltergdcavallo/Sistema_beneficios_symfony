<?php

namespace App\Controller\Admin;

use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\UsuarioService;
use App\Form\UsuarioType;
use App\Enum\UserRole;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
class SuperAdminUsuarioController extends AbstractController
{
    public function __construct(
        private UsuarioService $usuarioService,
        private readonly PaginatorInterface $paginator,
        private UsuarioRepository $usuarioRepository
    ) {}

    #[Route('/inicio', name: 'inicio_super_admin')]
    public function inicio(): Response
    {
        return $this->render('super-admin/inicio.html.twig');
    }

    #[Route('/usuarios/listar', name: 'usuario_lista_super_admin', methods: ['GET'])]
    public function usuarios(
        Request $request
    ): Response
    {
        $queryOrItems = $this->usuarioService->obtenerUsuarios();

        $usuarios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );
        return $this->render('super-admin/usuario/lista.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

    #[Route('/superadmin/usuario/{id}/eliminar', name: 'usuario_eliminar_super_admin', methods: ['POST'])]
    public function eliminar(Request $request, Usuario $usuario): Response
    {
        $token = (string) $request->request->get('_token');

        if (!$this->isCsrfTokenValid('eliminar_usuario_' . $usuario->getId(), $token)) {
            $this->addFlash('error', 'Token CSRF inválido.');

            return $this->redirectToRoute('inicio');
        }

        try {
            $this->usuarioService->borrar($usuario);

            $this->addFlash('success', 'Usuario eliminado correctamente.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('inicio');
    }

    #[Route('/usuario/detalle/usuario/{usuarioId}', name: 'usuario_detalle_super_admin', methods: ['GET'])]
    public function usuarioDetalleSuperAdmin(
        int $usuarioId,
    ): Response {
        $usuario = $this->usuarioRepository->find($usuarioId);
    
        if (!$usuario instanceof Usuario) {
            throw $this->createNotFoundException('Usuario no encontrado.');
        }
    
        return $this->render('super-admin/usuario/detalle.html.twig', [
            'usuario' => $usuario,
            'es_super' => false,
        ]);
    }


    #[Route('/usuario/detalle/perfil', name: 'perfil_super_admin')]
    public function perfilSuperAdmin(): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('super-admin/usuario/detalle.html.twig', [
            'usuario' => $usuario,
            'es_super' => 1,
        ]);
    }

    #[Route('/usuario/editar/{usuarioId}', name: 'usuario_editar_super_admin', methods: ['GET', 'POST'])]
    public function usuarioEditarSuperAdmin(
        Request $request, 
        SluggerInterface $slugger,
        int $usuarioId
        ): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }

        if ($usuario->getId()!==$usuarioId){
            $usuario=$this->usuarioRepository->find($usuarioId);
        }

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
                $newFilename =$safeFilename . '-' . uniqid() . '.' . $fotoFile->guessExtension();

                try {
                    $fotoFile->move(
                        $this->getParameter('fotos_directory'),
                        $newFilename
                    );
                    $usuario->setFoto('uploads/foto/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'No se pudo subir la nueva foto: ' . $e->getMessage());

                    return $this->render('super-admin/usuario/editar.html.twig', [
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

                return $this->redirectToRoute('usuario_detalle_super_admin', [
                    'usuarioId' => $usuario->getId(),
                    'es_super' => 0,
                ]);
            } catch (DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('super-admin/usuario/editar.html.twig', [
            'form' => $form->createView(),
            'usuario' => $usuario,
        ]);
    }

    private const FOTO_POR_DEFECTO = 'images/default/superadmin/avatar-super-admin.png';

    #[Route('/usuario/editar/foto-default', name: 'usuario_borrar_foto_super_admin', methods: ['POST'])]
    public function usuarioBorrarFotoSuperAdmin(Request $request, Filesystem $filesystem): Response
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

        return $this->redirectToRoute('perfil_super_admin');
    }

    #[Route('/usuario/pendientes', name: 'usuario_pendiente_lista_super_admin', methods: ['GET'])]
    public function usuarioPendienteListaSuperAdmin(Request $request): Response {

        $queryOrItems = $this->usuarioService->obtenerPendientes();

        $usuarios = $this->paginator->paginate(
            $queryOrItems,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('super-admin/usuario/lista.html.twig', [
            'usuarios' => $usuarios,
        ]);
    }

     #[Route('/{id}/validar-rol', name: 'usuario_validar_rol_super_admin', methods: ['POST'])]
     public function validarRolSuperAdmin(
         Usuario $usuario,
         Request $request,
         UsuarioService $usuarioService,
     ): Response {
         $token = (string) $request->request->get('_token');
         if (!$this->isCsrfTokenValid('validar_rol_' . $usuario->getId(), $token)) {
             $this->addFlash('error', 'Token de seguridad inválido.');
             return $this->redirectToRoute('usuario_pendiente_lista_super_admin');
         }
 
         $rolValor = (string) $request->request->get('rol');
         $nuevoRol = UserRole::tryFrom($rolValor);
 
         if ($nuevoRol === null) {
             $this->addFlash('error', 'El rol seleccionado no es válido.');
             return $this->redirectToRoute('usuario_pendiente_lista_super_admin');
         }
 
         $usuarioService->cambiarRol($usuario, $nuevoRol);
         $this->addFlash('success', sprintf(
             'Se actualizó el rol de %s a %s.',
             $usuario->getNombreYApellido(),
             $nuevoRol->value
         ));
 
         return $this->redirectToRoute('usuario_pendiente_lista_super_admin');
     }
}