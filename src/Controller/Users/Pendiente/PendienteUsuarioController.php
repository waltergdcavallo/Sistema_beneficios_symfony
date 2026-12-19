<?php

namespace App\Controller\Users\Pendiente;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Controller\UsuarioController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\UsuarioService;
use App\Entity\Usuario;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
#[IsGranted('ROLE_PENDIENTE')]
#[Route('/pendiente')]
final class PendienteUsuarioController extends UsuarioController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

    #[Route('/inicio', name: 'inicio_pendiente')]
    public function inicio(): Response
    {
        return $this->render('pendiente/inicio.html.twig');
    }

    #[Route('/usuario/detalle', name: 'perfil_pendiente')]
    public function perfilPendiente(): Response
    {
        /** @var Usuario|null $usuario */
        $usuario = $this->getUser();

        if (!$usuario instanceof Usuario) {
            throw $this->createAccessDeniedException();
        }
        return $this->render('pendiente/usuario/detalle.html.twig', [
            'usuario' => $usuario,
        ]);
    }

    #[Route('/usuario/editar', name: 'usuario_editar_pendiente', methods: ['GET', 'POST'])]
    public function editar(Request $request): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('app_default ');
        }
        $usuario = new Usuario();
        $form = $this->createForm(UsuarioType::class, $usuario, [
            'es_edicion' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $plainPassword = $form->get('plainPassword')->getData();

            try {
                $this->usuarioService->editar($usuario, is_string($plainPassword) ? $plainPassword : null);

                $this->addFlash('success', 'Usuario actualizado correctamente.');

                return $this->redirectToRoute('inicio');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }
    }
}