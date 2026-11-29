<?php

namespace App\Users\Admin\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMINISTRADOR')]
class AdminUsuarioController extends AbstractBaseController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

    #[Route('/usuario/editar', name: 'usuario_editar_admin', methods: ['GET', 'POST'])]
    public function editar(Request $request): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('inicio');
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

    #[Route('/usuario/detalle', name: 'usuario_beneficio_detalle_admin')]
    public function usuarioDetalleAdmin(): Response
    {
        return $this->render('/usuario/detalle.html.twig', [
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
}