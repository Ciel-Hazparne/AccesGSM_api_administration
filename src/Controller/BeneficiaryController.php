<?php

namespace App\Controller;

use App\Entity\Beneficiary;
use App\Form\BeneficiaryType;
use App\Repository\BeneficiaryRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class BeneficiaryController extends AbstractController
{
    #[Route('/beneficiary', name: 'app_beneficiary')]
    public function index(PaginatorInterface $paginator, BeneficiaryRepository $beneficiaryRepository, Request $request): Response {
        $addbeneficiary = new Beneficiary();

        $form = $this->createForm(BeneficiaryType::class, $addbeneficiary);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $beneficiaryRepository->save($addbeneficiary, true);
            $this->addFlash('success', "Le bénéficiaire <strong>{$addbeneficiary->getFirstname()} {$addbeneficiary->getLastname()}</strong> a bien été enregistré");
            return $this->redirectToRoute('app_beneficiary');
        }

        $beneficiary = $paginator->paginate(
            $beneficiaryRepository->findAll(),
            $request->query->getInt('page', 1),
            7
        );

        $formEdit = [];
        foreach ($beneficiary as $beneficiaries) {
            $formEdit[$beneficiaries->getId()] = $this->createForm(BeneficiaryType::class, $beneficiaries)->createView();
        }

        return $this->render('beneficiary/index.html.twig', [
            'controller_name' => 'BeneficiaryController',
            'current_menu' => 'beneficiary',
            'beneficiary' => $beneficiary,
            'form' => $form->createView(),
            'formedit' => $formEdit,
        ]);
    }

    #[Route('/beneficiary/edit/{id}', name: 'beneficiary_edit')]
    public function update(BeneficiaryRepository $beneficiaryRepository, Request $request, int $id): Response {
        $beneficiary = $beneficiaryRepository->find($id);

        if (!$beneficiary) {
            throw $this->createNotFoundException("Pas de bénéficiaire avec cet ID : " . $id);
        }

        $form = $this->createForm(BeneficiaryType::class, $beneficiary);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $beneficiaryRepository->save($beneficiary, true);
            $this->addFlash('info', "Le bénéficiaire <strong>{$beneficiary->getFirstname()} {$beneficiary->getLastname()}</strong> a bien été modifié");
        }

        return $this->redirectToRoute('app_beneficiary');
    }

    #[Route('/beneficiary/delete/{id}', name: 'beneficiary_delete')]
    public function delete(BeneficiaryRepository $beneficiaryRepository, int $id): RedirectResponse {
        $beneficiary = $beneficiaryRepository->find($id);

        if (!$beneficiary) {
            throw $this->createNotFoundException("Pas de bénéficiaire avec cet ID : " . $id);
        }

        $beneficiaryRepository->remove($beneficiary, true);
        $this->addFlash('warning', "Le bénéficiaire <strong>{$beneficiary->getFirstname()} {$beneficiary->getLastname()} {$beneficiary->getPhoneNumber()}</strong> a bien été supprimé");

        return $this->redirectToRoute('app_beneficiary');
    }

    #[Route('/beneficiary/{id}', name: 'beneficiary_info')]
    public function info(BeneficiaryRepository $beneficiaryRepository, int $id): Response
    {
        $beneficiary = $beneficiaryRepository->find($id);

        if (!$beneficiary) {
            throw $this->createNotFoundException("Pas de bénéficiaire avec cet ID : " . $id);
        }

        $reservations = $beneficiary->getBeneficiaryid();

        return $this->render('beneficiary/info.html.twig', [
            'controller_name' => 'BeneficiaryController',
            'current_menu' => 'beneficiary',
            'beneficiary' => $beneficiary,
            'reservation' => $reservations,
        ]);
    }
}
