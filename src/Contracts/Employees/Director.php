<?php
namespace App\Employees;

use App\Contracts\LeadInterface;
use App\Contracts\WebinarSpeakerInterface;

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    protected string $department;
    protected int $teamSize;
    protected bool $hasAuthority;

    public function __construct(string $firstName, string $lastName, float $salary, string $department, int $teamSize)
    {
        parent::__construct($firstName, $lastName, $salary);
        $this->department = $department;
        $this->teamSize = $teamSize;
        $this->hasAuthority = true;
    }

    public function getPosition(): string
    {
        return 'директор';
    }

    public function getDuties(): string
    {
        return 'управляет отделом';
    }

    public function lead(): string
    {
        return 'руководит командой и принимает важные решения';
    }

    public function speakWebinar(): string
    {
        return 'ведёт вебинары для сотрудников';
    }
}