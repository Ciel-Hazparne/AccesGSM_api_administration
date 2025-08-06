<?php

namespace App\Form;

use App\Entity\Access;
use App\Entity\Reservation;
use App\Entity\Beneficiary;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('start_date', null, [
                'widget' => 'single_text',
            ])
            ->add('end_date', null, [
                'widget' => 'single_text',
            ])
            ->add('start_time', TimeType::class, [
                'widget' => 'single_text',
                'input'  => 'datetime',
            ])
            ->add('end_time', TimeType::class, [
                'widget' => 'single_text',
                'input'  => 'datetime',
            ])
            ->add('cycle')
            ->add('beneficiaryid', EntityType::class, [
                'class' => Beneficiary::class,
                'choice_label' => 'lastname',
            ])
            ->add('accessid', EntityType::class, [
                'class' => Access::class,
                'choice_label' => 'name',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
        ]);
    }
}
