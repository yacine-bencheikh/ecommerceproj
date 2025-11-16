<?php
// src/Entity/Mail.php

namespace App\Entity;

use App\Repository\MailRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MailRepository::class)]
class Mail
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $subject = null;

    #[ORM\Column(type: 'text')]
    private ?string $content = null;

    #[ORM\Column(length: 255)]
    private ?string $recipient = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $sent_at = null;

    #[ORM\ManyToOne(inversedBy: 'mails')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $recipientUser = null;

    public function __construct()
    {
        $this->sent_at = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSubject(): ?string
    {
        return $this->subject;
    }

    public function setSubject(string $subject): static
    {
        $this->subject = $subject;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getRecipient(): ?string
    {
        return $this->recipient;
    }

    public function setRecipient(string $recipient): static
    {
        $this->recipient = $recipient;

        return $this;
    }

    public function getSentAt(): ?\DateTimeImmutable
    {
        return $this->sent_at;
    }

    public function setSentAt(\DateTimeImmutable $sent_at): static
    {
        $this->sent_at = $sent_at;

        return $this;
    }

    public function getRecipientUser(): ?User
    {
        return $this->recipientUser;
    }

    public function setRecipientUser(?User $recipientUser): static
    {
        $this->recipientUser = $recipientUser;

        return $this;
    }

    // Methods from UML
    public function send_news_message(string $subject, string $content, User $recipient): bool
    {
        $this->subject = $subject;
        $this->content = $content;
        $this->recipientUser = $recipient;
        $this->recipient = $recipient->getEmail();

        // In real application, integrate with email service like SwiftMailer
        return true;
    }

    public function send_verify_email(User $recipient): bool
    {
        $this->subject = 'Verify Your Email Address';
        $this->content = 'Please click the link to verify your email address...';
        $this->recipientUser = $recipient;
        $this->recipient = $recipient->getEmail();

        return true;
    }

    public function send_reply_email(string $subject, string $content, User $recipient): bool
    {
        $this->subject = 'RE: ' . $subject;
        $this->content = $content;
        $this->recipientUser = $recipient;
        $this->recipient = $recipient->getEmail();

        return true;
    }

    public function notify_about_product(Product $product, User $recipient): bool
    {
        $this->subject = 'New Product Available: ' . $product->getName();
        $this->content = 'Check out our new product: ' . $product->getDescription();
        $this->recipientUser = $recipient;
        $this->recipient = $recipient->getEmail();

        return true;
    }
}
