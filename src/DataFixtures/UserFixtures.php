<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create test user
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setName('Test User');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
        $user->setIsVerified(true);
        $user->setRole('customer');
        $user->setAddress('123 Main St, City, Country');
        $user->setPhone('+1234567890');
        $manager->persist($user);

        // Create admin user
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setName('Admin User');
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $admin->setIsVerified(true);
        $admin->setRole('admin');
        $admin->setAddress('456 Admin Ave, City, Country');
        $admin->setPhone('+0987654321');
        $manager->persist($admin);

        // Create verified customer
        $customer = new User();
        $customer->setEmail('customer@example.com');
        $customer->setName('John Doe');
        $customer->setPassword($this->passwordHasher->hashPassword($customer, 'customer123'));
        $customer->setIsVerified(true);
        $customer->setRole('customer');
        $customer->setAddress('789 Customer Rd, City, Country');
        $customer->setPhone('+1122334455');
        $manager->persist($customer);

        $manager->flush();
    }
}
