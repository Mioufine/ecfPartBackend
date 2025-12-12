<?php

namespace App\Entity;

use App\Repository\CarRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CarRepository::class)]
class Car
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $model = null;

    #[ORM\Column(length: 60)]
    private ?string $energy = null;

    #[ORM\Column(length: 255)]
    private ?string $registration = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $firstRegistration = null;

    #[ORM\Column(length: 50)]
    private ?string $color = null;

    #[ORM\ManyToOne(inversedBy: 'cars')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Brand $modelBrand = null;

    #[ORM\ManyToOne(inversedBy: 'car')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\Column]
    private ?bool $animals = null;

    #[ORM\Column]
    private ?bool $smocker = null;

    /**
     * @var Collection<int, Carshare>
     */
    #[ORM\OneToMany(targetEntity: Carshare::class, mappedBy: 'car')]
    private Collection $travel;

    /**
     * @var Collection<int, Carshare>
     */
    #[ORM\OneToMany(targetEntity: Carshare::class, mappedBy: 'car')]
    private Collection $carshare;

    public function __construct()
    {
        $this->travel = new ArrayCollection();
        $this->carshare = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getEnergy(): ?string
    {
        return $this->energy;
    }

    public function setEnergy(string $energy): static
    {
        $this->energy = $energy;

        return $this;
    }

    public function getRegistration(): ?string
    {
        return $this->registration;
    }

    public function setRegistration(string $registration): static
    {
        $this->registration = $registration;

        return $this;
    }

    public function getFirstRegistration(): ?\DateTime
    {
        return $this->firstRegistration;
    }

    public function setFirstRegistration(\DateTime $firstRegistration): static
    {
        $this->firstRegistration = $firstRegistration;

        return $this;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getModelBrand(): ?Brand
    {
        return $this->modelBrand;
    }

    public function setModelBrand(?Brand $modelBrand): static
    {
        $this->modelBrand = $modelBrand;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): self
    {
        $this->user = $user;

        return $this;
    }

    public function isAnimals(): ?bool
    {
        return $this->animals;
    }

    public function setAnimals(bool $animals): static
    {
        $this->animals = $animals;

        return $this;
    }

    public function isSmocker(): ?bool
    {
        return $this->smocker;
    }

    public function setSmocker(bool $smocker): static
    {
        $this->smocker = $smocker;

        return $this;
    }

    /**
     * @return Collection<int, Carshare>
     */
    public function getTravel(): Collection
    {
        return $this->travel;
    }

    public function addTravel(Carshare $travel): static
    {
        if (!$this->travel->contains($travel)) {
            $this->travel->add($travel);
            $travel->setCar($this);
        }

        return $this;
    }

    public function removeTravel(Carshare $travel): static
    {
        if ($this->travel->removeElement($travel)) {
            // set the owning side to null (unless already changed)
            if ($travel->getCar() === $this) {
                $travel->setCar(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Carshare>
     */
    public function getCarshare(): Collection
    {
        return $this->carshare;
    }

    public function addCarshare(Carshare $carshare): static
    {
        if (!$this->carshare->contains($carshare)) {
            $this->carshare->add($carshare);
            $carshare->setCar($this);
        }

        return $this;
    }

    public function removeCarshare(Carshare $carshare): static
    {
        if ($this->carshare->removeElement($carshare)) {
            // set the owning side to null (unless already changed)
            if ($carshare->getCar() === $this) {
                $carshare->setCar(null);
            }
        }

        return $this;
    }
}
