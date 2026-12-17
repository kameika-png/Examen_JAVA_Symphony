<?php
namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ReservationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $donnees = [
            ['SB-001', 'Awa Ndiaye', '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', 'en_attente'],
            ['SB-002', 'Modou Fall', '762223344', 'Bâche', 2, '2027-01-15', '2027-01-18', 'en_attente'],
            ['SB-003', 'Fatou Sarr', '783334455', 'Sono', 1, '2027-02-01', '2027-02-01', 'confirmee'],
            ['SB-004', 'Cheikh Ba', '704445566', 'Chaise', 80, '2027-01-10', '2027-01-14', 'confirmee'],
            ['SB-005', 'Khady Gueye', '775556677', 'Chaise', 40, '2027-03-01', '2027-03-04', 'rendue'],
        ];

        $materiels = [];

        foreach ($donnees as $ligne) {
            $client = new Client();
            $client->setNom($ligne[1]);
            $client->setTelephone($ligne[2]);

            $manager->persist($client);
            $nomMateriel = $ligne[3];

            if (!isset($materiels[$nomMateriel])) {

                $materiel = new Materiel();
                $materiel->setNom($nomMateriel);

                $manager->persist($materiel);

                $materiels[$nomMateriel] = $materiel;
            }

            $reservation = new Reservation();

            $reservation->setReference($ligne[0]);
            $reservation->setQuantite($ligne[4]);
            $reservation->setDu(new \DateTimeImmutable($ligne[5]));
            $reservation->setAu(new \DateTimeImmutable($ligne[6]));
            $reservation->setStatut($ligne[7]);
            $reservation->setClient($client);
            $reservation->setMateriel($materiels[$nomMateriel]);

            $manager->persist($reservation);
        }
        $manager->flush();
    }
}
