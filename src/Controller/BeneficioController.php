<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use App\Service\BeneficioService;
use App\Entity\Beneficio;
use App\Form\BeneficioType;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class BeneficioController extends AbstractController
{
    public function __construct(
        private BeneficioService $beneficioService
    ) {}
}
