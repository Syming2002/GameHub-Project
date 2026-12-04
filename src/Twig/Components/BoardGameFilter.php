<?php

namespace App\Twig\Components;

use App\Repository\CategoryRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class BoardGameFilter
{
    use DefaultActionTrait;

    public function __construct(private CategoryRepository $categoryRepository) {
        
    }

    public function getCategory(): array {
        return $this->categoryRepository->findAll();
    }
}
