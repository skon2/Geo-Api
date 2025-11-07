<?php

namespace App\Command;

use App\Entity\Annonce;
use App\Service\GeoService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[AsCommand(
    name: 'import:annonces',
    description: 'Importe les annonces depuis l’API externe e-changes.com',
)]
class ImportAnnoncesCommand extends Command
{
    private EntityManagerInterface $em;
    private HttpClientInterface $http;
    private GeoService $geoService;

    public function __construct(EntityManagerInterface $em, HttpClientInterface $http, GeoService $geoService)
    {
        parent::__construct();
        $this->em = $em;
        $this->http = $http;
        $this->geoService = $geoService;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $url = 'https://api.e-changes.com/api/service';
        $output->writeln("<info>🔄 Récupération des annonces depuis $url</info>");

        try {
            $response = $this->http->request('GET', $url);
            $data = $response->toArray();
        } catch (\Exception $e) {
            $output->writeln('<error>Erreur HTTP : ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }

        if (!isset($data['services']) || !is_array($data['services'])) {
            $output->writeln('<error>⚠️ Format invalide. Clé "services" absente.</error>');
            return Command::FAILURE;
        }

        $count = 0;
        $skipped = 0;

        foreach ($data['services'] as $item) {
            if (!isset($item['title'], $item['vendor']['city'])) {
                $skipped++;
                continue;
            }

            $title = $item['title'];
            $city = $item['vendor']['city'];

            // ✅ Éviter les doublons
            $existing = $this->em->getRepository(Annonce::class)->findOneBy([
                'title' => $title,
                'city' => $city,
            ]);

            if ($existing) {
                $output->writeln("⏩ Annonce déjà existante : $title ($city)");
                continue;
            }

            // 📍 Géocodage de la ville
            $coords = $this->geoService->getCoordinatesFromCity($city);
            if (!$coords) {
                $output->writeln("<comment>⚠️ Impossible de géocoder la ville : $city</comment>");
                $skipped++;
                continue;
            }

            // ✅ Créer et persister l’annonce
            $annonce = new Annonce();
            $annonce->setTitle($title);
            $annonce->setCity($city);
            $annonce->setLatitude($coords['lat']);
            $annonce->setLongitude($coords['lon']);
            $annonce->setCoverageRadiusKm(10); // Rayon par défaut

            $this->em->persist($annonce);
            $count++;
        }

        $this->em->flush();

        $output->writeln("<info>✅ $count annonces importées</info>");
        $output->writeln("<comment>🚫 $skipped annonces ignorées (incomplètes ou erreurs)</comment>");

        return Command::SUCCESS;
    }
}
