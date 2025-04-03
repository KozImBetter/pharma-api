<?php

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\DataProvider\MedicineDataProvider;
use App\Repository\MedicineRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    operations: [
        new Get(normalizationContext: ['groups' => ['medicine_read']]),
        new GetCollection(normalizationContext: ['groups' => ['medicine_read']], provider: MedicineDataProvider::class),
    ],
)]
#[ApiFilter(SearchFilter::class, properties: ['name' => 'partial'])]
#[ApiFilter(OrderFilter::class, properties: ['priceUnit' => 'ASC', 'name' => 'ASC'])]
#[ORM\Entity(repositoryClass: MedicineRepository::class)]
class Medicine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['medicine_read'])]
    private ?int $id = null;

    #[Assert\NotBlank(message: 'Le nom du médicament doit être renseigné.')]
    #[Assert\Length(max: 50, maxMessage: 'Le nom du médicament doit être inférieur à 50 caractères.')]
    #[ORM\Column(length: 50)]
    #[Groups(['medicine_read'])]
    private ?string $name = null;

    #[ORM\Column(length: 20)]
    #[Groups(['medicine_read'])]
    private ?string $type = null;

    #[ORM\Column(length: 30)]
    #[Groups(['medicine_read'])]
    private ?string $dosage = null;

    #[Assert\NotBlank(message: 'Le prix unitaire doit être renseigné.')]
    #[Assert\GreaterThan(value: 0, message: 'Le prix unitaire doit être supérieur à 0.')]
    #[ORM\Column]
    #[Groups(['medicine_read'])]
    private ?float $priceUnit = null;

    #[Assert\NotBlank(message: 'Le descriptif doit être renseigné.')]
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['medicine_read'])]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['medicine_read'])]
    private ?string $imageFileName = null;

    /**
     * @var Collection<int, MedicineBox>
     */
    #[ORM\OneToMany(targetEntity: MedicineBox::class, mappedBy: 'idMed')]
    private Collection $medicineBoxes;

    #[ORM\ManyToOne(inversedBy: 'medicines')]
    #[Groups(['medicine_read'])]
    private ?MedicineCategory $category = null;

    #[ORM\Column]
    #[Groups(['medicine_read'])]
    private ?int $quantity = null;

    #[ApiProperty]
    #[Groups(['medicine_read'])]
    private ?int $stock = null;

    public function __construct()
    {
        $this->medicineBoxes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getDosage(): ?string
    {
        return $this->dosage;
    }

    public function setDosage(string $dosage): static
    {
        $this->dosage = $dosage;

        return $this;
    }

    public function getPriceUnit(): ?float
    {
        return $this->priceUnit;
    }

    public function setPriceUnit(float $priceUnit): static
    {
        $this->priceUnit = $priceUnit;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getImageFileName(): ?string
    {
        return $this->imageFileName;
    }

    public function setImageFileName(?string $imageFileName): static
    {
        $this->imageFileName = $imageFileName;

        return $this;
    }

    public function getQuantity(): ?int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): static
    {
        $this->quantity = $quantity;

        return $this;
    }

    /**
     * @return Collection<int, MedicineBox>
     */
    public function getMedicineBoxes(): Collection
    {
        return $this->medicineBoxes;
    }

    public function addBatchMedicine(MedicineBox $batchMedicine): static
    {
        if (!$this->medicineBoxes->contains($batchMedicine)) {
            $this->medicineBoxes->add($batchMedicine);
            $batchMedicine->setIdMed($this);
        }

        return $this;
    }

    public function removeBatchMedicine(MedicineBox $batchMedicine): static
    {
        if ($this->medicineBoxes->removeElement($batchMedicine)) {
            // set the owning side to null (unless already changed)
            if ($batchMedicine->getIdMed() === $this) {
                $batchMedicine->setIdMed(null);
            }
        }

        return $this;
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

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }
}
