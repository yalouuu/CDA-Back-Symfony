<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Entity\User;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Service\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ArticleController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'title' => 'Tous les articles',
            'articles' => $articleRepository->findBy([], ['createdAt' => 'DESC']),
            'categories' => $categoryRepository->findAll(),
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_article_category', requirements: ['id' => '\d+'])]
    public function category(Category $category, ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        return $this->render('article/index.html.twig', [
            'title' => 'Catégorie : '.$category->getName(),
            'articles' => $articleRepository->findByCategory($category),
            'categories' => $categoryRepository->findAll(),
        ]);
    }

    #[Route('/article/{id}', name: 'app_article_show', requirements: ['id' => '\d+'])]
    public function show(Article $article): Response
    {
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }

    #[Route('/article/nouveau', name: 'app_article_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, ArticleService $articleService, #[CurrentUser] User $user): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $articleService->create($article, $user);

            $this->addFlash('success', 'Ton article est publié.');

            return $this->redirectToRoute('app_article_show', ['id' => $article->getId()]);
        }

        return $this->render('article/new.html.twig', [
            'form' => $form,
        ]);
    }
}