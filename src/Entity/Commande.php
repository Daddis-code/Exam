<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $numeroCommande = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCommande = null;

    #[ORM\Column(length: 100)]
    private ?string $client = null;

    #[ORM\Column(type: 'string', length: 20)]
    private string $statut = 'en_attente';

    #[ORM\OneToMany(mappedBy: 'commande', targetEntity: Achat::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\JoinColumn(nullable: false)]
    private Collection $achats;

    public function __construct()
    {
        $this->achats = new ArrayCollection();
        $this->dateCommande = new \DateTime();
        $this->numeroCommande = 'CMD-' . strtoupper(uniqid());
    }

    public function getId(): ?int { return $this->id; }

    public function getNumeroCommande(): ?string { return $this->numeroCommande; }
    public function setNumeroCommande(string $n): static { $this->numeroCommande = $n; return $this; }

    public function getDateCommande(): ?\DateTimeInterface { return $this->dateCommande; }
    public function setDateCommande(\DateTimeInterface $d): static { $this->dateCommande = $d; return $this; }

    public function getClient(): ?string { return $this->client; }
    public function setClient(string $client): static { $this->client = $client; return $this; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getAchats(): Collection { return $this->achats; }

    public function addAchat(Achat $achat): static
    {
        if (!$this->achats->contains($achat)) {
            $this->achats->add($achat);
            $achat->setCommande($this);
        }
        return $this;
    }

    public function removeAchat(Achat $achat): static
    {
        if ($this->achats->removeElement($achat)) {
            if ($achat->getCommande() === $this) {
                $achat->setCommande(null);
            }
        }
        return $this;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->achats as $achat) {
            $total += $achat->getSousTotal();
        }
        return $total;
    }
}
