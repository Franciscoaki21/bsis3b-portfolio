<?php

namespace App\Entities;

/** INHERITANCE: Member extends Person. */
class Member extends Person
{
    public function __construct(
        string $name,
        string $role,
        private string $bio,
        private string $photo,
        private array $skills,
        private string $github,
        private string $module,
    ) {
        parent::__construct($name, $role);
    }

    public function getBio(): string { return $this->bio; }
    public function setBio(string $bio): void { $this->bio = $bio; }
    public function getPhoto(): string { return $this->photo; }
    public function getSkills(): array { return $this->skills; }
    public function getGithub(): string { return $this->github; }
    public function getModule(): string { return $this->module; }

    // POLYMORPHISM: same method name as Project::describe(), different result.
    public function describe(): string
    {
        return $this->getName() . ' (' . $this->getRole() . ') works with ' . implode(', ', $this->skills) . '.';
    }
}
