<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\UsuarioService;
use App\Enum\UserRole;
use App\Entity\Usuario;
use App\Form\RegisterType;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class UsuarioController extends AbstractController
{
    public function __construct(
        protected UsuarioService $usuarioService
    ) {}

    #[Route('/usuario/crear', name: 'usuario_crear', methods: ['GET', 'POST'])]
    public function crear(Request $request, SluggerInterface $slugger): Response
    {
        if ($this->getUser() !== null) {
            return $this->redirectToRoute('app_default');
        }
        $usuario = new Usuario();
        $form = $this->createForm(RegisterType::class, $usuario);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $fotoDefault = 'images/default/pendiente/avatar-pendiente.png';
            $nombreFoto = $fotoDefault;
            
            /** @var UploadedFile|null $fotoFile */
            $fotoFile = $form->get('Foto')->getData();
            
            if ($fotoFile) {
                $originalFilename = pathinfo($fotoFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = "uploads/foto/" .$safeFilename . '-' . uniqid() . '.' . $fotoFile->guessExtension();
            
                try {
                    $fotoFile->move(
                        $this->getParameter('fotos_directory'),
                        $newFilename
                    );
                    $nombreFoto = $newFilename;
                } catch (FileException $e) {
                    $this->addFlash('error', 'No se pudo subir la foto de perfil: ' . $e->getMessage());
            
                    return $this->render('usuario/crear.html.twig', [
                        'form' => $form->createView(),
                    ]);
                }
            }
            
            $plainPassword = (string) $form->get('plainPassword')->getData();
            
            try {
                $usuario->setFoto($nombreFoto);
                $this->usuarioService->crear($usuario, $plainPassword);
            
                $this->addFlash('success', 'Usuario registrado correctamente.');
            
                return $this->redirectToRoute('app_login');
            } catch (\DomainException $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('usuario/crear.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}