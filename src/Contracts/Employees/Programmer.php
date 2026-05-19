<?php
namespace App\Employees;

use App\Contracts\ApplicationCreatorInterface;
use App\Contracts\WebinarSpeakerInterface;

class Programmer extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface
{
    protected string $language;
    protected string $specialty;
    protected int $experienceYears;

    public function __construct(string $firstName, string $lastName, float $salary, string $language, string $specialty)
    {
        parent::__construct($firstName, $lastName, $salary);
        $this->language = $language;
        $this->specialty = $specialty;
        $this->experienceYears = 3;
    }

    public function getPosition(): string
    {
        return 'программист';
    }

    public function getDuties(): string
    {
        return 'пишет код и создаёт программу';
    }

    public function createApplication(): string
    {
        return 'пишет код';
    }

    public function speakWebinar(): string
    {
        return 'может проводить вебинары на технические и психологические темы';
    }
}