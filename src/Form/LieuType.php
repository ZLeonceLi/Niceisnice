<?php

namespace App\Form;

use App\Entity\Carnet;
use App\Entity\Catalogue;
use App\Entity\Lieu;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LieuType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom')
            ->add('type')
            ->add('catalogue', EntityType::class, [
                'class' => Catalogue::class,
                'choice_label' => 'id',
                'label' => 'Catalogue'
            ])
            ->add('carnets', EntityType::class, [
                'class' => Carnet::class,
                'choice_label' => 'id',
                'multiple' => true,
            ])
            ->add('description')
        ;
        $builder->add('catalogue', null, [
                          'disabled'   => true,
                  ])
          ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Lieu::class,
        ]);
    }
}
