<?php
namespace App\Employees;

abstract class Employee
{
    protected string $firstName;
    protected string $lastName;
    protected float $salary;

    public function __construct(string $firstName, string $lastName, float $salary)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->salary = $salary;
    }

    public function getFullName(): string
    {
        return $this->lastName . ' ' . $this->firstName;
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    public function work(): string
    {
        return $this->getFullName() . ' работает.';
    }

    abstract public function getPosition(): string;
    abstract public function getDuties(): string;
}