<?php

namespace App\Command;

use App\Entity\Location;
use App\Entity\WeatherData;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:inject-data',
    description: 'Wstrzykuje początkowe dane Location, WeatherData i User do bazy.',
)]
class InjectInitialDataCommand extends Command
{
    private $entityManager;
    private $passwordHasher;

    // Wstrzyknięcie EntityManagera i Hashera przez konstruktor (Dependency Injection)
    public function __construct(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher)
    {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->passwordHasher = $passwordHasher;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Wstrzykiwanie danych startowych do bazy...');

        // Zmienione na \DateTime, aby pasowało do typu w encji WeatherData
        $today = new \DateTime('now');

        // --- 1. TWORZENIE LOKALIZACJI ---
        $io->section('Tworzenie lokalizacji (Location)');

        $szczecin = new Location();
        $szczecin->setCity('Szczecin')->setCountry('PL')->setLatitude(53.4289)->setLongitude(14.5530);
        $this->entityManager->persist($szczecin);
        $io->writeln(' - Szczecin utworzony.');

        $police = new Location();
        $police->setCity('Police')->setCountry('PL')->setLatitude(53.5521)->setLongitude(14.5718);
        $this->entityManager->persist($police);
        $io->writeln(' - Police utworzone.');


        // --- 2. TWORZENIE DANYCH POGODOWYCH ---
        $io->section('Tworzenie danych pogodowych (WeatherData)');

        $dataSzczecin = new WeatherData();
        $dataSzczecin->setLocation($szczecin);
        $dataSzczecin->setDate($today);
        $dataSzczecin->setTemperature(18.5)->setUvIndex(3)->setPrecipitationProbability(20);
        $dataSzczecin->setCloudCoverLevel(40)->setWindSpeed(15.2)->setHumidity(65);
        $this->entityManager->persist($dataSzczecin);
        $io->writeln(' - Dane dla Szczecina gotowe.');

        $dataPolice = new WeatherData();
        $dataPolice->setLocation($police);
        // Używamy \DateTime::modify(), który jest dostępny w modyfikowalnym DateTime
        $dataPolice->setDate((clone $today)->modify('+1 hour'));
        $dataPolice->setTemperature(17.9)->setUvIndex(4)->setPrecipitationProbability(10);
        $dataPolice->setCloudCoverLevel(25)->setWindSpeed(12.0)->setHumidity(70);
        $this->entityManager->persist($dataPolice);
        $io->writeln(' - Dane dla Polic gotowe.');


        // --- 3. TWORZENIE UŻYTKOWNIKA I RELACJI N:M ---
        $io->section('Tworzenie użytkownika i relacji');

        $userAdmin = new User();
        $userAdmin->setUsername('tester_admin');
        $userAdmin->setPassword($this->passwordHasher->hashPassword($userAdmin, 'pass1234'));
        $userAdmin->setRoles(['ROLE_USER', 'ROLE_ADMIN']);

        // Relacja N:M: Użytkownik obserwuje obie lokalizacje
        $userAdmin->addFavoriteLocation($szczecin);
        $userAdmin->addFavoriteLocation($police);
        $this->entityManager->persist($userAdmin);
        $io->writeln(' - Użytkownik tester_admin utworzony.');


        // Zapisanie WSZYSTKICH zmian do bazy danych
        $this->entityManager->flush();

        $io->success('Dane zostały pomyślnie wstrzyknięte do bazy danych. ID=1 to Szczecin.');

        return Command::SUCCESS;
    }
}
