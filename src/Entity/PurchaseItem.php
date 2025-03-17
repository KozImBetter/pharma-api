<?php

namespace App\Entity;

use App\Repository\PurchaseItemRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PurchaseItemRepository::class)]
class PurchaseItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'purchaseItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Purchase $idPurchase = null;

    /**
     * @var Collection<int, MedicineBox>
     */
    #[ORM\OneToMany(targetEntity: MedicineBox::class, mappedBy: 'purchaseItem')]
    private Collection $medicineBoxes;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $price = null;

    public function __construct()
    {
        $this->medicineBoxes = new ArrayCollection();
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

    public function getIdPurchase(): ?Purchase
    {
        return $this->idPurchase;
    }

    public function setIdPurchase(?Purchase $idPurchase): static
    {
        $this->idPurchase = $idPurchase;

        return $this;
    }

    /**
     * @return Collection<int, MedicineBox>
     */
    public function getMedicineBoxes(): Collection
    {
        return $this->medicineBoxes;
    }

    public function addMedicineBox(MedicineBox $medicineBox): static
    {
        if (!$this->medicineBoxes->contains($medicineBox)) {
            $this->medicineBoxes->add($medicineBox);
            $medicineBox->setPurchaseItem($this);
        }

        return $this;
    }

    public function removeMedicineBox(MedicineBox $medicineBox): static
    {
        if ($this->medicineBoxes->removeElement($medicineBox)) {
            // set the owning side to null (unless already changed)
            if ($medicineBox->getPurchaseItem() === $this) {
                $medicineBox->setPurchaseItem(null);
            }
        }

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }
}
