<?php

namespace App\Form;

use App\Entity\Achat;
use App\Entity\Produit;
use App\Entity\Categorie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AchatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('produit', EntityType::class, [
                'class' => Produit::class,
                'choice_label' => function (Produit $p) {
                    return $p->getCategorie()->getNom() . ' > ' . $p->getNom() . ' - ' . $p->getPrix() . ' €';
                },
                'group_by' => function (Produit $p) {
                    return $p->getCategorie()->getNom();
                },
                'label' => 'Produit',
                'placeholder' => '-- Sélectionner un produit --',
                'attr' => ['class' => 'form-select produit-select'],
            ])
            ->add('quantite', IntegerType::class, [
                'label' => 'Quantité',
                'data' => 1,
                'attr' => [
                    'min' => 1,
                    'class' => 'form-control quantite-input',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Achat::class,
        ]);
    }
}
