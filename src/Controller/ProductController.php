<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Review;
use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    #[Route('/products', name: 'app_products')]
    public function index(
        Request $request,
        ProductRepository $productRepository,
        CategoryRepository $categoryRepository
    ): Response {
        // Get filter parameters
        $search = $request->query->get('search', '');
        $categoryId = $request->query->get('category');
        $minPrice = $request->query->get('min_price');
        $maxPrice = $request->query->get('max_price');
        $page = max(1, $request->query->getInt('page', 1));
        $limit = 12;

        // Build query
        $qb = $productRepository->createQueryBuilder('p')
            ->where('p.is_available = :available')
            ->setParameter('available', true);

        // Apply search filter
        if ($search) {
            $qb->andWhere('p.name LIKE :search OR p.description LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        // Apply category filter
        if ($categoryId) {
            $qb->andWhere('p.categoryEntity = :category')
                ->setParameter('category', $categoryId);
        }

        // Apply price filters
        if ($minPrice !== null && $minPrice !== '') {
            $qb->andWhere('p.price >= :minPrice')
                ->setParameter('minPrice', $minPrice);
        }

        if ($maxPrice !== null && $maxPrice !== '') {
            $qb->andWhere('p.price <= :maxPrice')
                ->setParameter('maxPrice', $maxPrice);
        }

        // Get total count for pagination
        $totalItems = count($qb->getQuery()->getResult());
        $totalPages = ceil($totalItems / $limit);

        // Apply pagination
        $qb->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->orderBy('p.id', 'DESC');

        $products = $qb->getQuery()->getResult();
        $categories = $categoryRepository->findAll();

        return $this->render('product/index.html.twig', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $categoryId,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'currentPage' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_detail')]
    public function detail(
        int $id,
        ProductRepository $productRepository
    ): Response {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        // Get reviews with user information
        $reviews = $product->getReviews();

        // Calculate average rating
        $totalRating = 0;
        $reviewCount = count($reviews);
        foreach ($reviews as $review) {
            $totalRating += $review->getRating();
        }
        $averageRating = $reviewCount > 0 ? $totalRating / $reviewCount : 0;

        // Check if current user can review (has purchased this product)
        $canReview = false;
        $hasReviewed = false;
        $user = $this->getUser();

        if ($user) {
            // Check if user has purchased this product
            foreach ($user->getOrders() as $order) {
                if ($order->getStatus() === 'completed' || $order->getStatus() === 'confirmed') {
                    foreach ($order->getProducts() as $orderProduct) {
                        if ($orderProduct->getId() === $product->getId()) {
                            $canReview = true;
                            break 2;
                        }
                    }
                }
            }

            // Check if user has already reviewed
            foreach ($reviews as $review) {
                if ($review->getUser()->getId() === $user->getId()) {
                    $hasReviewed = true;
                    break;
                }
            }
        }

        return $this->render('product/detail.html.twig', [
            'product' => $product,
            'reviews' => $reviews,
            'averageRating' => $averageRating,
            'reviewCount' => $reviewCount,
            'canReview' => $canReview && !$hasReviewed,
            'hasReviewed' => $hasReviewed,
        ]);
    }
}
