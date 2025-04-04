<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\AdresseRepository;
use App\State\AdresseStatePersister;
use App\State\AdresseStateProcessor;
use App\State\AdresseStateProvider;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AdresseRepository::class)]
#[ORM\UniqueConstraint(name: 'unique_user_adresse', columns: ['user_id', 'adresse', 'zipcode', 'city'])]
#[UniqueEntity(
    fields: ['user', 'adresse', 'zipcode', 'city'],
    message: 'Cette adresse existe déjà pour cet utilisateur.'
)]
#[ApiResource]
#[Get(
    normalizationContext: ['groups' => ['adresse_read']],
    security: 'is_granted("ROLE_USER") and object.getUser() == user'
)]
#[GetCollection(
    normalizationContext: ['groups' => ['adresse_read']],
    security: 'is_granted("ROLE_USER")',
    provider: AdresseStateProvider::class
)]
#[Post(
    denormalizationContext: ['groups' => ['adresse_write']],
    security: 'is_granted("ROLE_USER")',
    processor: AdresseStatePersister::class
)]
#[Patch(
    normalizationContext: ['groups' => ['adresse_write']],
    denormalizationContext: ['groups' => ['adresse_write']],
    security: 'is_granted("ROLE_USER") and object.getUser() == user'
)]
#[Delete(
    normalizationContext: ['groups' => ['adresse_write']],
    security: 'is_granted("ROLE_USER") and object.getUser() == user',
    processor: AdresseStateProcessor::class
)]
class Adresse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['adresse_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['adresse_read', 'adresse_write'])]
    private ?string $adresse = null;

    #[ORM\Column(length: 5)]
    #[Assert\Length(min: 5, max: 5, exactMessage: 'Le code postal doit comporter exactement 5 caractères.')]
    #[Assert\Regex(pattern: "/^\d{5}$/", message: 'Le code postal doit contenir uniquement des chiffres.')]
    #[Groups(['adresse_read', 'adresse_write'])]
    private ?string $zipcode = null;

    #[ORM\Column(length: 255)]
    #[Groups(['adresse_read', 'adresse_write'])]
    private ?string $city = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'adresses')]
    #[Groups(['adresse_write'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    /**
     * @var Collection<int, Order>
     */
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'deliveryAdresse')]
    private Collection $orders;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $firstname = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $lastname = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $tel = null;

    public function __construct()
    {
        $this->orders = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getZipcode(): ?string
    {
        return $this->zipcode;
    }

    public function setZipcode(string $zipcode): static
    {
        $this->zipcode = $zipcode;

        return $this;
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

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function __toString(): string
    {
        return $this->adresse.' '.$this->zipcode.' '.$this->city;
    }

    /**
     * @return Collection<int, Order>
     */
    public function getOrders(): Collection
    {
        return $this->orders;
    }

    public function addOrder(Order $order): static
    {
        if (!$this->orders->contains($order)) {
            $this->orders->add($order);
            $order->setDeliveryAdresse($this);
        }

        return $this;
    }

    public function removeOrder(Order $order): static
    {
        if ($this->orders->removeElement($order)) {
            // set the owning side to null (unless already changed)
            if ($order->getDeliveryAdresse() === $this) {
                $order->setDeliveryAdresse(null);
            }
        }

        return $this;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(?string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(?string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(?string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }
}
