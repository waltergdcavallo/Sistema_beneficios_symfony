<?php

namespace App\Service;

use App\Entity\Beneficio;
use App\Enum\Status;
use App\Repository\BeneficioRepository;
use Doctrine\ORM\EntityManagerInterface;

class BeneficioService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly BeneficioRepository $beneficioRepository
    ) {}

    public function obtenerBeneficiosAlfabeticamente(): array
    {
        return $this->beneficioRepository->findBybeneficiosAlfabeticamente();
    }

    public function obtenerBeneficioPorProducto(int $productoId): array
    {
        return $this->beneficioRepository->findByProducto($productoId);
    }

    public function obtenerBeneficioDesdeHistorial(?int $usuarioId = null): array
    {
        return $this->beneficioRepository->findFromHistorial($usuarioId);
    }

    public function obtenerBeneficioPorEstado(string $estado): array
    {
        return $this->beneficioRepository->findByEstado($estado);
    }

    public function obtenerBeneficioPorVenta(int $ventaId): array
    {
        return $this->beneficioRepository->findByVenta($ventaId);
    }

    public function obtenerBeneficioPorCreador(?string $creador = null): array
    {
        if ($creador === null || trim($creador) === '') {
            return $this->beneficioRepository->findBy([], ['id' => 'DESC']);        //cambiar
        }

        return $this->beneficioRepository->findByCreador($creador);
    }

    public function obtenerBeneficioPorId(int $id): Beneficio
    {
        $beneficio = $this->beneficioRepository->find($id);

        if (!$beneficio) {
            throw new NotFoundHttpException('Beneficio no encontrado.');
        }

        return $beneficio;
    }

    public function crear(Beneficio $beneficio): Beneficio
    {
        $this->validarParaCrear($beneficio);

        $this->entityManager->persist($beneficio);
        $this->entityManager->flush();

        return $beneficio;
    }

    private function validarParaCrear(Beneficio $beneficio): void
    {
        $nombre = trim((string) $beneficio->getNombre());
        if ($nombre === '') {
            throw new \DomainException('El beneficio debe tener un nombre.');
        }

        if ($this->beneficioRepository->findOneBy(['nombre' => $nombre]) !== null) {
            throw new \DomainException('Ya existe un beneficio con ese nombre.');
        }

        $estado = $beneficio->getEstado();
        if ($estado === null) {
            throw new \DomainException('Debés asignar un estado al beneficio.');
        }

        if ($estado === Status::TERMINADO) {
            throw new \DomainException('No podés crear un beneficio directamente en estado TERMINADO.');
        }
    }

    public function editar(Beneficio $beneficio): Beneficio
    {
        $this->validarParaEditar($beneficio);

        $this->entityManager->flush();

        return $beneficio;
    }

    private function validarParaEditar(Beneficio $beneficio): void
    {
        $estado = $beneficio->getEstado();
        if ($estado === null) {
            throw new \DomainException('Debés asignar un estado al beneficio.');
        }
    }

    public function borrar(Beneficio $beneficio): Beneficio
    {
        $this->validarParaBorrar($beneficio);

        $this->entityManager->remove($beneficio);
        $this->entityManager->flush();
    }

    private function validarParaBorrar(Beneficio $beneficio): void
    {
        if ($beneficio->getEstado() === Status::ACTIVO) {
             throw new \DomainException('No podés eliminar un beneficio activo.');
        }
    }
}