<?php
namespace App\Employees;

use App\Contracts\LeadInterface;
use App\Contracts\WebinarSpeakerInterface;

class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface
{
    protected string $projectName;
    protected int $clientsCount;
    protected string $direction;

    public function __construct(string $firstName, string $lastName, float $salary, string $projectName, int $clientsCount)
    {
        parent::__construct($firstName, $lastName, $salary);
        $this->projectName = $projectName;
        $this->clientsCount = $clientsCount;
        $this->direction = 'проектное управление';
    }

    public function getPosition(): string
    {
        return 'менеджер';
    }

    public function getDuties(): string
    {
        return 'общается с клиентами и следит за проектом';
    }

    public function lead(): string
    {
        return 'координирует работу команды';
    }

    public function speakWebinar(): string
    {
        return 'проводит вебинары о работе с клиентами';
    }
}