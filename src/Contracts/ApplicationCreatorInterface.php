<?php
namespace App\Contracts;

interface ApplicationCreatorInterface
{
    public function createApplication(): string;
}