<?php

namespace App\Controller;

use App\Entity\WeatherData;
use App\Form\WeatherDataType; // Upewnij się, że ten formularz istnieje!
use App\Repository\WeatherDataRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/weatherdata')]
final class WeatherDataController extends AbstractController
{
    // READ (Lista wszystkich pomiarów)
    #[Route('/', name: 'app_weatherdata_index', methods: ['GET'])]
    public function index(WeatherDataRepository $weatherDataRepository): Response
    {
        return $this->render('weather_data/index.html.twig', [
            'weather_data_list' => $weatherDataRepository->findAll(),
        ]);
    }

    // CREATE (Dodawanie nowego pomiaru)
    #[Route('/new', name: 'app_weatherdata_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $weatherData = new WeatherData();

        // Zastosowanie grupy walidacyjnej 'create'
        $form = $this->createForm(WeatherDataType::class, $weatherData, [
            'validation_groups' => ['create'],
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($weatherData);
            $entityManager->flush();

            return $this->redirectToRoute('app_weatherdata_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('weather_data/new.html.twig', [
            'weather_data' => $weatherData,
            'form' => $form,
        ]);
    }

    // READ (Wyświetlanie szczegółów pomiaru)
    // Param Converter automatycznie pobiera obiekt WeatherData po ID
    #[Route('/{id}', name: 'app_weatherdata_show', methods: ['GET'])]
    public function show(WeatherData $weatherData): Response
    {
        return $this->render('weather_data/show.html.twig', [
            'weather_data' => $weatherData,
        ]);
    }

    // UPDATE (Edycja istniejącego pomiaru)
    #[Route('/{id}/edit', name: 'app_weatherdata_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, WeatherData $weatherData, EntityManagerInterface $entityManager): Response
    {
        // Zastosowanie grupy walidacyjnej 'edit'
        $form = $this->createForm(WeatherDataType::class, $weatherData, [
            'validation_groups' => ['edit'],
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_weatherdata_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('weather_data/edit.html.twig', [
            'weather_data' => $weatherData,
            'form' => $form,
        ]);
    }

    // DELETE (Usuwanie pomiaru)
    #[Route('/{id}', name: 'app_weatherdata_delete', methods: ['POST'])]
    public function delete(Request $request, WeatherData $weatherData, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$weatherData->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($weatherData);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_weatherdata_index', [], Response::HTTP_SEE_OTHER);
    }
}
