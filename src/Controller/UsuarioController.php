<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class UsuarioController extends AbstractController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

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

                $this->addFlash('success', 'Usuario registrado correctamente.');

                return $this->redirectToRoute('inicio');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('usuario/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
