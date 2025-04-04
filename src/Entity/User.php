<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\OpenApi\Model\Operation;
use App\Repository\UserRepository;
use App\State\MeProvider;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    operations: [
        new Get(
            normalizationContext: ['groups' => ['User_read']],
        ),
        new Get(
            uriTemplate: '/me',
            openapi: new Operation(
                summary: 'Get the current user',
                description: 'Get the current user'
            ),
            normalizationContext: ['groups' => ['User_me']],
            security: 'is_granted("IS_AUTHENTICATED_FULLY")',
            provider: MeProvider::class,
        ),
        new GetCollection(
            security: 'is_granted("ROLE_ADMIN")',
        ),

        new Patch(
            normalizationContext: ['groups' => ['User_read', 'User_me']],
            denormalizationContext: ['groups' => ['User_write']],
            security: "is_granted('ROLE_USER') and object== user"
        ),
    ],
    normalizationContext: ['groups' => ['User_me']],
)]
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity('email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['User_read', 'User_me'])]
    private ?int $id = null;

    #[Groups(['User_me', 'User_write', 'User_read'])]
    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = ['ROLE_USER'];

    /**
     * @var ?string The hashed password
     */
    #[ORM\Column]
    #[Groups(['User_write'])]
    private ?string $password = null;

    #[Groups(['User_me', 'User_read', 'User_write'])]
    #[ORM\Column(length: 100)]
    private ?string $firstname = null;

    #[Groups(['User_me', 'User_read', 'User_write'])]
    #[ORM\Column(length: 150)]
    private ?string $lastname = null;

    /**
     * @var Collection<int, Order>
     */
    #[ORM\OneToMany(targetEntity: Order::class, mappedBy: 'idUser')]
    private Collection $orders;

    /**
     * @var Collection<int, Adresse>
     */
    #[Groups(['User_write'])]
    #[ORM\OneToMany(targetEntity: Adresse::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $adresses;

    #[Groups(['User_me', 'User_write', 'User_read'])]
    #[ORM\Column(length: 20)]
    #[Assert\NotBlank]
    #[Assert\Length(
        min: 10,
        max: 20,
        minMessage: 'Votre téléphone doit faire au moins {{ limit }} caractères',
        maxMessage: 'Votre téléphone ne doit pas faire plus de {{ limit }} caractères',
    )]
    #[Assert\Regex(pattern: '/^(?:(?:\+|00)33[\s.-]{0,3}(?:\(0\)[\s.-]{0,3})?|0)[1-9](?:(?:[\s.-]?\d{2}){4})$/',
        message: 'Format de téléphone invalide')]
    private ?string $tel = null;

    #[Groups(['User_me', 'User_write', 'User_read'])]
    #[ORM\Column(length: 11)]
    #[Assert\Length(min: 11, max: 11, exactMessage: 'Le numéro numeroRRPS doit comporter exactement 11 caractères.')]
    #[Assert\Regex(pattern: "/^\d{11}$/", message: 'Le numéro numeroRRPS doit contenir uniquement des chiffres.')]
    private ?string $numeroRRPS = null;

    #[Groups(['User_me', 'User_read'])]
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?MedicineCategory $category = null;

    public function __construct()
    {
        $this->orders = new ArrayCollection();
        $this->adresses = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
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
            $order->setIdUser($this);
        }

        return $this;
    }

    public function removeOrder(Order $order): static
    {
        if ($this->orders->removeElement($order)) {
            // set the owning side to null (unless already changed)
            if ($order->getIdUser() === $this) {
                $order->setIdUser(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Adresse>
     */
    public function getAdresses(): Collection
    {
        return $this->adresses;
    }

    public function addAdresse(Adresse $adresse): static
    {
        if (!$this->adresses->contains($adresse)) {
            $this->adresses->add($adresse);
            $adresse->setUser($this);
        }

        return $this;
    }

    public function removeAdresse(Adresse $adresse): static
    {
        if ($this->adresses->removeElement($adresse)) {
            // set the owning side to null (unless already changed)
            if ($adresse->getUser() === $this) {
                $adresse->setUser(null);
            }
        }

        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }

    public function getNumeroRRPS(): ?string
    {
        return $this->numeroRRPS;
    }

    public function setNumeroRRPS(string $numeroRRPS): static
    {
        $this->numeroRRPS = $numeroRRPS;

        return $this;
    }

    public function __toString(): string
    {
        return $this->lastname.' '.$this->firstname;
    }

    public function getCategory(): ?MedicineCategory
    {
        return $this->category;
    }

    public function setCategory(?MedicineCategory $category): static
    {
        $this->category = $category;

        return $this;
    }
}
