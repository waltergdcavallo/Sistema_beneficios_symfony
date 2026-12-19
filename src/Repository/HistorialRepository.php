<?php

namespace App\Repository;

use App\Entity\Historial;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @extends ServiceEntityRepository<Historial>
 */
class HistorialRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Historial::class);
    }

    public function findHistorial(): Query
    {
        return $this->createQueryBuilder('h')
        ->orderBy('h.id', 'ASC')
        ->getQuery();
    }

    public function findHistorialByUsuario(int $usuarioId): array
    {
        return $this->createQueryBuilder('h')
        ->andWhere('h.Id_usuario = :idUsuario')
        ->setParameter('idUsuario', $usuarioId)
        ->orderBy('h.id', 'DESC')
        ->getQuery()
        ->getResult();
    }

    public function findHistorialByBeneficio(int $beneficioId): array
    {
        return $this->createQueryBuilder('h')
        ->leftJoin('h.Id_beneficio', 'b')
        ->addSelect('b')
        ->leftJoin('h.Id_usuario', 'u')
        ->addSelect('u')
        ->andWhere('b.id = :beneficioId')
        ->setParameter('beneficioId', $beneficioId)
        ->orderBy('h.id', 'DESC')
        ->getQuery()
        ->getResult();
    }

    public function findHistorialByCreador(string $creador): array
    {
        return $this->createQueryBuilder('h')
            ->leftJoin('h.Id_beneficio', 'b')
            ->addSelect('b')
            ->leftJoin('h.Id_usuario', 'u')
            ->addSelect('u')
            ->andWhere('b.Creador = :creador')
            ->setParameter('creador', $creador)
            ->orderBy('h.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Historial[] Returns an array of Historial objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('h.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Historial
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
