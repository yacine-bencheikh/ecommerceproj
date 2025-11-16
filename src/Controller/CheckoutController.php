<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\User;
use App\Service\CartService;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/checkout')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class CheckoutController extends AbstractController
{
    #[Route('/', name: 'app_checkout')]
    public function index(CartService $cartService): Response
    {
        $cart = $cartService->getCart();

        if ($cart->getItems()->isEmpty()) {
            $this->addFlash('error', 'Your cart is empty.');
            return $this->redirectToRoute('app_cart');
        }

        // Check stock availability
        foreach ($cart->getItems() as $item) {
            $product = $item->getProduct();
            if (!$product->isAvailable() || $product->getStock() < $item->getQuantity()) {
                $this->addFlash('error', 'Some products in your cart are no longer available or have insufficient stock.');
                return $this->redirectToRoute('app_cart');
            }
        }

        $user = $this->getUser();

        return $this->render('checkout/index.html.twig', [
            'cart' => $cart,
            'total' => $cartService->getTotal(),
            'user' => $user,
        ]);
    }

    #[Route('/process', name: 'app_checkout_process', methods: ['POST'])]
    public function process(
        Request $request,
        CartService $cartService,
        EntityManagerInterface $entityManager,
        EmailService $emailService
    ): Response {
        $cart = $cartService->getCart();

        if ($cart->getItems()->isEmpty()) {
            $this->addFlash('error', 'Your cart is empty.');
            return $this->redirectToRoute('app_cart');
        }

        /** @var User $user */
        $user = $this->getUser();

        if (!$user->isVerified()) {
            $this->addFlash('error', 'Please verify your email address before placing an order.');
            return $this->redirectToRoute('app_checkout');
        }

        // Create order
        $order = new Order();
        $order->setUser($user);
        $order->setStatus('pending');

        $total = 0;

        // Add products to order and update stock
        foreach ($cart->getItems() as $item) {
            $product = $item->getProduct();

            // Check stock again
            if ($product->getStock() < $item->getQuantity()) {
                $this->addFlash('error', 'Insufficient stock for ' . $product->getName());
                return $this->redirectToRoute('app_checkout');
            }

            $order->addProduct($product);
            $total += $item->getSubtotal();

            // Update stock
            $product->setStock($product->getStock() - $item->getQuantity());
        }

        $order->setTotalPrice($total);

        // Persist order
        $entityManager->persist($order);
        $entityManager->flush();

        // Clear cart
        $cartService->clear();

        // Send order confirmation email
        try {
            $emailService->sendOrderConfirmationEmail($user, $order);
        } catch (\Exception $e) {
            // Log error but don't fail the order
        }

        $this->addFlash('success', 'Order placed successfully! Order #' . $order->getId());

        return $this->redirectToRoute('app_order_detail', ['id' => $order->getId()]);
    }
}
