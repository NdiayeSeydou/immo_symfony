<?php

declare(strict_types=1);

namespace App\Controller\Member;

use App\Repository\BookingRepository;
use App\Repository\PropertyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/membre')]
#[IsGranted('ROLE_MEMBER')]
final class DashboardController extends AbstractController
{
    #[Route('', name: 'app_member_dashboard')]
    public function index(
        PropertyRepository $propertyRepository,
        BookingRepository $bookingRepository,
    ): Response {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        return $this->render('member/dashboard.html.twig', [
            'properties' => $propertyRepository->findByOwner($user),
            'bookings' => $bookingRepository->findForOwnerProperties($user),
        ]);
    }

    /** Tableau dédié : réservations sur les biens du membre. */
    #[Route('/reservations', name: 'app_member_bookings_manage')]
    public function reservations(BookingRepository $bookingRepository): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        return $this->render('member/reservations.html.twig', [
            'bookings' => $bookingRepository->findForOwnerProperties($user),
        ]);
    }
}
