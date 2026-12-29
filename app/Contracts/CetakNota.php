<?php

namespace App\Contracts;

use Symfony\Component\HttpFoundation\Response;

interface CetakNota
{
    public function cetakNota(): Response;
}
