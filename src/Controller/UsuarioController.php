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
}
