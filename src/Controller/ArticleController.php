<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ArticleController extends AbstractController
{
    public function __construct(
        private readonly ArticleRepository $article_repository,
        private readonly EntityManagerInterface $entity_manager
    ){}

    #[Route('/article', name: 'article_index')]
    public function index(): Response
    {
        $articles = $this->article_repository->findAll();

        return $this->render('article/index.html.twig', [
            'articles' => $articles,
        ]);
    }

    #[Route('/article/{id}', name: 'article_show', requirements:['id'=>'\d+'])]
    public function show(Article $article): Response
    {
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/article/{id}/edit', name: 'article_edit', requirements:['id'=>'\d+'])]
    public function edit(Article $article, Request $request): Response
    {

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            $article->setUpdatedAt(new \DateTimeImmutable());

            $this->entity_manager->flush();

            $this->addFlash(
                'notice',
                'Article updated successfully!'
            );

            return $this->redirectToRoute('article_show', ['id' => $article->getId()]);
        }

        return $this->render('article/edit.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/article/create', name: 'article_create')]
    public function create(Request $request): Response
    {
        $article = new Article();

        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid())
        {
            $article->setCreatedAt(new \DateTimeImmutable());
            $article->setUpdatedAt(new \DateTimeImmutable());

            $this->entity_manager->persist($article);

            $this->entity_manager->flush();

            $this->addFlash(
                'notice',
                'Article created successfully!'
            );

            return $this->redirectToRoute('article_index');
        }

        return $this->render('article/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/article/{id}/delete', name: 'article_delete')]
    public function delete(Article $article, Request $request): Response
    {
        if ($request->isMethod('POST')) {

            $this->entity_manager->remove($article);

            $this->entity_manager->flush();

             $this->addFlash(
                'notice',
                'Article deleted successfully!'
            );

            return $this->redirectToRoute('article_index');
        }
        
        return $this->render('article/delete.html.twig', [
            'article' => $article,
        ]);
    }
}
