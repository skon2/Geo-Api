<?php
namespace App\Controller;

use App\Entity\Annonce;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MapController extends AbstractController
{
    #[Route('/map', name: 'map')]
    public function index(EntityManagerInterface $em): Response
    {
        // Récupérer toutes les annonces depuis la base de données
        $annonces = $em->getRepository(Annonce::class)->findAll();

        // Transformer les annonces en tableau simple pour Twig
        $annoncesArray = array_map(function($annonce) {
            return [
                'id' => $annonce->getId(),
                'latitude' => $annonce->getLatitude(),
                'longitude' => $annonce->getLongitude(),
                'coverage_radius_km' => $annonce->getCoverageRadiusKm(),
                'title' => $annonce->getTitle(),
            ];
        }, $annonces);

        // Valeurs par défaut pour la recherche utilisateur
        $userLocation = [
            'latitude' => 43.6047,
            'longitude' => 1.4442,
            'search_radius_km' => 10,
        ];

        return $this->render('map/index.html.twig', [
            'user_location' => $userLocation,
            'annonces' => $annoncesArray,
            'api_key' => $_ENV['API_KEY'] ?? 'supersecret123',
        ]);
    }

    #[Route('/search-map', name: 'search_map')]
    public function searchMap(): Response
    {
        return $this->render('map/search.html.twig', [
            'api_key' => $_ENV['API_KEY'] ?? 'supersecret123'
        ]);
    }
}
