<?php
// src/Entity/OrderList.php

namespace App\Entity;

use App\Repository\OrderListRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderListRepository::class)]
class OrderList
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToMany(mappedBy: 'orderList', targetEntity: Order::class)]
    private Collection $orders;

    #[ORM\Column]
    private int $count = 0;

    public function __construct()
    {
        $this->orders = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function setCount(int $count): static
    {
        $this->count = $count;

        return $this;
    }

    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    public function addOrder(Order $order): static
    {
        if (!$this->orders->contains($order)) {
            $this->orders->add($order);
            $order->setOrderList($this);
            $this->updateCount();
        }

        return $this;
    }

    public function removeOrder(Order $order): static
    {
        if ($this->orders->removeElement($order)) {
            // set the owning side to null (unless already changed)
            if ($order->getOrderList() === $this) {
                $order->setOrderList(null);
            }
            $this->updateCount();
        }

        return $this;
    }

    private function updateCount(): void
    {
        $this->count = $this->orders->count();
    }

    // Method from UML
    public function manages(): Collection
    {
        return $this->orders;
    }

    public function getOrderStatistics(): array
    {
        $pending = 0;
        $completed = 0;
        $cancelled = 0;

        foreach ($this->orders as $order) {
            switch ($order->getStatus()) {
                case 'pending':
                    $pending++;
                    break;
                case 'confirmed':
                case 'completed':
                    $completed++;
                    break;
                case 'cancelled':
                    $cancelled++;
                    break;
            }
        }

        return [
            'total' => $this->count,
            'pending' => $pending,
            'completed' => $completed,
            'cancelled' => $cancelled
        ];
    }
}
