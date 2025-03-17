<?php

namespace App\Entity;

use App\Repository\OrderItemRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderItemRepository::class)]
class OrderItem
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'orderItems')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Order $idOrder = null;

    /**
     * @var Collection<int, MedicineBox>
     */
    #[ORM\OneToMany(targetEntity: MedicineBox::class, mappedBy: 'orderItem')]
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

    public function getIdOrder(): ?Order
    {
        return $this->idOrder;
    }

    public function setIdOrder(?Order $idOrder): static
    {
        $this->idOrder = $idOrder;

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
            $medicineBox->setOrderItem($this);
        }

        return $this;
    }

    public function removeMedicineBox(MedicineBox $medicineBox): static
    {
        if ($this->medicineBoxes->removeElement($medicineBox)) {
            // set the owning side to null (unless already changed)
            if ($medicineBox->getOrderItem() === $this) {
                $medicineBox->setOrderItem(null);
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
