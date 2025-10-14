<?php

namespace App\Entity;

use App\Repository\WeatherDataRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WeatherDataRepository::class)]
class WeatherData
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\Column(nullable: true)]
    private ?float $temperature = null;

    #[ORM\Column(nullable: true)]
    private ?int $uvIndex = null;

    #[ORM\Column(nullable: true)]
    private ?int $precipitationProbability = null;

    #[ORM\Column(nullable: true)]
    private ?int $cloudCoverLevel = null;

    #[ORM\Column(nullable: true)]
    private ?float $windSpeed = null;

    #[ORM\Column(nullable: true)]
    private ?int $humidity = null;

    #[ORM\ManyToOne(inversedBy: 'weatherData')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Location $location = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(?float $temperature): static
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function getUvIndex(): ?int
    {
        return $this->uvIndex;
    }

    public function setUvIndex(?int $uvIndex): static
    {
        $this->uvIndex = $uvIndex;

        return $this;
    }

    public function getPrecipitationProbability(): ?int
    {
        return $this->precipitationProbability;
    }

    public function setPrecipitationProbability(?int $precipitationProbability): static
    {
        $this->precipitationProbability = $precipitationProbability;

        return $this;
    }

    public function getCloudCoverLevel(): ?int
    {
        return $this->cloudCoverLevel;
    }

    public function setCloudCoverLevel(?int $cloudCoverLevel): static
    {
        $this->cloudCoverLevel = $cloudCoverLevel;

        return $this;
    }

    public function getWindSpeed(): ?float
    {
        return $this->windSpeed;
    }

    public function setWindSpeed(?float $windSpeed): static
    {
        $this->windSpeed = $windSpeed;

        return $this;
    }

    public function getHumidity(): ?int
    {
        return $this->humidity;
    }

    public function setHumidity(?int $humidity): static
    {
        $this->humidity = $humidity;

        return $this;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location): static
    {
        $this->location = $location;

        return $this;
    }
}
