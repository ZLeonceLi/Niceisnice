<?php

namespace App\Form;

use App\Entity\Carnet;
use App\Entity\Lieu;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use App\Repository\LieuRepository;

class CarnetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $carnet = $options['data'] ?? null;
        $member = $carnet->getAuteur();

        $builder
            ->add('titre')
            ->add('description')
            ->add('isPublic')
            ->add('lieux', EntityType::class, [
                'class' => Lieu::class,
                'choice_label' => 'nom',
                'multiple' => true,
                'query_builder' => function (LieuRepository $er) use ($member) {
                                      return $er->createQueryBuilder('o')
                                                ->leftJoin('o.catalogue', 'i')
                                                ->leftJoin('i.member', 'm')
                                                ->andWhere('m.id = :memberId')
                                                ->setParameter('memberId', $member->getId())
                                                ;
                                        }
                                ])
        ;

        // Add auteur field as disabled to show it but prevent modification
        $builder->add('auteur', null, [
            'disabled' => true,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Carnet::class,
        ]);
    }
}
