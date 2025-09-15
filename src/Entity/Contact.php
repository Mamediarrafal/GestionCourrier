<?php

namespace App\Entity;

use App\Repository\ContactRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\OneToMany(mappedBy: 'expediteur', targetEntity: Courrier::class)]
    private Collection $courriersExpedites;

    public function __construct()
    {
        $this->courriersExpedites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;
        return $this;
    }

    /**
     * @return Collection<int, Courrier>
     */
    public function getCourriersExpedites(): Collection
    {
        return $this->courriersExpedites;
    }

    public function addCourriersExpedite(Courrier $courriersExpedite): static
    {
        if (!$this->courriersExpedites->contains($courriersExpedite)) {
            $this->courriersExpedites->add($courriersExpedite);
            $courriersExpedite->setExpediteur($this);
        }
        return $this;
    }

    public function removeCourriersExpedite(Courrier $courriersExpedite): static
    {
        if ($this->courriersExpedites->removeElement($courriersExpedite)) {
            if ($courriersExpedite->getExpediteur() === $this) {
                $courriersExpedite->setExpediteur(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
