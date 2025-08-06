<?php

namespace App\Controller;

use App\Entity\Access;
use App\Form\AccessType;
use App\Repository\AccessRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccessController extends AbstractController
{
    #[Route('/access', name: 'app_access')]
    public function index(AccessRepository $accessRepository, Request $request): Response
    {
        $addaccess = new Access();
        $form = $this->createForm(AccessType::class, $addaccess);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $accessRepository->save($addaccess, true);
            $this->addFlash('success', "L'accès <strong>{$addaccess->getName()}</strong> a bien été enregistré");

            return $this->redirectToRoute('app_access');
        }

        $access = $accessRepository->findAll();
        $formEdit = [];
        foreach ($access as $accesss) {
            $formEdit[$accesss->getId()] = $this->createForm(AccessType::class, $accesss)->createView();
        }

        return $this->render('access/index.html.twig', [
            'controller_name' => 'AccessController',
            'current_menu' => 'access',
            'access' => $access,
            'form' => $form->createView(),
            'formedit' => $formEdit,
        ]);
    }

    #[Route('/access/edit/{id}', name: 'access_edit')]
    public function update(AccessRepository $accessRepository, Request $request, int $id): Response
    {
        $access = $accessRepository->find($id);

        if (!$access) {
            throw $this->createNotFoundException("Pas d'access avec cette ID : $id");
        }

        $form = $this->createForm(AccessType::class, $access);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $accessRepository->save($access, true);
            $this->addFlash('info', "L'accès <strong>{$access->getName()}</strong> a bien été modifié");
        }

        return $this->redirectToRoute('app_access');
    }

    #[Route('/access/delete/{id}', name: 'access_delete')]
    public function delete(AccessRepository $accessRepository, int $id): RedirectResponse
    {
        $access = $accessRepository->find($id);

        if (!$access) {
            throw $this->createNotFoundException("Pas d'accès avec cet ID : $id");
        }

        $accessRepository->remove($access, true);
        $this->addFlash('warning', "L'accès <strong>{$access->getName()}</strong> a bien été supprimé");

        return $this->redirectToRoute('app_access');
    }

    #[Route('/access/{id}', name: 'access_info')]
    public function info(AccessRepository $accessRepository, int $id): Response
    {
        $access = $accessRepository->find($id);

        if (!$access) {
            throw $this->createNotFoundException("Pas d'accès avec cet ID : $id");
        }

        $reservations = $access->getAccessid();

        return $this->render('access/info.html.twig', [
            'controller_name' => 'AccessController',
            'current_menu' => 'access',
            'access' => $access,
            'reservation' => $reservations,
        ]);
    }
}
