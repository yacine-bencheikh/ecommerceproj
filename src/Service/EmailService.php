<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Twig\Environment;

class EmailService
{
    private MailerInterface $mailer;
    private Environment $twig;
    private UrlGeneratorInterface $urlGenerator;
    private string $fromEmail;

    public function __construct(
        MailerInterface $mailer,
        Environment $twig,
        UrlGeneratorInterface $urlGenerator
    ) {
        $this->mailer = $mailer;
        $this->twig = $twig;
        $this->urlGenerator = $urlGenerator;
        $this->fromEmail = 'noreply@ecommerce.com';
    }

    public function sendVerificationEmail(User $user): void
    {
        $verificationUrl = $this->urlGenerator->generate('app_verify_email', [
            'token' => $user->getVerificationToken()
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        $html = $this->twig->render('email/verification.html.twig', [
            'user' => $user,
            'verificationUrl' => $verificationUrl
        ]);

        $email = (new Email())
            ->from($this->fromEmail)
            ->to($user->getEmail())
            ->subject('Verify your email address')
            ->html($html);

        $this->mailer->send($email);
    }

    public function sendPasswordResetEmail(User $user): void
    {
        $resetUrl = $this->urlGenerator->generate('app_reset_password', [
            'token' => $user->getResetToken()
        ], UrlGeneratorInterface::ABSOLUTE_URL);

        $html = $this->twig->render('email/password_reset.html.twig', [
            'user' => $user,
            'resetUrl' => $resetUrl
        ]);

        $email = (new Email())
            ->from($this->fromEmail)
            ->to($user->getEmail())
            ->subject('Reset your password')
            ->html($html);

        $this->mailer->send($email);
    }

    public function sendOrderConfirmationEmail(User $user, $order): void
    {
        $html = $this->twig->render('email/order_confirmation.html.twig', [
            'user' => $user,
            'order' => $order
        ]);

        $email = (new Email())
            ->from($this->fromEmail)
            ->to($user->getEmail())
            ->subject('Order Confirmation #' . $order->getId())
            ->html($html);

        $this->mailer->send($email);
    }
}
