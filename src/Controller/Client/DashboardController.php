<?php

declare(strict_types=1);

namespace App\Controller\Client;

use App\Entity\Favorite;
use App\Entity\Property;
use App\Repository\BookingRepository;
use App\Repository\FavoriteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/client')]
#[IsGranted('ROLE_CLIENT')]
final class DashboardController extends AbstractController
{
    #[Route('', name: 'app_client_dashboard')]
    public function index(
        FavoriteRepository $favoriteRepository,
        BookingRepository $bookingRepository,
    ): Response {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        return $this->render('client/dashboard.html.twig', [
            'favoriteCount' => \count($favoriteRepository->findByUser($user)),
            'bookingCount' => \count($bookingRepository->findForTenant($user)),
        ]);
    }

    #[Route('/favoris', name: 'app_client_favorites')]
    public function favorites(FavoriteRepository $favoriteRepository): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        return $this->render('client/favorites.html.twig', [
            'favorites' => $favoriteRepository->findByUser($user),
        ]);
    }

    #[Route('/mes-reservations', name: 'app_client_reservations')]
    public function reservations(BookingRepository $bookingRepository): Response
    {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        return $this->render('client/reservations.html.twig', [
            'bookings' => $bookingRepository->findForTenant($user),
        ]);
    }

    /** Ancienne URL conservée pour ne pas casser les favoris / liens externes. */
    #[Route('/locations', name: 'app_client_bookings_legacy')]
    public function legacyReservationsRedirect(): Response
    {
        return $this->redirectToRoute('app_client_reservations', [], Response::HTTP_FOUND);
    }

    #[Route('/favoris/toggle/{id}', name: 'app_client_favorite_toggle', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function toggleFavorite(
        Request $request,
        Property $property,
        FavoriteRepository $favoriteRepository,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();
        \assert($user instanceof \App\Entity\User);

        $tokenId = 'favorite_toggle_'.$property->getId();
        if (!$this->isCsrfTokenValid($tokenId, (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Jeton de sécurité invalide.');

            return $this->redirectToRoute('app_property_catalog');
        }

        $existing = $favoriteRepository->findOneByUserAndProperty($user, $property);
        if ($existing) {
            $em->remove($existing);
            $em->flush();
            $this->addFlash('success', 'Retiré des favoris.');
        } else {
            if (!$property->isVisibleInCatalog()) {
                $this->addFlash('error', 'Ce bien n’est pas disponible dans le catalogue public.');

                return $this->redirectToRoute('app_property_catalog');
            }

            $fav = new Favorite();
            $fav->setUser($user);
            $fav->setProperty($property);
            $em->persist($fav);
            $em->flush();
            $this->addFlash('success', 'Ajouté aux favoris.');
        }

        $target = $request->request->getString('_target');
        if ($target && str_starts_with($target, '/')) {
            return $this->redirect($target);
        }

        return $this->redirectToRoute('app_property_catalog');
    }
}
