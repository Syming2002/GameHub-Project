<?php

namespace App\Twig\Components;

use App\Entity\Booking;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class BookingCard
{
    public Booking $booking;

    
}
