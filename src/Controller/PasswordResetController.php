<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class PasswordResetController extends AbstractController
{
    #[Route('/forgot-password', name: 'app_forgot_password')]
    public function forgotPassword(
        Request $request,
        EntityManagerInterface $entityManager,
        EmailService $emailService
    ): Response {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $user = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);

            if ($user) {
                // Generate reset token
                $token = bin2hex(random_bytes(32));
                $user->setResetToken($token);
                $user->setResetTokenExpiresAt(new \DateTime('+1 hour'));

                $entityManager->flush();

                // Send reset email
                try {
                    $emailService->sendPasswordResetEmail($user);
                    $this->addFlash('success', 'Password reset link has been sent to your email.');
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Could not send email. Please try again later.');
                }
            } else {
                // Don't reveal that the email doesn't exist for security
                $this->addFlash('success', 'If an account with that email exists, a password reset link has been sent.');
            }

            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/forgot_password.html.twig');
    }

    #[Route('/reset-password/{token}', name: 'app_reset_password')]
    public function resetPassword(
        string $token,
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $user = $entityManager->getRepository(User::class)->findOneBy(['resetToken' => $token]);

        if (!$user) {
            $this->addFlash('error', 'Invalid reset token.');
            return $this->redirectToRoute('app_forgot_password');
        }

        // Check if token has expired
        if ($user->getResetTokenExpiresAt() < new \DateTime()) {
            $this->addFlash('error', 'Reset token has expired. Please request a new one.');
            $user->setResetToken(null);
            $user->setResetTokenExpiresAt(null);
            $entityManager->flush();
            return $this->redirectToRoute('app_forgot_password');
        }

        if ($request->isMethod('POST')) {
            $password = $request->request->get('password');
            $confirmPassword = $request->request->get('confirm_password');

            if ($password !== $confirmPassword) {
                $this->addFlash('error', 'Passwords do not match.');
                return $this->render('security/reset_password.html.twig', [
                    'token' => $token
                ]);
            }

            if (strlen($password) < 6) {
                $this->addFlash('error', 'Password must be at least 6 characters long.');
                return $this->render('security/reset_password.html.twig', [
                    'token' => $token
                ]);
            }

            // Hash and set new password
            $user->setPassword(
                $passwordHasher->hashPassword($user, $password)
            );
            $user->setResetToken(null);
            $user->setResetTokenExpiresAt(null);

            $entityManager->flush();

            $this->addFlash('success', 'Your password has been reset successfully. You can now log in.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/reset_password.html.twig', [
            'token' => $token
        ]);
    }
}
