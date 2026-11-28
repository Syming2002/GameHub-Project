<?php

namespace App\Twig\Components;

use App\Entity\PartyGame;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class PartyGameCard
{
    public PartyGame $partyGame;

    
}
