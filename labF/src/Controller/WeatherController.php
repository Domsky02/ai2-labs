<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Location;
use App\Repository\WeatherDataRepository;
use App\Repository\LocationRepository;
use Doctrine\ORM\EntityManagerInterface;

final class WeatherController extends AbstractController
{
    #[Route('/weather', name: 'app_weather')]
    public function index(): Response
    {
        /*
        return $this->render('weather/index.html.twig', [
            'controller_name' => 'WeatherController',
        ]);
        */
        return $this->redirectToRoute('app_weather_show_by_name', ['city' => 'Szczecin']);
    }

    #[Route('/weather/{city}', name: 'app_weather_show_by_name')]
    public function showByName(
        string $city,
        WeatherDataRepository $weatherDataRepository,
        LocationRepository $locationRepository
    ): Response {

        $location = $locationRepository->findOneBy(['city' => $city]);

        if (!$location) {
            throw $this->createNotFoundException(
                sprintf('Nie znaleziono miejscowości "%s". Sprawdź pisownię.', $city)
            );
        }

        $forecasts = $weatherDataRepository->findByLocation($location);
        return $this->render('weather/city.html.twig', [
            'location' => $location,
            'forecasts' => $forecasts,
        ]);
    }
}
