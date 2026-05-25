<?php

declare(strict_types=1);

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CreditCardType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add(child: 'cardNumber', type: TextType::class, options: [
                'label' => 'Card Number :',
            ])
            ->add(child: 'expirationDate', type: ExpirationDateType::class, options: [
                'label' => 'Expiration Date :',
            ])
            ->add(child: 'cvv', type: TextType::class, options: [
                'attr' => [
                    'maxlength' => 3,
                ],
            ])
            ->add(child: 'billingAddress', type: BillingAddressType::class)
            ->add(child: 'shippingAddress', type: ShippingAddressType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(defaults: [
            'label' => false,
            'enable_csrf' => true,
            'csrf_token_id' => '__pay',
            'csrf_token_parameter' => '_pay_token',
        ]);
    }
}