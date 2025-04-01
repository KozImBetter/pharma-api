<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\SupplierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SupplierRepository::class)]
#[ApiResource]
#[Get(
    normalizationContext: ['groups' => ['supplier_read']],
    security: 'is_granted("ROLE_ADMIN")'
)]
#[GetCollection(
    normalizationContext: ['groups' => ['supplier_read']],
    security: 'is_granted("ROLE_ADMIN")'
)]
#[Post(
    denormalizationContext: ['groups' => ['supplier_write']],
    security: 'is_granted("ROLE_ADMIN")')]
#[Patch(
    normalizationContext: ['groups' => ['supplier_write']],
    denormalizationContext: ['groups' => ['supplier_write']],
    security: 'is_granted("ROLE_ADMIN")'
)]
#[Delete(
    normalizationContext: ['groups' => ['supplier_write']],
    security: 'is_granted("ROLE_ADMIN")'
)]
class Supplier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['supplier_read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['supplier_read', 'supplier_write'])]
    #[Assert\NotBlank(message: 'Le nom ne peut pas être vide.')]
    #[Assert\Length(
        max: 255,
        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.'
    )]
    private ?string $name = null;

    #[ORM\Column(length: 20)]
    #[Groups(['supplier_read', 'supplier_write'])]
    #[Assert\NotBlank]
    #[Assert\Length(
        min: 2,
        max: 25,
        minMessage: 'Votre téléphone doit faire au moins {{ limit }} caractères',
        maxMessage: 'Votre téléphone ne doit pas faire plus de {{ limit }} caractères',
    )]
    #[Assert\Regex(pattern: '/^(?:(?:\+|00)33[\s.-]{0,3}(?:\(0\)[\s.-]{0,3})?|0)[1-9](?:(?:[\s.-]?\d{2}){4})$/',
        message: 'Format de téléphone invalide')]
    private ?string $phone = null;

    #[ORM\Column(length: 100)]
    #[Groups(['supplier_read', 'supplier_write'])]
    #[Assert\NotBlank]
    #[Assert\Length(
        min: 5,
        max: 50,
        minMessage: 'Votre email doit faire au moins {{ limit }} caractères',
        maxMessage: 'Votre email ne doit pas faire plus de {{ limit }} caractères',
    )]
    #[Assert\Email(
        message: '{{ value }} n\'est pas un email valide.',
    )]
    private ?string $email = null;

    #[ORM\OneToMany(targetEntity: Purchase::class, mappedBy: 'idSupp')]
    #[Groups(['supplier_read'])]
    private Collection $purchases;

    public function __construct()
    {
        $this->purchases = new ArrayCollection();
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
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
     * @return Collection<int, Purchase>
     */
    public function getPurchases(): Collection
    {
        return $this->purchases;
    }

    public function addPurchase(Purchase $purchase): static
    {
        if (!$this->purchases->contains($purchase)) {
            $this->purchases->add($purchase);
            $purchase->setIdSupp($this);
        }

        return $this;
    }

    public function removePurchase(Purchase $purchase): static
    {
        if ($this->purchases->removeElement($purchase)) {
            // Set the owning side to null (unless already changed)
            if ($purchase->getIdSupp() === $this) {
                $purchase->setIdSupp(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
