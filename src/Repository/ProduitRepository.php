<?php

namespace App\Repository;

use App\Entity\Produit;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Produit>
 */
class ProduitRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Produit::class);
    }

    public function search(string $query): array    
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.categorie', 'c') // jointure pour filtrer aussi bien sur les propriétés du produit que sur le nom de sa catégorie
            ->where('p.nom LIKE :q') // cherche si la chaîne saisie est présente dans le nom du produit
            ->orWhere('p.couleur LIKE :q') 
            ->orWhere('c.nom_cat LIKE :q') // l'opérateur LIKE associé aux caractères jokers % permet de faire une recherche partielle.
            ->setParameter('q', '%' . $query . '%') //génère une requête préparée, ce qui protège totalement mon application contre les injections SQL.
            ->getQuery() //compile le QueryBuilder en requête Doctrine (DQL)
            ->getResult();
    }

//    /**
//     * @return Produit[] Returns an array of Produit objects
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

//    public function findOneBySomeField($value): ?Produit
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
