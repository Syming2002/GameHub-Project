<?php

namespace App\Twig\Components;

use App\Repository\BoardGameRepository;
use App\Repository\CategoryRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class BoardGameFilter
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public ?string $category = null;

    public function __construct(
        private CategoryRepository $categoryRepository,
        private BoardGameRepository $boardGameRepository,
    ) {
    }

    public function getCategories(): array
    {
        return $this->categoryRepository->findBy([], ['categoryName' => 'ASC']);
    }

    public function getBoardGames(): array
    {
        return $this->boardGameRepository->findByCategoryName($this->category);
    }
}
