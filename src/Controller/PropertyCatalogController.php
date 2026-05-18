<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\FavoriteRepository;
use App\Repository\PropertyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PropertyCatalogController extends AbstractController
{
    #[Route('/biens', name: 'app_property_catalog')]
    public function index(
        PropertyRepository $propertyRepository,
        FavoriteRepository $favoriteRepository,
    ): Response {
        $favoritedIds = [];
        $user = $this->getUser();
        if ($user instanceof User && $this->isGranted('ROLE_CLIENT')) {
            foreach ($favoriteRepository->findByUser($user) as $favorite) {
                $pid = $favorite->getProperty()?->getId();
                if ($pid !== null) {
                    $favoritedIds[$pid] = true;
                }
            }
        }

        return $this->render('property/catalog.html.twig', [
            'properties' => $propertyRepository->findPublishedCatalog(),
            'favoritedIds' => $favoritedIds,
        ]);
    }
}
