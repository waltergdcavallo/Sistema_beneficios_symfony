<?php

namespace App\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\UsuarioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/super-admin')]
#[IsGranted('ROLE_SUPER_ADMIN')]
class SuperAdminUsuarioController extends AbstractController
{
    public function __construct(
        private UsuarioService $usuarioService
    ) {}

    #[Route('/usuarios/listar', name: 'super_admin_usuarios', methods: ['GET'])]
    public function usuarios(): Response
    {
        return $this->render('super_admin/usuario/listar.html.twig', [
            'usuarios' => $this->usuarioService->obtenerUsuarios(),
        ]);
    }

    #[Route('/superadmin/usuario/{id}/eliminar', name: 'super_admin_usuario_eliminar', methods: ['POST'])]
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
}