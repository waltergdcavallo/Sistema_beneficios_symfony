<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\UsuarioService;
use Symfony\Component\HttpFoundation\Request;

class UsuarioController extends AbstractController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

    #[Route('admin/usuario/lista/{id}', name: 'usuario_beneficio_lista_admin')]
    public function usuarioBeneficioListaAdmin(int $beneficioId): Response
    {
        return $this->render('usuario/lista.html.twig', [
            'Usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorBeneficio($beneficioId),
        ]);
    }

    #[Route('/usuario/crear', name: 'usuario_crear', methods: ['GET', 'POST'])]
    public function crear(Request $request): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('inicio');
        }
        $usuario = new Usuario();
        $form = $this->createForm(UsuarioType::class, $usuario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            
            $plainPassword = (string) $form->get('plainPassword')->getData();

            try {
                $this->usuarioService->crear($usuario, $plainPassword);

                $this->addFlash('success', 'Usuario creado correctamente.');

                return $this->redirectToRoute('inicio');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('usuario/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/usuario/editar', name: 'usuario_editar', methods: ['GET', 'POST'])]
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

                return $this->redirectToRoute('usuario_index');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }
    }
}
