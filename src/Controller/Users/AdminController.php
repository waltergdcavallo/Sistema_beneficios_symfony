<?php

namespace App\Users\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\UsuarioService;
use Symfony\Component\HttpFoundation\Request;

final class UsuarioAdminController extends UsuarioController
{
    #[Route('admin/usuario/detalle', name: 'usuario_beneficio_lista_admin')]
    public function usuarioDetalleAdmin(): Response
    {
        return $this->render('usuario/detalle.html.twig', [
            'Usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorId($usuarioId),
        ]);
    }

    #[Route('/admin/beneficio/crear', name: 'beneficio_crear', methods: ['GET', 'POST'])]
    public function crear(Request $request): Response
    {
        $beneficio = new Beneficio();
        $form = $this->createForm(BeneficioType::class, $beneficio);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->beneficioService->crear($beneficio);

                $this->addFlash('success', 'Beneficio creado correctamente.');

                return $this->redirectToRoute('admin/beneficio/listar');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('beneficio/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/admin/beneficio/editar', name: 'beneficio_editar', methods: ['GET', 'POST'])]
    public function editar(Request $request): Response
    {
        $beneficio = new Beneficio();
        $form = $this->createForm(BeneficioType::class, $beneficio, [
            'es_edicion' => true,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            try {
                $this->beneficioService->editar($beneficio);

                $this->addFlash('success', 'Beneficio actualizado correctamente.');

                return $this->redirectToRoute('beneficio_lista');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('beneficio/lista.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}