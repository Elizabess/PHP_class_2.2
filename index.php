<?php
declare(strict_types=1);

require __DIR__ . '/autoload.php';

use App\Employees\Director;
use App\Employees\Manager;
use App\Employees\Programmer;
use App\Employees\Tester;

$employees = [
    new Director('Иван', 'Иванов', 50, 'IT-отдел', 10),
    new Manager('Пётр', 'Петров', 30, 'Сайт компании', 5),
    new Programmer('Сергей', 'Сергеев', 20, 'PHP', 'backend'),
    new Tester('Анна', 'Антонова', 15, 'manual', 'Jira'),
];

$totalSalary = 0;

foreach ($employees as $employee) {
    echo $employee->getFullName() . ', позиция: ' . $employee->getPosition() . ', зарплата: ' . $employee->getSalary() . ' попугаев, ' . $employee->getDuties() . PHP_EOL;

    if ($employee instanceof \App\Contracts\LeadInterface) {
        echo 'Может руководить: ' . $employee->lead() . PHP_EOL;
    }

    if ($employee instanceof \App\Contracts\ApplicationCreatorInterface) {
        echo 'Может заниматься разработкой приложения: ' . $employee->createApplication() . PHP_EOL;
    }

    if ($employee instanceof \App\Contracts\WebinarSpeakerInterface) {
        echo 'Может проводить вебинары: ' . $employee->speakWebinar() . PHP_EOL;
    }

    echo PHP_EOL;
    $totalSalary += $employee->getSalary();
}

echo 'Общее количество сотрудников: ' . count($employees) . '.' . PHP_EOL;
echo 'Общая сумма зарплат: ' . $totalSalary . ' попугаев.' . PHP_EOL;