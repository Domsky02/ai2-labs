<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Request;
use App\Form\ExternalAPIType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ExternalAPIController extends AbstractController
{
    #[Route('/external/api', name: 'app_external_api')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ExternalApiType::class);
        $weather_data = null;

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $weather_data = $form->getData();
            $longitude = $weather_data['longitude'];
            $latitude = $weather_data['latitude'];

            $apiUrl = sprintf('https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=UTC',$latitude,$longitude);

            $response = file_get_contents($apiUrl);
            $weather_data = json_decode($response, true);
        }
        return $this->render('external_api/index.html.twig', [
            'form' => $form->createView(),
            'weather_data' => $weather_data,
        ]);
    }
}
