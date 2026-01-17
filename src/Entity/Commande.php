<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use DateTimeInterface;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime')]
    private DateTimeInterface $createdAt;

    #[ORM\Column]
    private float $total;

    #[ORM\Column(length: 20)]
    private string $statut = 'en_cours';

    #[ORM\ManyToOne(targetEntity: TableRestaurant::class, inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?TableRestaurant $tableRestaurant = null;

    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: CommandePlat::class, cascade: ['persist', 'remove'])]
    private Collection $commandePlats;

    public function __construct()
    {
        $this->commandePlats = new ArrayCollection();
        $this->createdAt = new \DateTime(); // ✅ صح
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function setTotal(float $total): self
    {
        $this->total = $total;
        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getTableRestaurant(): ?TableRestaurant
    {
        return $this->tableRestaurant;
    }

    public function setTableRestaurant(?TableRestaurant $tableRestaurant): self
    {
        $this->tableRestaurant = $tableRestaurant;
        return $this;
    }

    /**
     * @return Collection<int, CommandePlat>
     */
    public function getCommandePlats(): Collection
    {
        return $this->commandePlats;
    }

    public function addCommandePlat(CommandePlat $commandePlat): self
    {
        if (!$this->commandePlats->contains($commandePlat)) {
            $this->commandePlats->add($commandePlat);
            $commandePlat->setCommande($this);
        }

        return $this;
    }

    public function removeCommandePlat(CommandePlat $commandePlat): self
    {
        if ($this->commandePlats->removeElement($commandePlat)) {
            // set the owning side to null (unless already changed)
            if ($commandePlat->getCommande() === $this) {
                $commandePlat->setCommande(null);
            }
        }

        return $this;
    }
}
