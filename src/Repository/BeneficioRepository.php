<?php

namespace App\Repository;

use App\Entity\Beneficio;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @extends ServiceEntityRepository<Beneficio>
 */
class BeneficioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Beneficio::class);
    }

    public function findBeneficiosAlfabeticamente(): array
    {
        return $this->createQueryBuilder('b')
        ->orderBy('b.Nombre', 'ASC')
        ->getQuery()
        ->getResult();
    }

    public function findByProducto(int $productoId): array
    {
        return $this->createQueryBuilder('b')
            ->innerJoin('b.productos', 'p')
            ->andWhere('p.id = :productoId')
            ->setParameter('productoId', $productoId)
            ->getQuery()
            ->getResult();
    }

    public function findFromHistorial(?int $usuarioId = null): array
    {
        $qb = $this->createQueryBuilder('b')
            ->innerJoin('b.historiales', 'h')
            ->addSelect('h')
            ->orderBy('h.id', 'DESC');

        if ($usuarioId !== null) {
            $qb->andWhere('h.usuario = :usuarioId')
               ->setParameter('usuarioId', $usuarioId);
        }

        return $qb->getQuery()->getResult();
    }

    public function findByEstado(string $estado): array
    {
        return $this->createQueryBuilder('b')
        ->andWhere('b.Estado = :estado')
        ->setParameter('estado', $estado)
        ->orderBy('b.Fecha_inicio', 'DESC')
        ->getQuery()
        ->getResult();
    }

    public function findByVenta(int $ventaId): array
    {
        return $this->createQueryBuilder('b')
            ->distinct()
            ->innerJoin('b.productos', 'p')
            ->innerJoin('p.detallesVenta', 'dv')
            ->andWhere('dv.venta = :ventaId')
            ->setParameter('ventaId', $ventaId)
            ->getQuery()
            ->getResult();
    }

    public function findByCreador(string $creador): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.Creador LIKE :creador')
            ->setParameter('creador', '%' . trim($creador) . '%')
            ->orderBy('b.Fecha_inicio', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findDisponiblesSinProductoPorCreador(string $creador): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('App\Entity\Producto', 'p', 'WITH', 'p.Id_beneficio = b')
            ->andWhere('b.Creador = :creador')
            ->andWhere('p.id IS NULL')
            ->setParameter('creador', trim($creador))
            ->orderBy('b.Nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findBeneficioWithMetricas(string $creador): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.Producto', 'p')
            ->addSelect('p')
            ->andWhere('b.Creador LIKE :creador')
            ->andWhere('b.Estado = :estado')
            ->setParameter('creador', '%' . trim($creador) . '%')
            ->orderBy('b.Fecha_inicio', 'DESC')
            ->getQuery()
            ->getResult();
    }


//    /**
//     * @return Beneficio[] Returns an array of Beneficio objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('b.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Beneficio
//    {
//        return $this->createQueryBuilder('b')
//            ->andWhere('b.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
