<?php

namespace App\Repository;

use App\Entity\Usuario;
use App\Entity\Beneficio;
use App\Entity\Historial;
use App\Enum\UserRole;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\Query;

/**
 * @extends ServiceEntityRepository<Usuario>
 */
class UsuarioRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Usuario::class);
    }

    public function findUsuariosAlfabeticamente(): array
    {
        return $this->createQueryBuilder('u')
        ->orderBy('u.Nombre', 'ASC')
        ->getQuery()
        ->getResult();
    }

    public function findTopByVentas(?int $beneficioId = null, int $limit = 1): array
    {
        $qb = $this->createQueryBuilder('u')
            ->select('u', 'COUNT(DISTINCT v.id) AS totalVentas')
            ->innerJoin('u.ventas', 'v')
            ->innerJoin('v.detallesVenta', 'dv')
            ->innerJoin('dv.producto', 'p')
            ->groupBy('u.id')
            ->orderBy('totalVentas', 'DESC')
            ->setMaxResults($limit);

        if ($beneficioId !== null) {
            $qb->andWhere('p.beneficio = :beneficioId')
               ->setParameter('beneficioId', $beneficioId);
        }

        return $qb->getQuery()->getResult();
    }

    public function findByVenta(int $ventaId): ?Usuario
    {
        return $this->createQueryBuilder('u')
            ->innerJoin('u.ventas', 'v')
            ->andWhere('v.id = :ventaId')
            ->setParameter('ventaId', $ventaId)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByBeneficio(int $beneficioId): array
    {
        return $this->createQueryBuilder('u')
            ->distinct()
            ->innerJoin('u.historiales', 'h')
            ->andWhere('h.beneficio = :beneficioId')
            ->setParameter('beneficioId', $beneficioId)
            ->getQuery()
            ->getResult();
    }

    public function findVendedores(): array
    {
        return $this->findByRol(UserRole::ROLE_VENDEDOR);
    }

    public function findAdministradores(): array
    {
        return $this->findByRol(UserRole::ROLE_ADMINISTRADOR);
    }

    public function findPendientes(): array
    {
        return $this->findByRol(UserRole::ROLE_PENDIENTE);
    }

    private function findByRol(UserRole $rol): array
    {
        return $this->createQueryBuilder('u')
            ->andWhere('u.Roles = :rol')
            ->setParameter('rol', $rol)
            ->orderBy('u.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAdministradoresCreadores(): array
    {
        return $this->createQueryBuilder('u')
            ->select('u AS usuario', 'b.Nombre AS beneficioNombre')
            ->leftJoin(Beneficio::class, 'b', 'WITH', 'LOWER(TRIM(b.Creador)) = LOWER(TRIM(u.Email))')
            ->andWhere('u.Roles = :rolAdmin')
            ->setParameter('rolAdmin', UserRole::ROLE_ADMINISTRADOR)
            ->orderBy('u.Apellido', 'ASC')
            ->addOrderBy('u.Nombre', 'ASC')
            ->addOrderBy('b.Nombre', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Usuario[] Returns an array of Usuario objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Usuario
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
