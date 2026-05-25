<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BillingAddressType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Construction du formulaire d'adresse de facturation
        $builder
            // Prénom avec exemple
            ->add('firstName', TextType::class, [
                'label' => 'First name',
                'attr' => [
                    'placeholder' => 'Jay',
                    'class' => 'form-control',
                ],
            ])
            // Nom avec exemple
            ->add('lastName', TextType::class, [
                'label' => 'Last name',
                'attr' => [
                    'placeholder' => 'Walker',
                    'class' => 'form-control',
                ],
            ])
            // Pays - sélection avec placeholder
            ->add('country', CountryType::class, [
                'label' => 'Country (optional)',
                'placeholder' => 'United States of America',
                'required' => false, // Champ optionnel
                'attr' => ['class' => 'form-control'],
            ])
            // Adresse principale avec instructions
            ->add('addressLine1', TextType::class, [
                'label' => 'Billing address (optional)',
                'required' => false,
                'help' => 'If your billing address is a PO Box, please enter the number first. Example: PO Box 123 would be entered as 123 PO Box.',
                'help_attr' => ['class' => 'small text-muted'],
                'attr' => ['class' => 'form-control'],
            ])
            // Adresse secondaire (complément)
            ->add('addressLine2', TextType::class, [
                'required' => false,
                'label' => false, // Pas de label visible
                'attr' => ['class' => 'form-control'],
            ])
            // Ville
            ->add('city', TextType::class, [
                'label' => 'City (optional)',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            // État/Province
            ->add('state', TextType::class, [
                'label' => 'State (optional)',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Florida',
                    'class' => 'form-control',
                ],
            ])
            // Code postal
            ->add('zipCode', TextType::class, [
                'label' => 'ZIP',
                'attr' => [
                    'placeholder' => '33071',
                    'class' => 'form-control',
                ],
            ])
            // Numéro de téléphone
            ->add('phoneNumber', TextType::class, [
                'label' => 'Phone Number (optional)',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
            // Adresse email
            ->add('emailAddress', EmailType::class, [
                'label' => 'Email Address (optional)',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'label' => false, // Pas de label global
        ]);
    }
}