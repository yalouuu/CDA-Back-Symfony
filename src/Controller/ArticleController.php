<?php

namespace App\Controller;

use App\Entity\Article;
use App\Entity\Category;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Service\ArticleService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ArticleController extends AbstractController
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private CategoryRepository $categoryRepository,
        private ArticleService $articleService,
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('article/index.html.twig', [
            'title' => 'Tous les articles',
            'articles' => $this->articleRepository->findBy([], ['createdAt' => 'DESC']),
            'categories' => $this->categoryRepository->findAll(),
        ]);
    }

    #[Route('/categorie/{id}', name: 'app_article_category')]
    public function category(Category $category): Response
    {
        return $this->render('article/index.html.twig', [
            'title' => 'Catégorie : '.$category->getName(),
            'articles' => $this->articleRepository->findByCategory($category),
            'categories' => $this->categoryRepository->findAll(),
        ]);
    }

    #[Route('/mes-articles', name: 'app_article_mine')]
    #[IsGranted('ROLE_USER')]
    public function mine(): Response
    {
        return $this->render('article/mine.html.twig', [
            'articles' => $this->articleRepository->findByAuthor($this->getUser()),
        ]);
    }

    #[Route('/article/nouveau', name: 'app_article_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->articleService->create($article, $this->getUser());
            $this->addFlash('success', 'Ton article est publié.');

            return $this->redirectToRoute('app_article_mine');
        }

        return $this->render('article/new.html.twig', ['form' => $form]);
    }

    #[Route('/article/{id}', name: 'app_article_show')]
    public function show(Article $article): Response
    {
        return $this->render('article/show.html.twig', ['article' => $article]);
    }

    #[Route('/article/{id}/modifier', name: 'app_article_edit')]
    #[IsGranted('ARTICLE_EDIT', 'article')]
    public function edit(Article $article, Request $request): Response
    {
        $form = $this->createForm(ArticleType::class, $article);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->articleService->update();
            $this->addFlash('success', "L'article est modifié.");

            return $this->redirectToRoute('app_home');
        }

        return $this->render('article/edit.html.twig', ['form' => $form]);
    }

    #[Route('/article/{id}/supprimer', name: 'app_article_delete', methods: ['POST'])]
    #[IsGranted('ARTICLE_EDIT', 'article')]
    public function delete(Article $article, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete-article', $request->request->getString('_token'))) {
            $this->articleService->delete($article);
            $this->addFlash('success', "L'article est supprimé.");
        } else {
            $this->addFlash('error', 'La suppression a échoué, réessaie.');
        }

        return $this->redirectToRoute('app_home');
    }
}