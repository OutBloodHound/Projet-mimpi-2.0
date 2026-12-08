<?php

namespace App\Controller\Admin;

use App\Entity\Commande;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;


class CommandeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Commande::class;
    }

    public function configureFields(string $pageName,): iterable
    {
        $isEdit  = Crud::PAGE_EDIT === $pageName;

        return [
            IdField::new('id')->hideOnForm(),
            AssociationField::new('user', 'Client')
            ->setCrudController(UserCrudController::class)
            ->autocomplete()
            ->setDisabled($isEdit),
            ChoiceField::new('statut')->setChoices([
                'En attente' => 'en_attente',
                'Payée'=> 'payee',
                'Expédiée' => 'expediee',
                'Livrée' => 'livree',
            ]),
            MoneyField::new('prix', 'Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(false)
                ->setDisabled($isEdit),
            DateField::new('date_commande', 'Date de la commande')->setDisabled($isEdit),
        ];
    }
}
