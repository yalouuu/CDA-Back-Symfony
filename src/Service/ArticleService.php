<?php

namespace App\Service;

use App\Entity\Article;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class ArticleService
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function create(Article $article, User $author): void
    {
        $article->setAuthor($author);
        $article->setCreatedAt(new \DateTimeImmutable());

        $this->entityManager->persist($article);
        $this->entityManager->flush();
    }

    public function update(): void
    {
        $this->entityManager->flush();
    }

    public function delete(Article $article): void
    {
        $this->entityManager->remove($article);
        $this->entityManager->flush();
    }
}