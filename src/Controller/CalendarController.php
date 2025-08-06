<?php

namespace App\Controller;

use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function calendar(ReservationRepository $reservationRepository): Response
    {
        // Récupérer les réservations
        $reservations = $reservationRepository->findAll();
        $events = [];

        foreach ($reservations as $reservation) {
            $events[] = [
                'title' => $reservation->getBeneficiaryid()->getFirstname() . ' ' . $reservation->getBeneficiaryid()->getLastname(),
                'start' => $reservation->getStartDate()->format('Y-m-d') . 'T' . $reservation->getStartTime()->format('H:i:s'),
                'end' => $reservation->getEndDate()->format('Y-m-d') . 'T' . $reservation->getEndTime()->format('H:i:s'),
                'color' => '#d12bea'
            ];
        }

        return $this->render('calendar/index.html.twig', [
            'current_menu' => 'calendar',
            'events' => json_encode($events)
        ]);
    }
}
