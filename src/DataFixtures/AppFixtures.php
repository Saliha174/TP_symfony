<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\User;
use App\Entity\Category;
use App\Entity\Post;
use App\Entity\Comment;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }
    public function load(ObjectManager $manager): void
    {
        // CATEGORIES
        $category1 = new Category();
        $category1->setName('Symfony');
        $category1->setDescription('Articles sur Symfony');
        $manager->persist($category1);

        $category2 = new Category();
        $category2->setName('PHP');
        $category2->setDescription('Articles PHP');
        $manager->persist($category2);

        // USERS
        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setCreatedAt(new \DateTime());
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'adminpass')
        );
        $manager->persist($admin);

        $user = new User();
        $user->setEmail('user@test.com');
        $user->setRoles(['ROLE_USER']);
        $user->setFirstName('Simple');
        $user->setLastName('User');
        $user->setCreatedAt(new \DateTime());
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'userpass')
        );
        $manager->persist($user);

        // POSTS
        $post1 = new Post();
        $post1->setTitle('Premier article Symfony');
        $post1->setContent('Contenu simple du premier article.');
        $post1->setPublishedAt(new \DateTime());
        $post1->setAuthor($admin);
        $post1->setCategory($category1);
        $manager->persist($post1);

        $post2 = new Post();
        $post2->setTitle('Premier article PHP');
        $post2->setContent('Contenu simple du deuxième article.');
        $post2->setPublishedAt(new \DateTime());
        $post2->setAuthor($admin);
        $post2->setCategory($category2);
        $manager->persist($post2);

        // COMMENTS
        $comment1 = new Comment();
        $comment1->setContent('Super article !');
        $comment1->setCreatedAt(new \DateTime());
        $comment1->setAuthor($user);
        $comment1->setPost($post1);
        $manager->persist($comment1);

        $comment2 = new Comment();
        $comment2->setContent('Merci pour les explications.');
        $comment2->setCreatedAt(new \DateTime());
        $comment2->setAuthor($user);
        $comment2->setPost($post2);
        $manager->persist($comment2);

        $manager->flush();
    }
}
