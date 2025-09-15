<?php

namespace App\Entity;

use App\Repository\CourrierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CourrierRepository::class)]
class Courrier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $reference = null;

    #[ORM\Column(length: 255)]
    private ?string $objet = null;

    #[ORM\ManyToOne(inversedBy: 'courriers')]
    private ?TypeCourrier $type = null;

    #[ORM\ManyToOne(inversedBy: 'courriersExpedites')]
    private ?Contact $expediteur = null;

    #[ORM\ManyToOne(inversedBy: 'courriersDestines')]
    private ?User $destinataireUser = null;

    #[ORM\ManyToOne(inversedBy: 'courriersDestinesService')]
    private ?Service $destinataireService = null;

    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'courriersCopies')]
    private Collection $copie;

    #[ORM\ManyToOne(inversedBy: 'courriers')]
    private ?Priorite $priorite = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dateArrivee = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'nouveau';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fichierPDF = null;

    #[ORM\Column(length: 50)]
    private ?string $etat = 'enregistre';

    #[ORM\Column]
    private \DateTimeImmutable $dateCreation;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $dateModification = null;

    #[ORM\ManyToOne(inversedBy: 'courriers')]
    private ?Service $service = null;

    #[ORM\ManyToOne(inversedBy: 'courriers')]
    private ?Categorie $categorie = null;

    #[ORM\ManyToOne(inversedBy: 'courriersAssignes')]
    private ?User $assigneA = null;

    #[ORM\ManyToOne(inversedBy: 'courriers')]
    private ?Dossier $dossier = null;

    #[ORM\OneToMany(mappedBy: 'courrier', targetEntity: Tache::class)]
    private Collection $taches;

    #[ORM\OneToMany(mappedBy: 'courrier', targetEntity: Historique::class)]
    private Collection $historiques;

    #[ORM\OneToMany(mappedBy: 'courrier', targetEntity: DocumentJoint::class)]
    private Collection $documentsJoints;

    public function __construct()
    {
        $this->dateCreation = new \DateTimeImmutable();
        $this->taches = new ArrayCollection();
        $this->historiques = new ArrayCollection();
        $this->documentsJoints = new ArrayCollection();
        $this->copie = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;
        return $this;
    }

    public function getObjet(): ?string
    {
        return $this->objet;
    }

    public function setObjet(string $objet): static
    {
        $this->objet = $objet;
        return $this;
    }

    public function getType(): ?TypeCourrier
    {
        return $this->type;
    }

    public function setType(?TypeCourrier $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getExpediteur(): ?Contact
    {
        return $this->expediteur;
    }

    public function setExpediteur(?Contact $expediteur): static
    {
        $this->expediteur = $expediteur;
        return $this;
    }

    public function getDestinataireUser(): ?User
    {
        return $this->destinataireUser;
    }

    public function setDestinataireUser(?User $destinataireUser): static
    {
        $this->destinataireUser = $destinataireUser;
        return $this;
    }

    public function getDestinataireService(): ?Service
    {
        return $this->destinataireService;
    }

    public function setDestinataireService(?Service $destinataireService): static
    {
        $this->destinataireService = $destinataireService;
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getCopie(): Collection
    {
        return $this->copie;
    }

    public function addCopie(User $copie): static
    {
        if (!$this->copie->contains($copie)) {
            $this->copie->add($copie);
        }
        return $this;
    }

    public function removeCopie(User $copie): static
    {
        $this->copie->removeElement($copie);
        return $this;
    }

    public function getPriorite(): ?Priorite
    {
        return $this->priorite;
    }

    public function setPriorite(?Priorite $priorite): static
    {
        $this->priorite = $priorite;
        return $this;
    }

    public function getDate(): ?\DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): static
    {
        $this->date = $date;
        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;
        return $this;
    }

    public function getFichierPDF(): ?string
    {
        return $this->fichierPDF;
    }

    public function setFichierPDF(?string $fichierPDF): static
    {
        $this->fichierPDF = $fichierPDF;
        return $this;
    }

    public function getDateCreation(): \DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeImmutable $dateCreation): static
    {
        $this->dateCreation = $dateCreation;
        return $this;
    }

    public function getDateModification(): ?\DateTimeImmutable
    {
        return $this->dateModification;
    }

    public function setDateModification(?\DateTimeImmutable $dateModification): static
    {
        $this->dateModification = $dateModification;
        return $this;
    }

    public function getService(): ?Service
    {
        return $this->service;
    }

    public function setService(?Service $service): static
    {
        $this->service = $service;
        return $this;
    }

    public function getCategorie(): ?Categorie
    {
        return $this->categorie;
    }

    public function setCategorie(?Categorie $categorie): static
    {
        $this->categorie = $categorie;
        return $this;
    }

    public function getAssigneA(): ?User
    {
        return $this->assigneA;
    }

    public function setAssigneA(?User $assigneA): static
    {
        $this->assigneA = $assigneA;
        return $this;
    }

    public function getDossier(): ?Dossier
    {
        return $this->dossier;
    }

    public function setDossier(?Dossier $dossier): static
    {
        $this->dossier = $dossier;
        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTach(Tache $tach): static
    {
        if (!$this->taches->contains($tach)) {
            $this->taches->add($tach);
            $tach->setCourrier($this);
        }
        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            if ($tach->getCourrier() === $this) {
                $tach->setCourrier(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Historique>
     */
    public function getHistoriques(): Collection
    {
        return $this->historiques;
    }

    public function addHistorique(Historique $historique): static
    {
        if (!$this->historiques->contains($historique)) {
            $this->historiques->add($historique);
            $historique->setCourrier($this);
        }
        return $this;
    }

    public function removeHistorique(Historique $historique): static
    {
        if ($this->historiques->removeElement($historique)) {
            if ($historique->getCourrier() === $this) {
                $historique->setCourrier(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, DocumentJoint>
     */
    public function getDocumentsJoints(): Collection
    {
        return $this->documentsJoints;
    }

    public function addDocumentsJoint(DocumentJoint $documentsJoint): static
    {
        if (!$this->documentsJoints->contains($documentsJoint)) {
            $this->documentsJoints->add($documentsJoint);
            $documentsJoint->setCourrier($this);
        }
        return $this;
    }

    public function removeDocumentsJoint(DocumentJoint $documentsJoint): static
    {
        if ($this->documentsJoints->removeElement($documentsJoint)) {
            if ($documentsJoint->getCourrier() === $this) {
                $documentsJoint->setCourrier(null);
            }
        }
        return $this;
    }

    public function __toString(): string
    {
        return $this->reference ?? '';
    }

    public function getDateArrivee(): ?\DateTimeInterface
    {
        return $this->dateArrivee;
    }

    public function setDateArrivee(?\DateTimeInterface $dateArrivee): static
    {
        $this->dateArrivee = $dateArrivee;
        return $this;
    }

    public function getMarking(): string
    {
        return $this->etat ?: 'enregistre';
    }

    public function setMarking(string $marking): void
    {
        $this->etat = $marking;
    }

    public function getEtat(): ?string
    {
        return $this->etat;
    }

    public function setEtat(string $etat): static
    {
        $this->etat = $etat;

        return $this;
    }
}
