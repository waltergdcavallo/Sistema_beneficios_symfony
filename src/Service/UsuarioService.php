<?php

namespace App\Service;

use App\Entity\Usuario;
use App\Enum\UserRole;
use App\Repository\UsuarioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UsuarioService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private UsuarioRepository $usuarioRepository,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function obtenerUsuarioTopPorVentas(?int $beneficioId = null, int $limit = 1): array
    {
        return $this->usuarioRepository->findTopByVentas($beneficioId, $limit);
    }

    public function obtenerUsuarioPorVenta(int $ventaId): ?Usuario
    {
        return $this->usuarioRepository->findByVenta($ventaId);
    }

    public function obtenerUsuarioPorBeneficio(int $beneficioId): array
    {
        return $this->usuarioRepository->findByBeneficio($beneficioId);
    }

    public function obtenerVendedores(): array
    {
        return $this->usuarioRepository->findVendedores();
    }

    public function obtenerAdministradores(): array
    {
        return $this->usuarioRepository->findAdministradores();
    }

    public function obtenerPendientes(): array
    {
        return $this->usuarioRepository->findPendientes();
    }

    public function obtenerUsuarios(): array
    {
        return $this->usuarioRepository->findUsuariosAlfabeticamente();
    }

    public function obtenerUsuarioPorId(int $usuarioId): Usuario
    {
        $usuario = $this->usuarioRepository->find($usuarioId);

        if (!$usuario) {
            throw new NotFoundHttpException('Usuario no encontrado.');
        }

        return $usuario;
    }

    public function crear(Usuario $usuario, string $plainPassword): Usuario
    {
        $this->validarParaCrear($usuario, $plainPassword);

        $hashedPassword = $this->passwordHasher->hashPassword($usuario, $plainPassword);
        $usuario->setPassword($hashedPassword);

        $usuario->setRoles(UserRole::ROLE_PENDIENTE);

        $this->entityManager->persist($usuario);
        $this->entityManager->flush();

        return $usuario;
    }

    private function validarParaCrear(Usuario $usuario, string $plainPassword): void
    {
        if (trim($plainPassword) === '') {
            throw new \DomainException('La contraseña no puede estar vacía.');
        }

        $nombre = trim((string) $usuario->getNombre());
        if ($nombre === '') {
            throw new \DomainException('Debe tener un nombre.');
        }

        $email = trim((string) $usuario->getEmail());
        if ($email === '') {
            throw new \DomainException('El email es obligatorio.');
        }

        if ($this->usuarioRepository->findOneBy(['Email' => $email]) !== null) {
            throw new \DomainException('Ya existe ese email.');
        }
    }

    public function editar(Usuario $usuario, ?string $plainPassword = null): Usuario
    {
        $this->validarParaEditar($usuario, $plainPassword);

        if ($plainPassword !== null && trim($plainPassword) !== '') {
            $hashedPassword = $this->passwordHasher->hashPassword($usuario, $plainPassword);
            $usuario->setPassword($hashedPassword);
        }

        $this->entityManager->flush();

        return $usuario;
    }

    private function validarParaEditar(Usuario $usuario, ?string $plainPassword = null): void
    {
        //
    }

    public function borrar(Usuario $usuario): Usuario
    {
        $this->validarParaBorrar($usuario);

        $this->entityManager->wrapInTransaction(function () use ($usuario): void {
            $this->entityManager->remove($usuario);
            $this->entityManager->flush();
        });
    }

    private function validarParaBorrar(Usuario $usuario): void
    {
        if ($usuario->getId() === null) {
        throw new \DomainException('No se puede eliminar un usuario que aún no existe.');
        }
        
        if (in_array('ROLE_SUPER_ADMIN', $usuario->getRoles(), true)) {
         throw new \DomainException('No se puede eliminar un super administrador.');
        }
    }

    public function cambiarRol(Usuario $usuario, UserRole $nuevoRol): void
    {
        $usuario->setRoles($nuevoRol);
        $this->entityManager->flush();
    }

    public function obtenerAdministradoresCreadores(): array
    {
        return $this->usuarioRepository->findAdministradoresCreadores();
    }
}