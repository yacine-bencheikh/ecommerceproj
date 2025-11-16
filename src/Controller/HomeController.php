<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository,
        CartService $cartService
    ): Response {
        // Get featured products (latest 8 products)
        $featuredProducts = $productRepository->createQueryBuilder('p')
            ->where('p.is_available = :available')
            ->setParameter('available', true)
            ->orderBy('p.id', 'DESC')
            ->setMaxResults(8)
            ->getQuery()
            ->getResult();

        // Get all categories
        $categories = $categoryRepository->findAll();

        // Get cart total items
        $cartItemsCount = $cartService->getTotalItems();

        return $this->render('home/index.html.twig', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'cartItemsCount' => $cartItemsCount,
        ]);
    }
}
