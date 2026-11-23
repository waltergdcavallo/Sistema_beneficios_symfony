<?php

namespace App\Users\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\UsuarioService;
use Symfony\Component\HttpFoundation\Request;

final class UsuarioPendienteController extends UsuarioController
{
    #[Route('pendiente/usuario/detalle', name: 'usuario_detalle_pendiente')]
    public function usuarioDetallePendiente(): Response
    {
        return $this->render('usuario/detalle.html.twig', [
            'Usuario' => $usuario=$this->usuarioService->obtenerUsuarioPorId($usuarioId),
        ]);
    }
}