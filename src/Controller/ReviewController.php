<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\Review;
use App\Entity\User;
use App\Repository\ProductRepository;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/review')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ReviewController extends AbstractController
{
    #[Route('/create/{productId}', name: 'app_review_create', methods: ['POST'])]
    public function create(
        int $productId,
        Request $request,
        ProductRepository $productRepository,
        EntityManagerInterface $entityManager
    ): Response {
        /** @var User $user */
        $user = $this->getUser();
        $product = $productRepository->find($productId);

        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        // Check if user has purchased this product
        $hasPurchased = false;
        foreach ($user->getOrders() as $order) {
            if ($order->getStatus() === 'completed' || $order->getStatus() === 'confirmed') {
                foreach ($order->getProducts() as $orderProduct) {
                    if ($orderProduct->getId() === $product->getId()) {
                        $hasPurchased = true;
                        break 2;
                    }
                }
            }
        }

        if (!$hasPurchased) {
            $this->addFlash('error', 'You can only review products you have purchased.');
            return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
        }

        // Check if user has already reviewed this product
        $existingReview = $entityManager->getRepository(Review::class)->findOneBy([
            'user' => $user,
            'product' => $product
        ]);

        if ($existingReview) {
            $this->addFlash('error', 'You have already reviewed this product.');
            return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
        }

        $rating = $request->request->getInt('rating');
        $feedback = trim($request->request->get('feedback', ''));

        if ($rating < 1 || $rating > 5) {
            $this->addFlash('error', 'Invalid rating. Please select between 1 and 5 stars.');
            return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
        }

        if (empty($feedback)) {
            $this->addFlash('error', 'Please provide feedback.');
            return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
        }

        $review = new Review();
        $review->setUser($user);
        $review->setProduct($product);
        $review->setRating($rating);
        $review->setFeedback($feedback);

        $entityManager->persist($review);
        $entityManager->flush();

        $this->addFlash('success', 'Thank you for your review!');

        return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
    }

    #[Route('/edit/{id}', name: 'app_review_edit', methods: ['POST'])]
    public function edit(
        int $id,
        Request $request,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $review = $reviewRepository->find($id);

        if (!$review) {
            throw $this->createNotFoundException('Review not found');
        }

        // Check if user owns this review
        if ($review->getUser()->getId() !== $this->getUser()->getId()) {
            throw $this->createAccessDeniedException('You cannot edit this review.');
        }

        $rating = $request->request->getInt('rating');
        $feedback = trim($request->request->get('feedback', ''));

        if ($rating < 1 || $rating > 5) {
            $this->addFlash('error', 'Invalid rating. Please select between 1 and 5 stars.');
            return $this->redirectToRoute('app_product_detail', ['id' => $review->getProduct()->getId()]);
        }

        if (empty($feedback)) {
            $this->addFlash('error', 'Please provide feedback.');
            return $this->redirectToRoute('app_product_detail', ['id' => $review->getProduct()->getId()]);
        }

        $review->setRating($rating);
        $review->setFeedback($feedback);

        $entityManager->flush();

        $this->addFlash('success', 'Review updated successfully!');

        return $this->redirectToRoute('app_product_detail', ['id' => $review->getProduct()->getId()]);
    }

    #[Route('/delete/{id}', name: 'app_review_delete', methods: ['POST'])]
    public function delete(
        int $id,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $review = $reviewRepository->find($id);

        if (!$review) {
            throw $this->createNotFoundException('Review not found');
        }

        // Check if user owns this review
        if ($review->getUser()->getId() !== $this->getUser()->getId()) {
            throw $this->createAccessDeniedException('You cannot delete this review.');
        }

        $productId = $review->getProduct()->getId();

        $entityManager->remove($review);
        $entityManager->flush();

        $this->addFlash('success', 'Review deleted successfully.');

        return $this->redirectToRoute('app_product_detail', ['id' => $productId]);
    }
}
