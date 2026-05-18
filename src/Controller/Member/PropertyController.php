<?php

declare(strict_types=1);

namespace App\Controller\Member;

use App\Entity\Image;
use App\Entity\Property;
use App\Enum\PropertyPublicationStatus;
use App\Form\PropertyFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * CRUD annonces côté membre (propriétaire) : création, édition, suppression.
 * Toute modification d’une annonce déjà publiée la repasse en attente de validation admin.
 */
#[Route('/membre/biens')]
#[IsGranted('ROLE_MEMBER')]
final class PropertyController extends AbstractController
{
    #[Route('/nouveau', name: 'app_member_property_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        $property = new Property();
        $property->setOwner($user);
        $property->setPublicationStatus(PropertyPublicationStatus::Pending);

        $form = $this->createForm(PropertyFormType::class, $property);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->attachImageFromUrl($form->get('photoUrl')->getData(), $property, $em);
            $em->persist($property);
            $em->flush();
            $this->addFlash('success', 'Annonce enregistrée : elle sera visible après validation par un administrateur.');

            return $this->redirectToRoute('app_member_dashboard');
        }

        return $this->render('member/property_form.html.twig', [
            'form' => $form,
            'title' => 'Nouvelle annonce',
        ]);
    }

    #[Route('/{id}/modifier', name: 'app_member_property_edit', requirements: ['id' => '\d+'])]
    public function edit(Request $request, Property $property, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        if ($property->getOwner()?->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(PropertyFormType::class, $property);
        if (!$request->isMethod('POST')) {
            $form->get('photoUrl')->setData($property->getImage()?->getPhoto());
        }
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($property->getPublicationStatus() === PropertyPublicationStatus::Published) {
                $property->setPublicationStatus(PropertyPublicationStatus::Pending);
            }
            $this->attachImageFromUrl($form->get('photoUrl')->getData(), $property, $em);
            $em->flush();
            $this->addFlash('success', 'Annonce mise à jour. Une nouvelle validation admin est requise si l’annonce était publiée.');

            return $this->redirectToRoute('app_member_dashboard');
        }

        return $this->render('member/property_form.html.twig', [
            'form' => $form,
            'title' => 'Modifier l’annonce',
        ]);
    }

    #[Route('/{id}/supprimer', name: 'app_member_property_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Property $property, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        if ($property->getOwner()?->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException();
        }

        $tokenId = 'delete_property_'.$property->getId();
        if (!$this->isCsrfTokenValid($tokenId, (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Jeton de sécurité invalide : suppression annulée.');

            return $this->redirectToRoute('app_member_dashboard');
        }

        $em->remove($property);
        $em->flush();
        $this->addFlash('success', 'L’annonce a été supprimée.');

        return $this->redirectToRoute('app_member_dashboard');
    }

    private function attachImageFromUrl(?string $photoUrl, Property $property, EntityManagerInterface $em): void
    {
        $photoUrl = $photoUrl !== null ? trim($photoUrl) : '';
        if ($photoUrl === '') {
            return;
        }

        $image = $property->getImage();
        if ($image) {
            $image->setPhoto($photoUrl);

            return;
        }

        $image = new Image();
        $image->setPhoto($photoUrl);
        $em->persist($image);
        $property->setImage($image);
    }
}
