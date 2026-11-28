<?php

namespace App\Twig\Components;

use App\Repository\BookingRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class BookingSearch
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $partyGameName = "";


    public function __construct(private BookingRepository $bookingRepository) {
        
    }

    public function getBooking(): array {
        if ($this->partyGameName === "") {
            return $this->bookingRepository->findAll();
        }

        return $this->bookingRepository->searchByPartyGame($this->partyGameName);
    }
}
