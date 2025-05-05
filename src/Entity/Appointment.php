<?php

namespace CloudComputing\AppointCord\Entity;

class Appointment{
    private string $creator;
    private string $title;
    private ?string $description;
    private ?string $location;
    private string $option1;
    private ?string $option2;
    private ?string $option3;
    private int $duration_minutes;
    private int $duration_hours;

    /**
     * @param string $creator
     * @param string $title
     * @param string|null $description
     * @param string|null $location
     * @param string $option1
     * @param string|null $option2
     * @param string|null $option3
     * @param int $duration_minutes
     * @param int $duration_hours
     */
    public function __construct(string $creator, string $title, ?string $description, ?string $location, string $option1, ?string $option2, ?string $option3, int $duration_minutes, int $duration_hours)
    {
        $this->creator = $creator;
        $this->title = $title;
        $this->description = $description;
        $this->location = $location;
        $this->option1 = $option1;
        $this->option2 = $option2;
        $this->option3 = $option3;
        $this->duration_minutes = $duration_minutes;
        $this->duration_hours = $duration_hours;
    }

    public function getCreator(): string
    {
        return $this->creator;
    }

    public function setCreator(string $creator): void
    {
        $this->creator = $creator;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getLocation(): ?string
    {
        return $this->location;
    }

    public function setLocation(?string $location): void
    {
        $this->location = $location;
    }

    public function getOption1(): string
    {
        return $this->option1;
    }

    public function setOption1(string $option1): void
    {
        $this->option1 = $option1;
    }

    public function getOption2(): ?string
    {
        return $this->option2;
    }

    public function setOption2(?string $option2): void
    {
        $this->option2 = $option2;
    }

    public function getOption3(): ?string
    {
        return $this->option3;
    }

    public function setOption3(?string $option3): void
    {
        $this->option3 = $option3;
    }

    public function getDurationMinutes(): int
    {
        return $this->duration_minutes;
    }

    public function setDurationMinutes(int $duration_minutes): void
    {
        $this->duration_minutes = $duration_minutes;
    }

    public function getDurationHours(): int
    {
        return $this->duration_hours;
    }

    public function setDurationHours(int $duration_hours): void
    {
        $this->duration_hours = $duration_hours;
    }
}