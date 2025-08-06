<?php

namespace App\Controller;

use App\Entity\Beneficiary;
use App\Entity\Reservation;
use App\Repository\AccessRepository;
use App\Repository\BeneficiaryRepository;
use App\Repository\ReservationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\Routing\Annotation\Route;

#[AsController]
class RequestController extends AbstractController
{
    #[Route(path: '/api/request/{telephone}', name: 'app_request', methods: ['GET'])]
    public function getUserByTelephone(string $telephone, BeneficiaryRepository $beneficiaryRepository, ReservationRepository $reservationRepository): Response {
        $beneficiary = $beneficiaryRepository->findOneBy(['phone_number' => $telephone]);

        if (!$beneficiary) {
            return new Response('Numéro de téléphone invalide : ' . $telephone, Response::HTTP_NOT_FOUND);
        }

        $activeReservations = $reservationRepository->findActiveReservationsByBeneficiary($beneficiary->getId());
        $lastReservation = $reservationRepository->findLastReservationByBeneficiary($beneficiary->getId());

        $reservationData = '';
        $now = new \DateTime('now', new \DateTimeZone('Europe/Paris'));



        if (!empty($activeReservations)) {
            foreach ($activeReservations as $reservation) {
                $access = $reservation->getAccessid();
                $designation = $access ? $access->getName() : 'Unknown';

                $reservationData .= "
                                    <div>
                                        <p>Nous sommes le : {$now->format('d/m/Y H:i:s')}</p>
                                        <p>Date de début : {$reservation->getStartDate()->format('d-m-Y')}</p>
                                        <p>Date de fin : {$reservation->getEndDate()->format('d-m-Y')}</p>
                                        <p>Heure de début : {$reservation->getStartTime()->format('H:i')}</p>
                                        <p>Heure de fin : {$reservation->getEndTime()->format('H:i')}</p>
                                        <p>Cycle : {$reservation->getCycle()}</p>
                                        <p>Désignation de l'accès : {$designation}</p>
                                    </div>
                                    ";
            }
        } else {
            $reservationData =  "
<div>
                <p>Nous sommes le : {$now->format('d/m/Y H:i:s')}</p>
                <p>Aucune reservation active pour ce numero de telephone.</p>
</div>
            ";
        }

        $lastReservationData = '';
        if (!$activeReservations && $lastReservation) {
            $access = $lastReservation->getAccessid();
            $designation = $access ? $access->getName() : 'Unknown';

            $lastReservationData = "
                                    <div>
                                        <h3>Dernière Réservation :</h3>
                                        <p>Date de début : {$lastReservation->getStartDate()->format('d-m-Y')}</p>
                                        <p>Date de fin : {$lastReservation->getEndDate()->format('d-m-Y')}</p>
                                        <p>Heure de début : {$lastReservation->getStartTime()->format('H:i')}</p>
                                        <p>Heure de fin : {$lastReservation->getEndTime()->format('H:i')}</p>
                                        <p>Cycle : {$lastReservation->getCycle()}</p>
                                        <p>Désignation de l'accès : {$designation}</p>
                                    </div>
                                    ";
        }

        $htmlResponse = "
                        <div>
                            <p>Nom : {$beneficiary->getLastname()}</p>
                            <p>Prénom : {$beneficiary->getFirstname()}</p>
                            <p>Téléphone : {$telephone}</p>
                            {$reservationData}
                            {$lastReservationData}
                        </div>
                        ";

        return new Response($htmlResponse, Response::HTTP_OK, ['Content-Type' => 'text/html']);
    }

	 public function __invoke(string $telephone, BeneficiaryRepository $beneficiaryRepository, ReservationRepository $reservationRepository, AccessRepository $accessRepository): Response {
        return $this->getUserByTelephone($telephone, $beneficiaryRepository, $reservationRepository);
    }
}
