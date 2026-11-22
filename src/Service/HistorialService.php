<?php

namespace App\Service;

use App\Repository\HistorialRepository;

class HistorialService
{
    public function __construct(
        private HistorialRepository $historialRepository
    ) {}

    public function obtenerHistorialPorUsuario(int $usuarioId): array
    {
        return $this->historialRepository->findByUsuario($usuarioId);
    }

    public function obtenerHistorialPorBeneficio(int $beneficioId): array
    {
        return $this->historialRepository->findByBeneficio($beneficioId);
    }

    public function obtenerHistorialGeneral(): array
    {
        return $this->historialRepository->findHistorial();
    }

    public function obtenerHistorialPorId(int $id): Historial
    {
        $historial = $this->historialRepository->find($id);

        if (!$historial) {
            throw new NotFoundHttpException('Historial no encontrado.');
        }

        return $historial;
    }
}