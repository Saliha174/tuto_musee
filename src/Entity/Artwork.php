<?php

namespace App\Entity;

use App\Repository\ArtworkRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArtworkRepository::class)]
class Artwork
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $question = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $hint = null;

    #[ORM\Column]
    private ?int $displayOrder = null;

    #[ORM\Column(length: 255)]
    private ?string $choise1 = null;

    #[ORM\Column(length: 255)]
    private ?string $choise2 = null;

    #[ORM\Column(length: 255)]
    private ?string $choise3 = null;

    #[ORM\Column(length: 255)]
    private ?string $correctAnswer = null;

    #[ORM\ManyToOne(inversedBy: 'artworks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Mission $mission = null;

    /**
     * @var Collection<int, ArtworkDiscovery>
     */
    #[ORM\OneToMany(targetEntity: ArtworkDiscovery::class, mappedBy: 'atwork')]
    private Collection $artworkDiscoveries;

    public function __construct()
    {
        $this->artworkDiscoveries = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getQuestion(): ?string
    {
        return $this->question;
    }

    public function setQuestion(string $question): static
    {
        $this->question = $question;

        return $this;
    }

    public function getHint(): ?string
    {
        return $this->hint;
    }

    public function setHint(string $hint): static
    {
        $this->hint = $hint;

        return $this;
    }

    public function getDisplayOrder(): ?int
    {
        return $this->displayOrder;
    }

    public function setDisplayOrder(int $displayOrder): static
    {
        $this->displayOrder = $displayOrder;

        return $this;
    }

    public function getChoise1(): ?string
    {
        return $this->choise1;
    }

    public function setChoise1(string $choise1): static
    {
        $this->choise1 = $choise1;

        return $this;
    }

    public function getChoise2(): ?string
    {
        return $this->choise2;
    }

    public function setChoise2(string $choise2): static
    {
        $this->choise2 = $choise2;

        return $this;
    }

    public function getChoise3(): ?string
    {
        return $this->choise3;
    }

    public function setChoise3(string $choise3): static
    {
        $this->choise3 = $choise3;

        return $this;
    }

    public function getCorrectAnswer(): ?string
    {
        return $this->correctAnswer;
    }

    public function setCorrectAnswer(string $correctAnswer): static
    {
        $this->correctAnswer = $correctAnswer;

        return $this;
    }

    public function getMission(): ?Mission
    {
        return $this->mission;
    }

    public function setMission(?Mission $mission): static
    {
        $this->mission = $mission;

        return $this;
    }

    /**
     * @return Collection<int, ArtworkDiscovery>
     */
    public function getArtworkDiscoveries(): Collection
    {
        return $this->artworkDiscoveries;
    }

    public function addArtworkDiscovery(ArtworkDiscovery $artworkDiscovery): static
    {
        if (!$this->artworkDiscoveries->contains($artworkDiscovery)) {
            $this->artworkDiscoveries->add($artworkDiscovery);
            $artworkDiscovery->setAtwork($this);
        }

        return $this;
    }

    public function removeArtworkDiscovery(ArtworkDiscovery $artworkDiscovery): static
    {
        if ($this->artworkDiscoveries->removeElement($artworkDiscovery)) {
            // set the owning side to null (unless already changed)
            if ($artworkDiscovery->getAtwork() === $this) {
                $artworkDiscovery->setAtwork(null);
            }
        }

        return $this;
    }
}
