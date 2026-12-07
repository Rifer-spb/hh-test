<?php

namespace Tests\Unit\Entity\PreOrder;

use App\Entity\Client\Client\Client;
use App\Entity\Notary\Notary;
use App\Entity\PreOrder\PreOrder\Object\ObjectId;
use App\Entity\PreOrder\PreOrder\Passport;
use App\Entity\PreOrder\PreOrder\PreOrder;
use App\Entity\PreOrder\PreOrder\ReportType;
use App\Entity\PreOrder\PreOrder\Service;
use App\Entity\PreOrder\PreOrder\Testator;
use App\Entity\User\Legal\Legal;
use App\Service\External\Files\RequestFile;
use Codeception\Test\Unit;

class PreOrderUpdateTest extends Unit
{
    public function testCreateByClient()
    {
        $preOrder = PreOrder::create(
            $legal = $this->getLegal(),
            $client = $this->getClient(),
            $clientName = 'Клиентов Клиент Клиентович',
            $testator = $this->getTestator(),
            $this->getService(),
            $reportType = $this->getReportType(),
        );
    }

    public function testCreateByNotary()
    {
        $preOrder = PreOrder::create(
            $legal = $this->getLegal(),
            $client = $this->getNotary(),
            $clientName = 'Клиентов Клиент Клиентович',
            $testator = $this->getTestator(),
            $this->getService(),
            $reportType = $this->getReportType(),
        );

        $preOrder->setNotarialCaseNumber('number');
    }

    private function getLegal(): Legal
    {
        return new Legal(['id' => 1]);
    }

    private function getClient(): Client
    {
        return new Client(['id' => 2]);
    }

    private function getNotary(): Notary
    {
        return new Notary(['id' => 3]);
    }

    private function getTestator(): Testator
    {
        return new Testator('Иванов Иван Иванович', time()-3600*24);
    }

    /**
     * @return Service[]
     */
    private function getService(): array
    {
        return [
            new Service(
                new ObjectId(22),
                [
                    new RequestFile(
                        'file1.jpg',
                        'path/file1.jpg',
                        'image/jpeg',
                        'file1.jpg',
                        0,
                        1000
                    ),
                    new RequestFile(
                        'file2.jpg',
                        'path/file2.jpg',
                        'image/jpeg',
                        'file2.jpg',
                        0,
                        2000
                    )
                ]
            )
        ];
    }

    private function getReportType(): ReportType
    {
        return new ReportType(1);
    }
}
