<?php

namespace App\Service;

use App\Entity\Beneficio;
use App\Entity\Historial;
use App\Entity\Usuario;
use App\Repository\HistorialRepository;
use App\Repository\BeneficioRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class HistorialService
{
    public function __construct(
        private HistorialRepository $historialRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly BeneficioRepository $beneficioRepository,
    ) {}

    public function obtenerHistorialPorUsuario(int $usuarioId): array
    {
        return $this->historialRepository->findHistorialByUsuario($usuarioId);
    }

    public function obtenerHistorialPorCreador(string $creador): array
    {
        return $this->historialRepository->findHistorialByCreador($creador);
    }

    public function obtenerHistorialPorBeneficio(int $beneficioId): array
    {
        return $this->historialRepository->findHistorialByBeneficio($beneficioId);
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

    public function crear(Usuario $usuario, int $beneficioId): Historial
    {
        $beneficio = $this->beneficioRepository->find($beneficioId);

        if (!$beneficio instanceof Beneficio) {
            throw new \DomainException('El beneficio no existe.');
        }

        if ($this->estaAnotado($usuario, $beneficio)) {
            throw new \DomainException('Ya estás anotado en este beneficio.');
        }

        $historial = (new Historial())
            ->setIdUsuario($usuario)
            ->setIdBeneficio($beneficio)
            ->setFechaInscripto(new \DateTime());

        $this->entityManager->persist($historial);
        $this->entityManager->flush();

        return $historial;
    }

    public function estaAnotado(Usuario $usuario, Beneficio $beneficio): bool
    {
        $registro = $this->historialRepository->findOneBy([
            'Id_usuario' => $usuario,
            'Id_beneficio' => $beneficio,
        ]);
    
        return (bool) ($registro !== null);
    }
}