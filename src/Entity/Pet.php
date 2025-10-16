<?php

namespace App\Entity;

use App\Repository\PetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert; // ✅ add this line

#[ORM\Entity(repositoryClass: PetRepository::class)]
class Pet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // ✅ Validation for name (letters & spaces only)
    #[Assert\NotBlank(message: "Name is required.")]
    #[Assert\Regex(
        pattern: "/^[A-Za-z\s]+$/",
        message: "Name can only contain letters and spaces."
    )]
    #[ORM\Column(length: 255)]
    private ?string $name = null;

    // ✅ Validation for species (letters only)
    #[Assert\NotBlank(message: "Species is required.")]
    #[Assert\Regex(
        pattern: "/^[A-Za-z\s]+$/",
        message: "Species can only contain letters."
    )]
    #[ORM\Column(length: 255)]
    private ?string $species = null;

    // ✅ Validation for age (numbers only)
    #[Assert\NotBlank(message: "Age is required.")]
    #[Assert\Type(
        type: 'integer',
        message: 'Age must be a number.'
    )]
    #[ORM\Column]
    private ?int $age = null;

    #[ORM\ManyToOne(inversedBy: 'pets')]
    private ?Owner $owner = null;

    /**
     * @var Collection<int, Booking>
     */
    #[ORM\OneToMany(targetEntity: Booking::class, mappedBy: 'pet')]
    private Collection $bookings;

    /**
     * @var Collection<int, Appointment>
     */
    #[ORM\OneToMany(targetEntity: Appointment::class, mappedBy: 'pet')]
    private Collection $appointments;

    public function __construct()
    {
        $this->bookings = new ArrayCollection();
        $this->appointments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getSpecies(): ?string
    {
        return $this->species;
    }

    public function setSpecies(string $species): static
    {
        $this->species = $species;
        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(int $age): static
    {
        $this->age = $age;
        return $this;
    }

    public function getOwner(): ?Owner
    {
        return $this->owner;
    }

    public function setOwner(?Owner $owner): static
    {
        $this->owner = $owner;
        return $this;
    }

    /**
     * @return Collection<int, Booking>
     */
    public function getBookings(): Collection
    {
        return $this->bookings;
    }

    public function addBooking(Booking $booking): static
    {
        if (!$this->bookings->contains($booking)) {
            $this->bookings->add($booking);
            $booking->setPet($this);
        }

        return $this;
    }

    public function removeBooking(Booking $booking): static
    {
        if ($this->bookings->removeElement($booking)) {
            if ($booking->getPet() === $this) {
                $booking->setPet(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Appointment>
     */
    public function getAppointments(): Collection
    {
        return $this->appointments;
    }

    public function addAppointment(Appointment $appointment): static
    {
        if (!$this->appointments->contains($appointment)) {
            $this->appointments->add($appointment);
            $appointment->setPet($this);
        }

        return $this;
    }

    public function removeAppointment(Appointment $appointment): static
    {
        if ($this->appointments->removeElement($appointment)) {
            if ($appointment->getPet() === $this) {
                $appointment->setPet(null);
            }
        }

        return $this;
    }
}
