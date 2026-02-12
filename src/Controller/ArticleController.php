<?php

namespace App\Controller;

use App\Entity\Post;
use App\Form\PostType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{   
    #[Route('/post', name: 'app_post')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $post = new Post();
        $form = $this->createForm(PostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $now = new \DateTimeImmutable();
            $post->setCreatedAt($now);
            $post->setUpdatedAt($now);

            $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $post->getTitle()), '-'));
            $post->setSlug($slug);
            
            $em->persist($post);
            $em->flush();

            return $this->redirectToRoute('app_post');
        }

        return $this->render('post/index.html.twig', ['form' => $form]);
    }
}
