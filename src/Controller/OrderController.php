<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/orders')]
#[IsGranted('IS_AUTHENTICATED_FULLY')]
class OrderController extends AbstractController
{
    #[Route('/', name: 'app_orders')]
    public function index(OrderRepository $orderRepository): Response
    {
        $user = $this->getUser();
        $orders = $orderRepository->findBy(
            ['user' => $user],
            ['id' => 'DESC']
        );

        return $this->render('order/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/{id}', name: 'app_order_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id, OrderRepository $orderRepository): Response
    {
        $order = $orderRepository->find($id);

        if (!$order) {
            throw $this->createNotFoundException('Order not found');
        }

        // Check if user owns this order
        if ($order->getUser()->getId() !== $this->getUser()->getId()) {
            throw $this->createAccessDeniedException('You do not have access to this order.');
        }

        return $this->render('order/detail.html.twig', [
            'order' => $order,
        ]);
    }

    #[Route('/{id}/cancel', name: 'app_order_cancel', methods: ['POST'])]
    public function cancel(
        int $id,
        OrderRepository $orderRepository,
        EntityManagerInterface $entityManager
    ): Response {
        $order = $orderRepository->find($id);

        if (!$order) {
            throw $this->createNotFoundException('Order not found');
        }

        // Check if user owns this order
        if ($order->getUser()->getId() !== $this->getUser()->getId()) {
            throw $this->createAccessDeniedException('You do not have access to this order.');
        }

        // Only allow cancellation of pending orders
        if ($order->getStatus() !== 'pending') {
            $this->addFlash('error', 'This order cannot be cancelled.');
            return $this->redirectToRoute('app_order_detail', ['id' => $id]);
        }

        // Restore stock
        foreach ($order->getProducts() as $product) {
            $product->setStock($product->getStock() + 1); // Assuming quantity of 1
        }

        $order->setStatus('cancelled');
        $entityManager->flush();

        $this->addFlash('success', 'Order cancelled successfully.');

        return $this->redirectToRoute('app_orders');
    }
}
