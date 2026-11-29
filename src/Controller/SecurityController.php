<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_post_login');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout', methods: ['GET'])]
    public function logout(): never
    {
        throw new \LogicException('Este método es interceptado por el firewall de Symfony.');
    }

    #[Route('/post-login', name: 'app_post_login', methods: ['GET'])]
    public function postLogin(): Response
    {
        if ($this->isGranted('ROLE_SUPER_ADMIN')) {
            return $this->redirectToRoute('super_admin_inicio');
        }
    
        if ($this->isGranted('ROLE_ADMINISTRADOR')) {
            return $this->redirectToRoute('admin_inicio');
        }
    
        if ($this->isGranted('ROLE_VENDEDOR')) {
            return $this->redirectToRoute('vendedor_inicio');
        }
    
        if ($this->isGranted('ROLE_PENDIENTE')) {
            return $this->redirectToRoute('pendiente_inicio');
        }
    
        return $this->redirectToRoute('app_login');
    }
}