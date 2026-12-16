<?php

namespace App\Entities;

/** ABSTRACTION: a base class that cannot be created directly. */
abstract class Person implements Describable
{
    // ENCAPSULATION: protected data, accessed only through getters and setters.
    public function __construct(protected string $name, protected string $role)
    {
    }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = trim($name); }
    public function getRole(): string { return $this->role; }
    public function setRole(string $role): void { $this->role = trim($role); }

    public function getInitials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        return strtoupper(substr($parts[0], 0, 1) . substr(end($parts), 0, 1));
    }

    abstract public function describe(): string;
}
