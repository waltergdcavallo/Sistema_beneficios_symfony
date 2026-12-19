<?php

namespace App\Repository;

use App\Entity\Producto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;
use App\Entity\Usuario;

/**
 * @extends ServiceEntityRepository<Producto>
 */
class ProductoRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Producto::class);
    }

    public function findProductosAlfabeticamente(): array
    {
        return $this->createQueryBuilder('p')
        ->orderBy('p.Nombre', 'ASC')
        ->getQuery()
        ->getResult();
    }

    public function findByBeneficio(int $beneficioId): array
    {
        return $this->createQueryBuilder('p')
            ->andWhere('p.beneficio = :beneficioId')
            ->setParameter('beneficioId', $beneficioId)
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByVenta(int $ventaId): array
    {
        return $this->createQueryBuilder('p')
            ->distinct()
            ->innerJoin('p.detallesVenta', 'dv')
            ->andWhere('dv.venta = :ventaId')
            ->setParameter('ventaId', $ventaId)
            ->getQuery()
            ->getResult();
    }

    public function findByCreador(string $creador): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.Id_beneficio', 'b')
            ->addSelect('b')
            ->andWhere('b.Creador LIKE :creador')
            ->setParameter('creador', '%' . trim($creador) . '%')
            ->orderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findDisponiblesForUsuario(Usuario $usuario): array
    {
        return $this->createQueryBuilder('p')
            ->innerJoin('p.Id_beneficio', 'b')
            ->innerJoin('App\Entity\Historial', 'h', 'WITH', 'h.Id_beneficio = b')
            ->andWhere('h.Id_usuario = :usuario')
            ->setParameter('usuario', $usuario)
            ->orderBy('p.Nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }
//    /**
//     * @return Producto[] Returns an array of Producto objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Producto
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
