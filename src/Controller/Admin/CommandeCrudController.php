<?php

namespace App\Controller\Admin;

use App\Entity\Commande;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;


class CommandeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Commande::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            ChoiceField::new('statut')->setChoices([
                'En attente' => 'en_attente',
                'Payée'=> 'payee',
                'Expédiée' => 'expediee',
                'Livrée' => 'livree',
            ]),
        ];
    }
}
