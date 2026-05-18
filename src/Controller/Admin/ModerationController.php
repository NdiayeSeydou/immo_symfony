<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Booking;
use App\Entity\Property;
use App\Enum\BookingStatus;
use App\Enum\PropertyPublicationStatus;
use App\Repository\BookingRepository;
use App\Repository\PropertyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Modération : validation / refus / suppression des annonces et réservations.
 */
#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class ModerationController extends AbstractController
{
    #[Route('/annonces', name: 'app_admin_properties')]
    public function properties(PropertyRepository $propertyRepository): Response
    {
        return $this->render('admin/properties.html.twig', [
            'properties' => $propertyRepository->findAllForAdmin(),
        ]);
    }

    #[Route('/reservations', name: 'app_admin_bookings')]
    public function bookings(BookingRepository $bookingRepository): Response
    {
        return $this->render('admin/bookings.html.twig', [
            'bookings' => $bookingRepository->findAllForAdmin(),
        ]);
    }

    #[Route('/annonces/{id}/publier', name: 'app_admin_property_publish', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function publishProperty(Request $request, Property $property, EntityManagerInterface $em): Response
    {
        $this->assertCsrf('admin_property_publish_'.$property->getId(), $request);

        $property->setPublicationStatus(PropertyPublicationStatus::Published);
        $em->flush();
        $this->addFlash('success', 'L’annonce est maintenant publiée dans le catalogue.');

        return $this->redirectToRoute('app_admin_properties');
    }

    #[Route('/annonces/{id}/rejeter', name: 'app_admin_property_reject', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function rejectProperty(Request $request, Property $property, EntityManagerInterface $em): Response
    {
        $this->assertCsrf('admin_property_reject_'.$property->getId(), $request);

        $property->setPublicationStatus(PropertyPublicationStatus::Rejected);
        $em->flush();
        $this->addFlash('success', 'L’annonce a été marquée comme refusée (non visible catalogue).');

        return $this->redirectToRoute('app_admin_properties');
    }

    #[Route('/annonces/{id}/supprimer', name: 'app_admin_property_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function deleteProperty(Request $request, Property $property, EntityManagerInterface $em): Response
    {
        $this->assertCsrf('admin_property_delete_'.$property->getId(), $request);

        $em->remove($property);
        $em->flush();
        $this->addFlash('success', 'L’annonce a été supprimée définitivement.');

        return $this->redirectToRoute('app_admin_properties');
    }

    #[Route('/reservations/{id}/confirmer', name: 'app_admin_booking_confirm', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function confirmBooking(Request $request, Booking $booking, EntityManagerInterface $em, BookingRepository $bookingRepository): Response
    {
        $this->assertCsrf('admin_booking_confirm_'.$booking->getId(), $request);

        $property = $booking->getProperty();
        if ($property === null || $booking->getDateDebut() === null || $booking->getDateFin() === null) {
            $this->addFlash('error', 'Réservation invalide.');

            return $this->redirectToRoute('app_admin_bookings');
        }

        if ($bookingRepository->hasBlockingOverlap(
            $property,
            $booking->getDateDebut(),
            $booking->getDateFin(),
            $booking->getId(),
        )) {
            $this->addFlash('error', 'Impossible de confirmer : la période chevauche une autre réservation active.');

            return $this->redirectToRoute('app_admin_bookings');
        }

        $booking->setStatus(BookingStatus::Confirmed);
        $em->flush();
        $this->addFlash('success', 'Réservation confirmée.');

        return $this->redirectToRoute('app_admin_bookings');
    }

    #[Route('/reservations/{id}/rejeter', name: 'app_admin_booking_reject', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function rejectBooking(Request $request, Booking $booking, EntityManagerInterface $em): Response
    {
        $this->assertCsrf('admin_booking_reject_'.$booking->getId(), $request);

        $booking->setStatus(BookingStatus::Rejected);
        $em->flush();
        $this->addFlash('success', 'Réservation refusée (créneaux à nouveau libres).');

        return $this->redirectToRoute('app_admin_bookings');
    }

    #[Route('/reservations/{id}/supprimer', name: 'app_admin_booking_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function deleteBooking(Request $request, Booking $booking, EntityManagerInterface $em): Response
    {
        $this->assertCsrf('admin_booking_delete_'.$booking->getId(), $request);

        $em->remove($booking);
        $em->flush();
        $this->addFlash('success', 'Réservation supprimée.');

        return $this->redirectToRoute('app_admin_bookings');
    }

    private function assertCsrf(string $tokenId, Request $request): void
    {
        if (!$this->isCsrfTokenValid($tokenId, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }
    }
}
