<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ExpirationDateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'year', type: TextType::class, options: [
                'label' => 'yy',
            ])
            ->add(child: 'month', type: TextType::class, options: [
                'label' => 'mm',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
    }
}