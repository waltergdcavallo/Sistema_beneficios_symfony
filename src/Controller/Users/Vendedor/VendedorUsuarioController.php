<?php

namespace App\Users\Vendedor\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/vendedor')]
#[IsGranted('ROLE_VENDEDOR')]
class VendedorUsuarioController extends AbstractBaseController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

#[Route('/usuario/detalle', name: 'usuario_detalle_vendedor')]
    public function usuarioDetalleVendedor(): Response
    {
        return $this->render('/usuario/detalle.html.twig', [
            'usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorId($usuarioId),
        ]);
    }

    #[Route('/usuario/editar', name: 'usuario_editar_vendedor', methods: ['GET', 'POST'])]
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
}