<?php

namespace App\Controller;

use App\Entity\Product;
use App\Service\CartService;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/cart')]
class CartController extends AbstractController
{
    #[Route('/', name: 'app_cart')]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCart();

        return $this->render('cart/index.html.twig', [
            'cart' => $cart,
            'total' => $cartService->getTotal(),
        ]);
    }

    #[Route('/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function add(
        int $id,
        Request $request,
        ProductRepository $productRepository,
        CartService $cartService
    ): Response {
        $product = $productRepository->find($id);

        if (!$product) {
            $this->addFlash('error', 'Product not found.');
            return $this->redirectToRoute('app_products');
        }

        if (!$product->isAvailable() || $product->getStock() <= 0) {
            $this->addFlash('error', 'Product is not available.');
            return $this->redirectToRoute('app_product_detail', ['id' => $id]);
        }

        $quantity = max(1, $request->request->getInt('quantity', 1));

        if ($quantity > $product->getStock()) {
            $this->addFlash('error', 'Requested quantity exceeds available stock.');
            return $this->redirectToRoute('app_product_detail', ['id' => $id]);
        }

        $cartService->addProduct($product, $quantity);
        $this->addFlash('success', 'Product added to cart!');

        // Check if it's an AJAX request
        if ($request->isXmlHttpRequest()) {
            return new JsonResponse([
                'success' => true,
                'cartCount' => $cartService->getTotalItems(),
                'message' => 'Product added to cart!'
            ]);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/update/{id}', name: 'app_cart_update', methods: ['POST'])]
    public function update(
        int $id,
        Request $request,
        ProductRepository $productRepository,
        CartService $cartService
    ): Response {
        $product = $productRepository->find($id);

        if (!$product) {
            $this->addFlash('error', 'Product not found.');
            return $this->redirectToRoute('app_cart');
        }

        $quantity = $request->request->getInt('quantity', 1);

        if ($quantity > $product->getStock()) {
            $this->addFlash('error', 'Requested quantity exceeds available stock.');
            return $this->redirectToRoute('app_cart');
        }

        $cartService->updateQuantity($product, $quantity);
        $this->addFlash('success', 'Cart updated!');

        if ($request->isXmlHttpRequest()) {
            return new JsonResponse([
                'success' => true,
                'cartCount' => $cartService->getTotalItems(),
                'cartTotal' => $cartService->getTotal(),
            ]);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/remove/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(
        int $id,
        Request $request,
        ProductRepository $productRepository,
        CartService $cartService
    ): Response {
        $product = $productRepository->find($id);

        if ($product) {
            $cartService->removeProduct($product);
            $this->addFlash('success', 'Product removed from cart.');
        }

        if ($request->isXmlHttpRequest()) {
            return new JsonResponse([
                'success' => true,
                'cartCount' => $cartService->getTotalItems(),
                'cartTotal' => $cartService->getTotal(),
            ]);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(CartService $cartService): Response
    {
        $cartService->clear();
        $this->addFlash('success', 'Cart cleared.');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/count', name: 'app_cart_count', methods: ['GET'])]
    public function count(CartService $cartService): JsonResponse
    {
        return new JsonResponse([
            'count' => $cartService->getTotalItems(),
        ]);
    }
}
