<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Form\ReservationType;
use App\Repository\ReservationRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Annotation\Route;

class ReservationController extends AbstractController
{
    #[Route('/reservation', name: 'app_reservation')]
    public function index(PaginatorInterface $paginator, ReservationRepository $reservationRepository, Request $request, SessionInterface $session): Response
    {
        $addreservation = new Reservation();

        if ($session->has('reservation')) {
            $addreservation = $session->get('reservation');
        }

        $form = $this->createForm(ReservationType::class, $addreservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $addreservation = $form->getData();

            $overlappingReservations = $reservationRepository->findOverlappingReservations(
                $addreservation->getStartDate(),
                $addreservation->getEndDate(),
                $addreservation->getStartTime(),
                $addreservation->getEndTime(),
                $addreservation->getAccessid(),
		$addreservation->getBeneficiaryid()
            );

            if (!empty($overlappingReservations)) {
                $overlapMessage = "Chevauchement détecté avec les réservations suivantes :<br>";
                foreach ($overlappingReservations as $overlap) {
                    $overlapMessage .= sprintf(
                        "- Réservation #%d : %s à %s du %s au %s<br>",
                        $overlap->getId(),
                        $overlap->getStartTime()->format('H:i:s'),
                        $overlap->getEndTime()->format('H:i:s'),
                        $overlap->getStartDate()->format('d/m/Y'),
                        $overlap->getEndDate()->format('d/m/Y')
                    );
                }

                $this->addFlash('warning', $overlapMessage);
                $session->set('reservation', $addreservation);
            } else {
                $session->remove('reservation');
                $reservationRepository->save($addreservation, true);
                $this->addFlash('success', "La réservation a bien été enregistrée.");
                return $this->redirectToRoute('app_reservation');
            }
        }

        $reservation = $paginator->paginate(
            $reservationRepository->findAllOrderedByIdDesc(),
            $request->query->getInt('page', 1),
            7
        );

        $formEdit = [];
        foreach ($reservation as $reservations) {
            $formEdit[$reservations->getId()] = $this->createForm(ReservationType::class, $reservations)->createView();
        }

        return $this->render('reservation/index.html.twig', [
            'controller_name' => 'ReservationController',
            'current_menu' => 'reservation',
            'reservation' => $reservation,
            'form' => $form->createView(),
            'formedit' => $formEdit,
        ]);
    }

    #[Route('/reservation/confirm', name: 'app_reservation_confirm', methods: ['POST'])]
    public function confirmReservation(SessionInterface $session, ReservationRepository $reservationRepository): Response
    {
        if ($session->has('reservation')) {
            $reservation = $session->get('reservation');
            $reservationRepository->save($reservation, true);
            $session->remove('reservation');
            $this->addFlash('success', "Réservation ajoutée malgré le chevauchement.");
        }

        return $this->redirectToRoute('app_reservation');
    }

    #[Route('/reservation/cancel', name: 'app_reservation_cancel')]
    public function cancelReservation(SessionInterface $session): Response
    {
        if ($session->has('reservation')) {
            $session->remove('reservation');
            $this->addFlash('info', "La réservation a été annulée.");
        }

        return $this->redirectToRoute('app_reservation');
    }

    #[Route('/reservation/edit/{id}', name: 'reservation_edit')]
    public function update(ReservationRepository $reservationRepository, Request $request, int $id): Response
    {
        $reservation = $reservationRepository->find($id);

        if (!$reservation) {
            throw $this->createNotFoundException("Pas de réservation avec l'ID : " . $id);
        }

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $reservationRepository->save($reservation, true);
            $this->addFlash('info', "La réservation a bien été modifiée");
        }

        return $this->redirectToRoute('app_reservation');
    }

    #[Route('/reservation/delete/{id}', name: 'reservation_delete')]
    public function delete(ReservationRepository $reservationRepository, int $id): RedirectResponse
    {
        $reservation = $reservationRepository->find($id);

        if ($reservation) {
            $reservationRepository->remove($reservation, true);
            $this->addFlash('warning', "La réservation a bien été supprimée");
        }

        return $this->redirectToRoute('app_reservation');
    }

    #[Route('/reservation/{id}', name: 'reservation_info')]
    public function info(ReservationRepository $reservationRepository, int $id): Response
    {
        $reservation = $reservationRepository->find($id);
        $access = $reservation?->getAccessid();
        $beneficiary = $reservation?->getBeneficiaryid();

        return $this->render('reservation/info.html.twig', [
            'controller_name' => 'ReservationController',
            'current_menu' => 'reservation',
            'reservation' => $reservation,
            'beneficiary' => $beneficiary,
            'access' => $access,
        ]);
    }
}
