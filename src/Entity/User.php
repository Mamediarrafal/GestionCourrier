<?php


namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $matricule = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $poste = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $signature = null;

    #[ORM\Column]
    private bool $isActive = true;

    #[ORM\Column]
    private \DateTimeImmutable $dateCreation;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $derniereConnexion = null;

    #[ORM\ManyToOne(inversedBy: 'users')]
    private ?Service $service = null;

    #[ORM\Column(length: 50)]
    private string $role = 'ROLE_UTILISATEUR';

    #[ORM\OneToMany(mappedBy: 'assigneA', targetEntity: Courrier::class)]
    private Collection $courriersAssignes;

    #[ORM\OneToMany(mappedBy: 'assigneA', targetEntity: Tache::class)]
    private Collection $tachesAssignees;

    #[ORM\OneToMany(mappedBy: 'creePar', targetEntity: Tache::class)]
    private Collection $tachesCrees;

    #[ORM\OneToMany(mappedBy: 'uploadPar', targetEntity: DocumentJoint::class)]
    private Collection $documentsJointUploades;

    #[ORM\OneToMany(mappedBy: 'utilisateur', targetEntity: Historique::class)]
    private Collection $historiques;

    public function __construct()
    {
        $this->dateCreation = new \DateTimeImmutable();
        $this->courriersAssignes = new ArrayCollection();
        $this->tachesAssignees = new ArrayCollection();
        $this->tachesCrees = new ArrayCollection();
        $this->documentsJointUploades = new ArrayCollection();
        $this->historiques = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = $this->role;

        return array_unique($roles);
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;
        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;
        return $this;
    }

    public function eraseCredentials(): void
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(?string $matricule): static
    {
        $this->matricule = $matricule;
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

    public function getPoste(): ?string
    {
        return $this->poste;
    }

    public function setPoste(?string $poste): static
    {
        $this->poste = $poste;
        return $this;
    }

    public function getSignature(): ?string
    {
        return $this->signature;
    }

    public function setSignature(?string $signature): static
    {
        $this->signature = $signature;
        return $this;
    }

    public function isIsActive(): bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;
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

    public function getDerniereConnexion(): ?\DateTimeImmutable
    {
        return $this->derniereConnexion;
    }

    public function setDerniereConnexion(?\DateTimeImmutable $derniereConnexion): static
    {
        $this->derniereConnexion = $derniereConnexion;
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

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): static
    {
        $this->role = $role;
        return $this;
    }

    /**
     * @return Collection<int, Courrier>
     */
    public function getCourriersAssignes(): Collection
    {
        return $this->courriersAssignes;
    }

    public function addCourrierAssigne(Courrier $courrierAssigne): static
    {
        if (!$this->courriersAssignes->contains($courrierAssigne)) {
            $this->courriersAssignes->add($courrierAssigne);
            $courrierAssigne->setAssigneA($this);
        }
        return $this;
    }

    public function removeCourrierAssigne(Courrier $courrierAssigne): static
    {
        if ($this->courriersAssignes->removeElement($courrierAssigne)) {
            if ($courrierAssigne->getAssigneA() === $this) {
                $courrierAssigne->setAssigneA(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTachesAssignees(): Collection
    {
        return $this->tachesAssignees;
    }

    public function addTachesAssignee(Tache $tachesAssignee): static
    {
        if (!$this->tachesAssignees->contains($tachesAssignee)) {
            $this->tachesAssignees->add($tachesAssignee);
            $tachesAssignee->setAssigneA($this);
        }
        return $this;
    }

    public function removeTachesAssignee(Tache $tachesAssignee): static
    {
        if ($this->tachesAssignees->removeElement($tachesAssignee)) {
            if ($tachesAssignee->getAssigneA() === $this) {
                $tachesAssignee->setAssigneA(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTachesCrees(): Collection
    {
        return $this->tachesCrees;
    }

    public function addTachesCree(Tache $tachesCree): static
    {
        if (!$this->tachesCrees->contains($tachesCree)) {
            $this->tachesCrees->add($tachesCree);
            $tachesCree->setCreePar($this);
        }
        return $this;
    }

    public function removeTachesCree(Tache $tachesCree): static
    {
        if ($this->tachesCrees->removeElement($tachesCree)) {
            if ($tachesCree->getCreePar() === $this) {
                $tachesCree->setCreePar(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, DocumentJoint>
     */
    public function getDocumentsJointUploades(): Collection
    {
        return $this->documentsJointUploades;
    }

    public function addDocumentsJointUploade(DocumentJoint $documentsJointUploade): static
    {
        if (!$this->documentsJointUploades->contains($documentsJointUploade)) {
            $this->documentsJointUploades->add($documentsJointUploade);
            $documentsJointUploade->setUploadPar($this);
        }
        return $this;
    }

    public function removeDocumentsJointUploade(DocumentJoint $documentsJointUploade): static
    {
        if ($this->documentsJointUploades->removeElement($documentsJointUploade)) {
            if ($documentsJointUploade->getUploadPar() === $this) {
                $documentsJointUploade->setUploadPar(null);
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
            $historique->setUtilisateur($this);
        }
        return $this;
    }

    public function removeHistorique(Historique $historique): static
    {
        if ($this->historiques->removeElement($historique)) {
            if ($historique->getUtilisateur() === $this) {
                $historique->setUtilisateur(null);
            }
        }
        return $this;
    }

    public function getNomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function __toString(): string
    {
        return $this->getNomComplet();
    }
}
