<?php

namespace App\Service;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\CartRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Bundle\SecurityBundle\Security;

class CartService
{
    private EntityManagerInterface $entityManager;
    private CartRepository $cartRepository;
    private RequestStack $requestStack;
    private Security $security;

    public function __construct(
        EntityManagerInterface $entityManager,
        CartRepository $cartRepository,
        RequestStack $requestStack,
        Security $security
    ) {
        $this->entityManager = $entityManager;
        $this->cartRepository = $cartRepository;
        $this->requestStack = $requestStack;
        $this->security = $security;
    }

    public function getCart(): Cart
    {
        $user = $this->security->getUser();

        if ($user instanceof User) {
            // Get or create cart for logged-in user
            $cart = $this->cartRepository->findByUser($user);

            if (!$cart) {
                $cart = new Cart();
                $cart->setUser($user);
                $this->entityManager->persist($cart);
                $this->entityManager->flush();
            }

            // Merge guest cart if exists
            $this->mergeGuestCart($cart);

            return $cart;
        }

        // Get or create cart for guest using session
        $session = $this->requestStack->getSession();
        $sessionId = $session->getId();

        $cart = $this->cartRepository->findBySessionId($sessionId);

        if (!$cart) {
            $cart = new Cart();
            $cart->setSessionId($sessionId);
            $this->entityManager->persist($cart);
            $this->entityManager->flush();
        }

        return $cart;
    }

    public function addProduct(Product $product, int $quantity = 1): void
    {
        $cart = $this->getCart();

        // Check if product already exists in cart
        $existingItem = null;
        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $product->getId()) {
                $existingItem = $item;
                break;
            }
        }

        if ($existingItem) {
            // Update quantity
            $existingItem->setQuantity($existingItem->getQuantity() + $quantity);
        } else {
            // Create new cart item
            $cartItem = new CartItem();
            $cartItem->setProduct($product);
            $cartItem->setQuantity($quantity);
            $cartItem->setPrice($product->getPrice());
            $cart->addItem($cartItem);
        }

        $this->entityManager->flush();
    }

    public function removeProduct(Product $product): void
    {
        $cart = $this->getCart();

        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $product->getId()) {
                $cart->removeItem($item);
                $this->entityManager->remove($item);
                break;
            }
        }

        $this->entityManager->flush();
    }

    public function updateQuantity(Product $product, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeProduct($product);
            return;
        }

        $cart = $this->getCart();

        foreach ($cart->getItems() as $item) {
            if ($item->getProduct()->getId() === $product->getId()) {
                $item->setQuantity($quantity);
                break;
            }
        }

        $this->entityManager->flush();
    }

    public function clear(): void
    {
        $cart = $this->getCart();

        foreach ($cart->getItems() as $item) {
            $this->entityManager->remove($item);
        }

        $cart->clear();
        $this->entityManager->flush();
    }

    public function getTotal(): float
    {
        return $this->getCart()->getTotal();
    }

    public function getTotalItems(): int
    {
        return $this->getCart()->getTotalItems();
    }

    private function mergeGuestCart(Cart $userCart): void
    {
        $session = $this->requestStack->getSession();
        $sessionId = $session->getId();

        $guestCart = $this->cartRepository->findBySessionId($sessionId);

        if (!$guestCart || $guestCart->getItems()->isEmpty()) {
            return;
        }

        // Merge items from guest cart to user cart
        foreach ($guestCart->getItems() as $guestItem) {
            $product = $guestItem->getProduct();
            $quantity = $guestItem->getQuantity();

            // Check if product exists in user cart
            $exists = false;
            foreach ($userCart->getItems() as $userItem) {
                if ($userItem->getProduct()->getId() === $product->getId()) {
                    $userItem->setQuantity($userItem->getQuantity() + $quantity);
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                $newItem = new CartItem();
                $newItem->setProduct($product);
                $newItem->setQuantity($quantity);
                $newItem->setPrice($guestItem->getPrice());
                $userCart->addItem($newItem);
            }
        }

        // Delete guest cart
        $this->entityManager->remove($guestCart);
        $this->entityManager->flush();
    }
}
