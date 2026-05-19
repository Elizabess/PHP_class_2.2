<?php
namespace App\Employees;

use App\Contracts\WebinarSpeakerInterface;

class Tester extends Employee implements WebinarSpeakerInterface
{
    protected string $testingType;
    protected int $bugsFound;
    protected string $tool;

    public function __construct(string $firstName, string $lastName, float $salary, string $testingType, string $tool)
    {
        parent::__construct($firstName, $lastName, $salary);
        $this->testingType = $testingType;
        $this->bugsFound = 0;
        $this->tool = $tool;
    }

    public function getPosition(): string
    {
        return 'тестировщик';
    }

    public function getDuties(): string
    {
        return 'проверяет приложение на ошибки';
    }

    public function testApplication(): string
    {
        return 'ищет баги';
    }

    public function speakWebinar(): string
    {
        return 'рассказывает о тестировании и качестве программы';
    }
}