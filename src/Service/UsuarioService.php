<?php

namespace App\Service;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;

class UsuarioService
{
    public function __construct(
        private UsuarioRepository $usuarioRepository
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
}