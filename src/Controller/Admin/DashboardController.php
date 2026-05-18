<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Repository\BookingRepository;
use App\Repository\PropertyRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
final class DashboardController extends AbstractController
{
    #[Route('', name: 'app_admin_dashboard')]
    public function index(
        UserRepository $userRepository,
        PropertyRepository $propertyRepository,
        BookingRepository $bookingRepository,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'userCount' => $userRepository->count([]),
            'propertyCount' => $propertyRepository->count([]),
            'bookingCount' => $bookingRepository->count([]),
            'users' => $userRepository->findBy([], ['id' => 'DESC'], 12),
        ]);
    }
}
