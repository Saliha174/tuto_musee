<?php

namespace App\Entity;

use App\Repository\ArtworkDiscoveryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArtworkDiscoveryRepository::class)]
class ArtworkDiscovery
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null;

    #[ORM\Column]
    private ?int $attemps = null;

    #[ORM\ManyToOne(inversedBy: 'artworkDiscoveries')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'artworkDiscoveries')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Artwork $atwork = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getAttemps(): ?int
    {
        return $this->attemps;
    }

    public function setAttemps(int $attemps): static
    {
        $this->attemps = $attemps;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getAtwork(): ?Artwork
    {
        return $this->atwork;
    }

    public function setAtwork(?Artwork $atwork): static
    {
        $this->atwork = $atwork;

        return $this;
    }
}
