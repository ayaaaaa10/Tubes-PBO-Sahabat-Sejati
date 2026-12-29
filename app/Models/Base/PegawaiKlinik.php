<?php

namespace App\Models\Base;

use Illuminate\Foundation\Auth\User as Authenticatable;

abstract class PegawaiKlinik extends Authenticatable
{
    protected $hidden = ['password'];

    public function getNoHp(): string
    {
        return (string) $this->no_hp;
    }

    abstract public function getId(): int;

    abstract public function getNama(): string;

    abstract public function getRole(): string;

    abstract public function tampilInfo(): string;

    abstract public function getDashboardRoute(): string;
}
