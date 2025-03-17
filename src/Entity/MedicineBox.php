<?php

namespace App\Entity;

use App\Repository\BatchMedicineRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BatchMedicineRepository::class)]
class MedicineBox
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'batchMedicines')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Medicine $idMed = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $expirationDate = null;

    #[ORM\ManyToOne(inversedBy: 'medicineBoxes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PurchaseItem $purchaseItem = null;

    #[ORM\ManyToOne(inversedBy: 'medicineBoxes')]
    private ?OrderItem $orderItem = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getIdMed(): ?Medicine
    {
        return $this->idMed;
    }

    public function setIdMed(?Medicine $idMed): static
    {
        $this->idMed = $idMed;

        return $this;
    }

    public function getExpirationDate(): ?\DateTimeInterface
    {
        return $this->expirationDate;
    }

    public function setExpirationDate(\DateTimeInterface $expirationDate): static
    {
        $this->expirationDate = $expirationDate;

        return $this;
    }

    public function getPurchaseItem(): ?PurchaseItem
    {
        return $this->purchaseItem;
    }

    public function setPurchaseItem(?PurchaseItem $purchaseItem): static
    {
        $this->purchaseItem = $purchaseItem;

        return $this;
    }

    public function getOrderItem(): ?OrderItem
    {
        return $this->orderItem;
    }

    public function setOrderItem(?OrderItem $orderItem): static
    {
        $this->orderItem = $orderItem;

        return $this;
    }
}
