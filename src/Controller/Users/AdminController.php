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
}