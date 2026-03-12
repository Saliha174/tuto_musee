<?php

namespace App\Entity;

use App\Repository\MissionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MissionRepository::class)]
class Mission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $finalQuestion = null;

    #[ORM\Column(length: 255)]
    private ?string $finalAnswer = null;

    /**
     * @var Collection<int, Artwork>
     */
    #[ORM\OneToMany(targetEntity: Artwork::class, mappedBy: 'mission')]
    private Collection $artworks;

    /**
     * @var Collection<int, MissionProgress>
     */
    #[ORM\OneToMany(targetEntity: MissionProgress::class, mappedBy: 'mission')]
    private Collection $missionProgress;

    public function __construct()
    {
        $this->artworks = new ArrayCollection();
        $this->missionProgress = new ArrayCollection();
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getFinalQuestion(): ?string
    {
        return $this->finalQuestion;
    }

    public function setFinalQuestion(string $finalQuestion): static
    {
        $this->finalQuestion = $finalQuestion;

        return $this;
    }

    public function getFinalAnswer(): ?string
    {
        return $this->finalAnswer;
    }

    public function setFinalAnswer(string $finalAnswer): static
    {
        $this->finalAnswer = $finalAnswer;

        return $this;
    }

    /**
     * @return Collection<int, Artwork>
     */
    public function getArtworks(): Collection
    {
        return $this->artworks;
    }

    public function addArtwork(Artwork $artwork): static
    {
        if (!$this->artworks->contains($artwork)) {
            $this->artworks->add($artwork);
            $artwork->setMission($this);
        }

        return $this;
    }

    public function removeArtwork(Artwork $artwork): static
    {
        if ($this->artworks->removeElement($artwork)) {
            // set the owning side to null (unless already changed)
            if ($artwork->getMission() === $this) {
                $artwork->setMission(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, MissionProgress>
     */
    public function getMissionProgress(): Collection
    {
        return $this->missionProgress;
    }

    public function addMissionProgress(MissionProgress $missionProgress): static
    {
        if (!$this->missionProgress->contains($missionProgress)) {
            $this->missionProgress->add($missionProgress);
            $missionProgress->setMission($this);
        }

        return $this;
    }

    public function removeMissionProgress(MissionProgress $missionProgress): static
    {
        if ($this->missionProgress->removeElement($missionProgress)) {
            // set the owning side to null (unless already changed)
            if ($missionProgress->getMission() === $this) {
                $missionProgress->setMission(null);
            }
        }

        return $this;
    }
}
