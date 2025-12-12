<?php

namespace App\Entity;

use App\Repository\PlaceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlaceRepository::class)]
class Place
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $city = null;

    #[ORM\Column(length: 255)]
    private ?string $district = null;

    /**
     * @var Collection<int, Carshare>
     */
    #[ORM\OneToMany(targetEntity: Carshare::class, mappedBy: 'departureCity')]
    private Collection $carsharesDeparture;

    /**
     * @var Collection<int, Carshare>
     */
    #[ORM\OneToMany(targetEntity: Carshare::class, mappedBy: 'arrivalCity')]
    private Collection $carsharesArrival;

    public function __construct()
    {
        $this->carsharesDeparture = new ArrayCollection();
        $this->carsharesArrival = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getDistrict(): ?string
    {
        return $this->district;
    }

    public function setDistrict(string $district): static
    {
        $this->district = $district;

        return $this;
    }

    /**
     * @return Collection<int, Carshare>
     */
    public function getCarsharesDeparture(): Collection
    {
        return $this->carsharesDeparture;
    }

    public function addCarsharesDeparture(Carshare $carsharesDeparture): static
    {
        if (!$this->carsharesDeparture->contains($carsharesDeparture)) {
            $this->carsharesDeparture->add($carsharesDeparture);
            $carsharesDeparture->setDepartureCity($this);
        }

        return $this;
    }

    public function removeCarsharesDeparture(Carshare $carsharesDeparture): static
    {
        if ($this->carsharesDeparture->removeElement($carsharesDeparture)) {
            // set the owning side to null (unless already changed)
            if ($carsharesDeparture->getDepartureCity() === $this) {
                $carsharesDeparture->setDepartureCity(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Carshare>
     */
    public function getCarsharesArrival(): Collection
    {
        return $this->carsharesArrival;
    }

    public function addCarsharesArrival(Carshare $carsharesArrival): static
    {
        if (!$this->carsharesArrival->contains($carsharesArrival)) {
            $this->carsharesArrival->add($carsharesArrival);
            $carsharesArrival->setArrivalCity($this);
        }

        return $this;
    }

    public function removeCarsharesArrival(Carshare $carsharesArrival): static
    {
        if ($this->carsharesArrival->removeElement($carsharesArrival)) {
            // set the owning side to null (unless already changed)
            if ($carsharesArrival->getArrivalCity() === $this) {
                $carsharesArrival->setArrivalCity(null);
            }
        }

        return $this;
    }
}
