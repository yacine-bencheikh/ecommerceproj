<?php
// src/Entity/Order.php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: '`order`')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $totalPrice = null;

    #[ORM\Column(length: 50)]
    private string $status = 'pending';

    #[ORM\ManyToOne(inversedBy: 'orders')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToMany(targetEntity: Product::class, inversedBy: 'orders')]
    #[ORM\JoinTable(name: 'order_products')]
    private Collection $products;

    #[ORM\OneToOne(mappedBy: 'order', targetEntity: Payment::class, cascade: ['persist', 'remove'])]
    private ?Payment $payment = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?OrderList $orderList = null;

    public function __construct()
    {
        $this->products = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTotalPrice(): ?float
    {
        return $this->totalPrice;
    }

    public function setTotalPrice(float $totalPrice): static
    {
        $this->totalPrice = $totalPrice;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    /**
     * @return Collection<int, Product>
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function addProduct(Product $product): static
    {
        if (!$this->products->contains($product)) {
            $this->products->add($product);
        }

        return $this;
    }

    public function removeProduct(Product $product): static
    {
        $this->products->removeElement($product);

        return $this;
    }

    public function getPayment(): ?Payment
    {
        return $this->payment;
    }

    public function setPayment(Payment $payment): static
    {
        // set the owning side of the relation if necessary
        if ($payment->getOrder() !== $this) {
            $payment->setOrder($this);
        }

        $this->payment = $payment;

        return $this;
    }

    public function getOrderList(): ?OrderList
    {
        return $this->orderList;
    }

    public function setOrderList(?OrderList $orderList): static
    {
        $this->orderList = $orderList;

        return $this;
    }

    // Methods from UML
    public function confirmOrder(): bool
    {
        $this->status = 'confirmed';
        return true;
    }

    public function cancelOrder(): bool
    {
        $this->status = 'cancelled';
        return true;
    }

    public function updateOrder(string $newStatus): bool
    {
        $this->status = $newStatus;
        return true;
    }

    public function getOrder(): array
    {
        $products = [];
        foreach ($this->products as $product) {
            $products[] = $product->show_product();
        }

        return [
            'id' => $this->id,
            'total_price' => $this->totalPrice,
            'status' => $this->status,
            'user' => $this->user->getName(),
            'products' => $products
        ];
    }

    public function calculateTotal(): void
    {
        $total = 0;
        foreach ($this->products as $product) {
            $total += $product->getPrice();
        }
        $this->totalPrice = $total;
    }
}
