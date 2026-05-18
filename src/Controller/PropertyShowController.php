<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Booking;
use App\Entity\Property;
use App\Entity\User;
use App\Enum\BookingStatus;
use App\Form\BookingFormType;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Fiche bien + réservation (formulaire réservé aux clients authentifiés).
 */
#[Route('/biens')]
final class PropertyShowController extends AbstractController
{
    #[Route('/{id<\d+>}', name: 'app_property_show', methods: ['GET'])]
    public function show(Property $property): Response
    {
        if (!$this->canView($property)) {
            throw $this->createNotFoundException();
        }

        $bookingForm = null;
        if ($this->isGranted('ROLE_CLIENT') && $property->isVisibleInCatalog()) {
            $booking = new Booking();
            $booking->setProperty($property);
            $booking->setTenant($this->getUser());
            \assert($booking->getTenant() instanceof User);
            $bookingForm = $this->createForm(BookingFormType::class, $booking, [
                'action' => $this->generateUrl('app_property_book', ['id' => $property->getId()]),
                'method' => 'POST',
            ]);
        }

        return $this->render('property/show.html.twig', [
            'property' => $property,
            'bookingForm' => $bookingForm,
        ]);
    }

    #[Route('/{id<\d+>}/reserver', name: 'app_property_book', methods: ['POST'])]
    #[IsGranted('ROLE_CLIENT')]
    public function book(
        Request $request,
        Property $property,
        EntityManagerInterface $em,
        BookingRepository $bookingRepository,
    ): Response {
        if (!$property->isVisibleInCatalog()) {
            throw $this->createNotFoundException();
        }

        $user = $this->getUser();
        \assert($user instanceof User);

        $booking = new Booking();
        $booking->setProperty($property);
        $booking->setTenant($user);
        $booking->setStatus(BookingStatus::Pending);

        $form = $this->createForm(BookingFormType::class, $booking);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            $this->addFlash('error', 'Merci de corriger les dates de réservation.');

            return $this->redirectToRoute('app_property_show', ['id' => $property->getId()]);
        }

        \assert($booking->getDateDebut() !== null && $booking->getDateFin() !== null);

        if ($bookingRepository->hasBlockingOverlap($property, $booking->getDateDebut(), $booking->getDateFin())) {
            $this->addFlash('error', 'Ces dates ne sont plus disponibles. Choisissez une autre période.');

            return $this->redirectToRoute('app_property_show', ['id' => $property->getId()]);
        }

        $em->persist($booking);
        $em->flush();

        $this->addFlash('success', 'Réservation enregistrée ! Elle apparaîtra comme « en attente » jusqu’à validation par un administrateur.');

        return $this->redirectToRoute('app_client_reservations');
    }

    private function canView(Property $property): bool
    {
        if ($property->isVisibleInCatalog()) {
            return true;
        }

        $user = $this->getUser();
        if (!$user instanceof User) {
            return false;
        }

        if ($this->isGranted('ROLE_ADMIN')) {
            return true;
        }

        return $this->isGranted('ROLE_MEMBER') && $property->getOwner()?->getId() === $user->getId();
    }
}
