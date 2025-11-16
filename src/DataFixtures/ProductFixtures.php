<?php

namespace App\DataFixtures;

use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ProductFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $products = [
            // Electronics - [name, description, price, stock, category, imageUrl]
            ['Laptop Pro 15"', 'High-performance laptop with 16GB RAM', 999.99, 10, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop'],
            ['Smartphone X12', 'Latest model smartphone with 5G', 699.99, 15, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=300&fit=crop'],
            ['Wireless Headphones', 'Noise-canceling Bluetooth headphones', 199.99, 20, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop'],
            ['Smart Watch Ultra', 'Fitness tracking smartwatch', 249.99, 18, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop'],
            ['Tablet 10"', '10-inch tablet with stylus', 399.99, 14, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1561154464-82e9adf32764?w=400&h=300&fit=crop'],
            ['Wireless Earbuds', 'True wireless earbuds with charging case', 129.99, 30, CategoryFixtures::CATEGORY_ELECTRONICS, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&h=300&fit=crop'],

            // Clothing
            ['Cotton T-Shirt', 'Comfortable 100% cotton t-shirt', 19.99, 50, CategoryFixtures::CATEGORY_CLOTHING, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=300&fit=crop'],
            ['Blue Jeans', 'Classic blue denim jeans', 49.99, 30, CategoryFixtures::CATEGORY_CLOTHING, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&h=300&fit=crop'],
            ['Running Shoes', 'Comfortable athletic running shoes', 79.99, 35, CategoryFixtures::CATEGORY_CLOTHING, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=300&fit=crop'],
            ['Winter Jacket', 'Warm winter jacket with hood', 149.99, 12, CategoryFixtures::CATEGORY_CLOTHING, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=300&fit=crop'],
            ['Sport Sneakers', 'Casual sport sneakers', 89.99, 25, CategoryFixtures::CATEGORY_CLOTHING, 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=400&h=300&fit=crop'],

            // Books
            ['The Great Novel', 'Bestselling fiction novel', 14.99, 100, CategoryFixtures::CATEGORY_BOOKS, 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=300&fit=crop'],
            ['Cookbook Deluxe', 'Collection of delicious recipes', 24.99, 25, CategoryFixtures::CATEGORY_BOOKS, 'https://images.unsplash.com/photo-1589998059171-988d887df646?w=400&h=300&fit=crop'],
            ['Programming Guide', 'Learn programming from scratch', 39.99, 40, CategoryFixtures::CATEGORY_BOOKS, 'https://images.unsplash.com/photo-1516116216624-53e697fedbea?w=400&h=300&fit=crop'],
            ['Mystery Thriller', 'Page-turning mystery thriller', 16.99, 60, CategoryFixtures::CATEGORY_BOOKS, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&h=300&fit=crop'],

            // Home & Garden
            ['Garden Tools Set', 'Complete gardening tools kit', 89.99, 12, CategoryFixtures::CATEGORY_HOME, 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400&h=300&fit=crop'],
            ['Coffee Maker', 'Automatic programmable coffee maker', 89.99, 16, CategoryFixtures::CATEGORY_HOME, 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?w=400&h=300&fit=crop'],
            ['Kitchen Blender', 'High-speed blender for smoothies', 69.99, 20, CategoryFixtures::CATEGORY_HOME, 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=400&h=300&fit=crop'],
            ['Vacuum Cleaner', 'Powerful cordless vacuum', 199.99, 8, CategoryFixtures::CATEGORY_HOME, 'https://images.unsplash.com/photo-1558317374-067fb5f30001?w=400&h=300&fit=crop'],

            // Sports
            ['Tennis Racket', 'Professional tennis racket', 129.99, 8, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1617883861744-bbc0f9d67f59?w=400&h=300&fit=crop'],
            ['Yoga Mat Premium', 'Non-slip yoga mat with bag', 34.99, 40, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=400&h=300&fit=crop'],
            ['Dumbbell Set', '20kg adjustable dumbbell set', 99.99, 15, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=400&h=300&fit=crop'],
            ['Basketball', 'Official size basketball', 29.99, 25, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=400&h=300&fit=crop'],
            ['Soccer Ball', 'Professional soccer ball', 34.99, 30, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aae?w=400&h=300&fit=crop'],
            ['Travel Backpack', 'Durable 40L travel backpack', 59.99, 22, CategoryFixtures::CATEGORY_SPORTS, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop'],
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData[0]);
            $product->setDescription($productData[1]);
            $product->setPrice($productData[2]);
            $product->setStock($productData[3]);
            $product->setIsAvailable(true);
            $product->setImageUrl($productData[5] ?? null);

            // Get category reference
            $category = $this->getReference($productData[4], \App\Entity\Category::class);
            $product->setCategoryEntity($category);
            $product->setCategory($category->getName());

            $manager->persist($product);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CategoryFixtures::class,
        ];
    }
}
