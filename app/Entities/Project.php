<?php

namespace App\Entities;

class Project implements Describable
{
    public function __construct(
        private string $title,
        private string $type,
        private string $text,
        private array $tech,
    ) {
    }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $title): void { $this->title = trim($title); }
    public function getType(): string { return $this->type; }
    public function getText(): string { return $this->text; }
    public function getTech(): array { return $this->tech; }

    public function describe(): string
    {
        return $this->title . ' - ' . $this->type . ': ' . $this->text;
    }
}
