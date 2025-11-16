<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryFixtures extends Fixture
{
    public const CATEGORY_ELECTRONICS = 'category_electronics';
    public const CATEGORY_CLOTHING = 'category_clothing';
    public const CATEGORY_BOOKS = 'category_books';
    public const CATEGORY_HOME = 'category_home';
    public const CATEGORY_SPORTS = 'category_sports';

    public function load(ObjectManager $manager): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets',
                'reference' => self::CATEGORY_ELECTRONICS
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel',
                'reference' => self::CATEGORY_CLOTHING
            ],
            [
                'name' => 'Books',
                'description' => 'Books and magazines',
                'reference' => self::CATEGORY_BOOKS
            ],
            [
                'name' => 'Home & Garden',
                'description' => 'Home improvement and garden supplies',
                'reference' => self::CATEGORY_HOME
            ],
            [
                'name' => 'Sports',
                'description' => 'Sports equipment and accessories',
                'reference' => self::CATEGORY_SPORTS
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = new Category();
            $category->setName($categoryData['name']);
            $category->setDescription($categoryData['description']);
            $manager->persist($category);

            // Add reference for use in ProductFixtures
            $this->addReference($categoryData['reference'], $category);
        }

        $manager->flush();
    }
}
