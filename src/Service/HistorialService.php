<?php

namespace App\Service;

use App\Entity\Beneficio;
use App\Entity\Historial;
use App\Entity\Usuario;
use App\Repository\HistorialRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HistorialService
{
    public function __construct(
        private HistorialRepository $historialRepository,
        private readonly EntityManagerInterface $entityManager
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

    public function crear(
        Usuario $usuario,
        Beneficio $beneficio
    ): Historial {
        $historial = (new Historial())
            ->setUsuario($usuario)
            ->setBeneficio($beneficio)
            ->setFechaInscripcion(new \DateTimeImmutable());

        $this->entityManager->persist($historial);
        $this->entityManager->flush();
        return $historial;
    }
}