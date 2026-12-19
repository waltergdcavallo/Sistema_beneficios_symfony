<?php

namespace App\Repository;

use App\Entity\Venta;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @extends ServiceEntityRepository<Venta>
 */
class VentaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Venta::class);
    }

    public function findVentas(): Query
    {
        return $this->createQueryBuilder('v')
        ->orderBy('v.id', 'ASC')
        ->getQuery();
    }

    public function findVentasByUsuario(int $usuarioId): array
    {
        return $this->createQueryBuilder('v')
        ->andWhere('v.Id_usuario = :Id_usuario')
        ->setParameter('Id_usuario', $usuarioId)
        ->orderBy('v.id', 'DESC')
        ->getQuery()
        ->getResult();
    }

    public function findVentaWithDetalle(int $ventaId): ?Venta
    {
        return $this->createQueryBuilder('v')
        ->leftJoin('v.Id_usuario', 'u')
        ->addSelect('u')
        ->leftJoin('v.Detalle', 'dv')
        ->addSelect('dv')
        ->leftJoin('dv.Id_producto', 'p')
        ->addSelect('p')
        ->leftJoin('p.Id_beneficio', 'b')
        ->addSelect('b')
        ->andWhere('v.id = :ventaId')
        ->setParameter('ventaId', $ventaId)
        ->getQuery()
        ->getOneOrNullResult();
    }

    public function findVentaByBeneficioConRelaciones(int $beneficioId): array
    {
        return $this->createQueryBuilder('v')
            ->innerJoin('v.usuario', 'u')
            ->addSelect('u')
            ->innerJoin('v.detallesVenta', 'dv')
            ->addSelect('dv')
            ->innerJoin('dv.producto', 'p')
            ->addSelect('p')
            ->andWhere('p.beneficio = :beneficioId')
            ->setParameter('beneficioId', $beneficioId)
            ->orderBy('v.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findVentaDelDia(\DateTimeImmutable $fecha): array
    {
        $inicioDia = $fecha->setTime(0, 0, 0);
        $finDia = $fecha->setTime(23, 59, 59);
    
        return $this->createQueryBuilder('v')
            ->innerJoin('v.usuario', 'u')
            ->addSelect('u')
            ->innerJoin('v.detallesVenta', 'dv')
            ->addSelect('dv')
            ->innerJoin('dv.producto', 'p')
            ->addSelect('p')
            ->leftJoin('p.beneficio', 'b')
            ->addSelect('b')
            ->leftJoin('b.historiales', 'h', 'WITH', 'h.usuario = u.id')
            ->addSelect('h')
            ->andWhere('v.fecha BETWEEN :inicio AND :fin')
            ->setParameter('inicio', $inicioDia)
            ->setParameter('fin', $finDia)
            ->orderBy('v.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findVentaDelDiaByUsuario(int $usuarioId, \DateTimeImmutable $fecha): array
    {
        $inicioDia = $fecha->setTime(0, 0, 0);
        $finDia = $fecha->setTime(23, 59, 59);

        return $this->createQueryBuilder('v')
            ->innerJoin('v.usuario', 'u')
            ->addSelect('u')
            ->innerJoin('v.detallesVenta', 'dv')
            ->addSelect('dv')
            ->innerJoin('dv.producto', 'p')
            ->addSelect('p')
            ->leftJoin('p.beneficio', 'b')
            ->addSelect('b')
            ->leftJoin('b.historiales', 'h', 'WITH', 'h.usuario = u.id')
            ->addSelect('h')
            ->andWhere('v.fecha BETWEEN :inicio AND :fin')
            ->andWhere('u.id = :usuarioId')
            ->setParameter('inicio', $inicioDia)
            ->setParameter('fin', $finDia)
            ->setParameter('usuarioId', $usuarioId)
            ->orderBy('v.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findVentaDelDiaByBeneficio(int $beneficioId, \DateTimeImmutable $fecha): array
    {
        $inicioDia = $fecha->setTime(0, 0, 0);
        $finDia = $fecha->setTime(23, 59, 59);

        return $this->createQueryBuilder('v')
            ->innerJoin('v.usuario', 'u')
            ->addSelect('u')
            ->innerJoin('v.detallesVenta', 'dv')
            ->addSelect('dv')
            ->innerJoin('dv.producto', 'p')
            ->addSelect('p')
            ->leftJoin('p.beneficio', 'b')
            ->addSelect('b')
            ->leftJoin('b.historiales', 'h', 'WITH', 'h.usuario = u.id')
            ->addSelect('h')
            ->andWhere('v.fecha BETWEEN :inicio AND :fin')
            ->andWhere('b.id = :beneficioId')
            ->setParameter('inicio', $inicioDia)
            ->setParameter('fin', $finDia)
            ->setParameter('beneficioId', $beneficioId)
            ->orderBy('v.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

     public function findVentaByCreador(string $creador): array
    {
        return $this->createQueryBuilder('v')
        ->distinct()
        ->innerJoin('v.Id_usuario', 'u')
        ->addSelect('u')
        ->innerJoin('v.Detalle', 'dv')
        ->addSelect('dv')
        ->innerJoin('dv.Id_producto', 'p')
        ->addSelect('p')
        ->innerJoin('p.Id_beneficio', 'b')
        ->addSelect('b')
        ->andWhere('b.Creador = :creador')
        ->setParameter('creador', $creador)
        ->orderBy('v.id', 'DESC')
        ->getQuery()
        ->getResult();
    }
    
//    /**
//     * @return Venta[] Returns an array of Venta objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('v.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Venta
//    {
//        return $this->createQueryBuilder('v')
//            ->andWhere('v.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
