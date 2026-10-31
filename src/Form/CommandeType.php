<?php

namespace App\Form;

use App\Entity\Adresse;
use App\Entity\Commande;
use App\Entity\User;
use Override;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CommandeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('adresse', EntityType::class, [
                'class' => Adresse::class,
                'choices' => $options['adresse'],
                'choice_label' => function(Adresse $adresse){
                    return $adresse->getNumero(). ' ' .$adresse->getRue().', '.$adresse->getVille();
                },
                'label' => 'Adresse de livraison',
                'placeholder' => '-- Choisir une adresse --',
            ]);
    }


    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Commande::class,
            'adresses' => [],
        ]);
    }
}