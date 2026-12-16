<?php

namespace App\Entities;

/** INTERFACE: every class that implements it must have describe(). */
interface Describable
{
    public function describe(): string;
}
