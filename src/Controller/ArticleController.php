<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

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
}