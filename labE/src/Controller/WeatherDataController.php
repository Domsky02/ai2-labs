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
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/weatherdata')]
final class WeatherDataController extends AbstractController
{
    #[IsGranted('ROLE_WEATHERDATA_INDEX')]
    #[Route('/', name: 'app_weatherdata_index', methods: ['GET'])]
    public function index(WeatherDataRepository $weatherDataRepository): Response
    {
        return $this->render('weather_data/index.html.twig', [
            'weather_data_list' => $weatherDataRepository->findAll(),
        ]);
    }

    #[IsGranted('ROLE_WEATHERDATA_NEW')]
    #[Route('/new', name: 'app_weatherdata_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $weatherData = new WeatherData();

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

    #[IsGranted('ROLE_WEATHERDATA_SHOW')]
    #[Route('/{id}', name: 'app_weatherdata_show', methods: ['GET'])]
    public function show(WeatherData $weatherData): Response
    {
        return $this->render('weather_data/show.html.twig', [
            'weather_data' => $weatherData,
        ]);
    }

    #[IsGranted('ROLE_WEATHERDATA_EDIT')]
    #[Route('/{id}/edit', name: 'app_weatherdata_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, WeatherData $weatherData, EntityManagerInterface $entityManager): Response
    {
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

    #[IsGranted('ROLE_WEATHERDATA_DELETE')]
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
