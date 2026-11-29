<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Controller\AbstractBaseController;
use Symfony\Component\HttpFoundation\Request;
use App\Service\ProductoService;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProductoController extends AbstractController
{
    public function __construct(
        private ProductoService $productoService
    ) {}
}
