<?php

namespace App\Controller;

use App\Entity\Annonce;
use App\Service\GeoService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class AnnonceFilterController extends AbstractController
{
    #[Route('/filter-annonces', name: 'filter_annonces', methods: ['POST'])]
    public function filterAnnonces(Request $request, EntityManagerInterface $em, GeoService $geoService): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $userLocation = $data['user_location'] ?? null;
        $page = max(1, (int)($data['page'] ?? 1));
        $limit = max(1, (int)($data['limit'] ?? 10));
        $initialRadius = (float)($userLocation['search_radius_km'] ?? 20);
        $userLat = (float)($userLocation['latitude'] ?? 0);
        $userLon = (float)($userLocation['longitude'] ?? 0);

        if (!$userLocation || !$userLat || !$userLon || !$initialRadius) {
            return $this->json(['error' => 'Invalid user_location input'], 400);
        }

        // Obtenir la ville de l'utilisateur
        $userCity = $geoService->getCityFromCoordinates($userLat, $userLon);
        if (!$userCity) {
            return $this->json(['error' => 'Impossible de détecter la ville de l’utilisateur.'], 400);
        }

        // Charger toutes les annonces
        $annonces = $em->getRepository(Annonce::class)->findAll();

        $radiusToTry = [$initialRadius, 30]; // rayon initial + fallback
        $results = [];

        foreach ($radiusToTry as $radius) {
            foreach ($annonces as $annonce) {
                $lat = $annonce->getLatitude();
                $lon = $annonce->getLongitude();

                if (!$lat || !$lon) {
                    $city = $annonce->getCity();
                    if ($city) {
                        $coords = $geoService->getCoordinatesFromCity($city);
                        if ($coords) {
                            $lat = $coords['latitude'];
                            $lon = $coords['longitude'];
                        } else {
                            continue; // Ville introuvable
                        }
                    } else {
                        continue; // Annonce invalide
                    }
                }

                $distance = $this->haversineDistanceKm($userLat, $userLon, $lat, $lon);

                if ($distance <= $radius) {
                    $results[] = [
                        'id' => $annonce->getId(),
                        'title' => $annonce->getTitle(),
                        'latitude' => $lat,
                        'longitude' => $lon,
                        'city' => $annonce->getCity(),
                        'distance_km' => round($distance, 2),
                        'score' => round(1 / (1 + $distance), 4),
                    ];
                }
            }

            if (count($results) > 0) break; // arrêter si on a trouvé
        }

        // Trier par distance
        usort($results, fn($a, $b) => $a['distance_km'] <=> $b['distance_km']);

        // Pagination
        $total = count($results);
        $offset = ($page - 1) * $limit;
        $paginated = array_slice($results, $offset, $limit);

        return $this->json([
            'user_city' => $userCity,
            'page' => $page,
            'limit' => $limit,
            'total' => $total,
            'matching_annonces' => $paginated,
        ]);
    }

    private function haversineDistanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    #[Route('/annonces', name: 'get_annonces', methods: ['GET'])]
    public function getAnnonces(EntityManagerInterface $em): JsonResponse
    {
        $annonces = $em->getRepository(Annonce::class)->findAll();
        $data = array_map(function ($a) {
            return [
                'id' => $a->getId(),
                'title' => $a->getTitle(),
                'latitude' => $a->getLatitude(),
                'longitude' => $a->getLongitude(),
                'coverage_radius_km' => $a->getCoverageRadiusKm(),
                'city' => $a->getCity(),
            ];
        }, $annonces);
        return $this->json($data);
    }

    #[Route('/annonces/by-ids', name: 'annonces_by_ids', methods: ['POST'])]
    public function getAnnoncesByIds(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $ids = $data['ids'] ?? [];

        if (empty($ids) || !is_array($ids)) {
            return $this->json(['error' => 'No IDs provided'], 400);
        }

        $annonces = $em->getRepository(Annonce::class)->findBy(['id' => $ids]);

        $result = array_map(function ($annonce) {
            return [
                'id' => $annonce->getId(),
                'title' => $annonce->getTitle(),
                'latitude' => $annonce->getLatitude(),
                'longitude' => $annonce->getLongitude(),
                'coverage_radius_km' => $annonce->getCoverageRadiusKm(),
                'city' => $annonce->getCity(),
            ];
        }, $annonces);

        return $this->json($result);
    }

    
}
