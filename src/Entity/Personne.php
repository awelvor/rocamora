<?php

namespace App\Entity;

use App\Repository\PersonneRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PersonneRepository::class)]
class Personne
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $prenom = null;

    /**
     * @var Collection<int, Sacrement>
     */
    #[ORM\ManyToMany(targetEntity: Sacrement::class, inversedBy: 'personnes')]
    private Collection $sacrements;

    /**
     * @var Collection<int, Foyer>
     */
    #[ORM\ManyToMany(targetEntity: Foyer::class, inversedBy: 'personnes')]
    private Collection $membreFoyer;

    /**
     * @var Collection<int, Groupe>
     */
    #[ORM\ManyToMany(targetEntity: Groupe::class, mappedBy: 'personnes')]
    private Collection $groupes;

    public function __construct()
    {
        $this->sacrements = new ArrayCollection();
        $this->membreFoyer = new ArrayCollection();
        $this->groupes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * @return Collection<int, Sacrement>
     */
    public function getSacrements(): Collection
    {
        return $this->sacrements;
    }

    /**
     * @return Collection<int, Foyer>
     */
    public function getMembreFoyer(): Collection
    {
        return $this->membreFoyer;
    }

    public function addMembreFoyer(Foyer $membreFoyer): static
    {
        if (!$this->membreFoyer->contains($membreFoyer)) {
            $this->membreFoyer->add($membreFoyer);
        }

        return $this;
    }

    public function removeMembreFoyer(Foyer $membreFoyer): static
    {
        $this->membreFoyer->removeElement($membreFoyer);

        return $this;
    }

    /**
     * @return Collection<int, Groupe>
     */
    public function getGroupes(): Collection
    {
        return $this->groupes;
    }

    public function addGroupe(Groupe $groupe): static
    {
        if (!$this->groupes->contains($groupe)) {
            $this->groupes->add($groupe);
            $groupe->addPersonne($this);
        }

        return $this;
    }

    public function removeGroupe(Groupe $groupe): static
    {
        if ($this->groupes->removeElement($groupe)) {
            $groupe->removePersonne($this);
        }

        return $this;
    }

   

    
}
