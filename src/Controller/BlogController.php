<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\PostRepository;

final class BlogController extends AbstractController
{
    #[Route('/', name: 'blog_index')]
    public function index(): Response
    {
        return $this->render('blog/index.html.twig', [
            'controller_name' => 'BlogController',
        ]);
    }

    #[Route('/posts', name: 'post_list')]
    public function list(PostRepository $postRepository): Response
    {
        $posts = $postRepository->findAll();
        return $this->render('blog/list.html.twig', [
            'posts' => $posts,



        ]);
    }



    #[Route('/post/{id}', name: 'post_show', requirements: ['id' => '\d+'])]

    public function show(PostRepository $postRepository, int $id): Response
    {
        $post = $postRepository->find($id);
        // dd($post);

        return $this->render('blog/show.html.twig', [
            'post' => $post,
        ]);
    }
}
