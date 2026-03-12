<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var Collection<int, MissionProgress>
     */
    #[ORM\OneToMany(targetEntity: MissionProgress::class, mappedBy: 'user')]
    private Collection $missionProgress;

    /**
     * @var Collection<int, ArtworkDiscovery>
     */
    #[ORM\OneToMany(targetEntity: ArtworkDiscovery::class, mappedBy: 'user')]
    private Collection $artworkDiscoveries;

    public function __construct()
    {
        $this->missionProgress = new ArrayCollection();
        $this->artworkDiscoveries = new ArrayCollection();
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

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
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
            $missionProgress->setUser($this);
        }

        return $this;
    }

    public function removeMissionProgress(MissionProgress $missionProgress): static
    {
        if ($this->missionProgress->removeElement($missionProgress)) {
            // set the owning side to null (unless already changed)
            if ($missionProgress->getUser() === $this) {
                $missionProgress->setUser(null);
            }
        }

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
            $artworkDiscovery->setUser($this);
        }

        return $this;
    }

    public function removeArtworkDiscovery(ArtworkDiscovery $artworkDiscovery): static
    {
        if ($this->artworkDiscoveries->removeElement($artworkDiscovery)) {
            // set the owning side to null (unless already changed)
            if ($artworkDiscovery->getUser() === $this) {
                $artworkDiscovery->setUser(null);
            }
        }

        return $this;
    }
}
