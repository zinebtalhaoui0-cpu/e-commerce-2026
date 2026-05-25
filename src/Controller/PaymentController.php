<?php

declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\CreditCardType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PaymentController extends AbstractController
{
    #[Route(name: 'app_payment', path: '/pay')]
    public function index(): Response
    {
        $form = $this->createForm(CreditCardType::class);

        return $this->render('payment/index.html.twig', [
            'form' => $form,
        ]);
    }
}