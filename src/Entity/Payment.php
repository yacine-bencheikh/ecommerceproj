<?php
// src/Entity/Payment.php

namespace App\Entity;

use App\Repository\PaymentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PaymentRepository::class)]
class Payment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $mode = null;

    #[ORM\Column]
    private ?float $amount = null;

    #[ORM\Column(length: 50)]
    private string $status = 'pending';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $transaction_id = null;

    #[ORM\OneToOne(inversedBy: 'payment', targetEntity: Order::class, cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Order $order = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMode(): ?string
    {
        return $this->mode;
    }

    public function setMode(string $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): static
    {
        $this->amount = $amount;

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

    public function getTransactionId(): ?string
    {
        return $this->transaction_id;
    }

    public function setTransactionId(?string $transaction_id): static
    {
        $this->transaction_id = $transaction_id;

        return $this;
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(Order $order): static
    {
        $this->order = $order;

        return $this;
    }

    // Methods from UML
    public function processPayment(): bool
    {
        // Simulate payment processing
        if ($this->amount > 0) {
            $this->status = 'completed';
            $this->transaction_id = 'TXN_' . uniqid();
            return true;
        }
        $this->status = 'failed';
        return false;
    }

    public function refundPayment(): bool
    {
        if ($this->status === 'completed') {
            $this->status = 'refunded';
            return true;
        }
        return false;
    }

    public function getStatusValue(): string
    {
        return $this->status;
    }
}
