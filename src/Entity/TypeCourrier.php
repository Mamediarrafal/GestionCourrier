<?php

namespace App\Entity;

use App\Repository\TypeCourrierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeCourrierRepository::class)]
class TypeCourrier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $delaiTraitement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $planClassement = null;

    #[ORM\OneToMany(mappedBy: 'type', targetEntity: Courrier::class)]
    private Collection $courriers;

    public function __construct()
    {
        $this->courriers = new ArrayCollection();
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

    public function getDelaiTraitement(): ?int
    {
        return $this->delaiTraitement;
    }

    public function setDelaiTraitement(int $delaiTraitement): static
    {
        $this->delaiTraitement = $delaiTraitement;
        return $this;
    }

    public function getPlanClassement(): ?string
    {
        return $this->planClassement;
    }

    public function setPlanClassement(?string $planClassement): static
    {
        $this->planClassement = $planClassement;
        return $this;
    }

    public function __toString(): string
    {
        return $this->nom ?? '';
    }

    /**
     * @return Collection<int, Courrier>
     */
    public function getCourriers(): Collection
    {
        return $this->courriers;
    }

    public function addCourrier(Courrier $courrier): static
    {
        if (!$this->courriers->contains($courrier)) {
            $this->courriers->add($courrier);
            $courrier->setType($this);
        }

        return $this;
    }

    public function removeCourrier(Courrier $courrier): static
    {
        if ($this->courriers->removeElement($courrier)) {
            // set the owning side to null (unless already changed)
            if ($courrier->getType() === $this) {
                $courrier->setType(null);
            }
        }

        return $this;
    }
}
