<?php

namespace Tests\Unit\Entity\PreOrder;

use App\Entity\Client\Client\Client;
use App\Entity\Notary\Notary;
use App\Entity\PreOrder\PreOrder\Event\PreOrderAddedFileEvent;
use App\Entity\PreOrder\PreOrder\Event\PreOrderCreatedEvent;
use App\Entity\PreOrder\PreOrder\Object\ObjectId;
use App\Entity\PreOrder\PreOrder\PreOrder;
use App\Entity\PreOrder\PreOrder\ReportType;
use App\Entity\PreOrder\PreOrder\Service;
use App\Entity\PreOrder\PreOrder\Testator;
use App\Entity\User\Legal\Legal;
use App\Service\External\Files\RequestFile;
use Codeception\Test\Unit;

class PreOrderCreateTest extends Unit
{
    public function testCreate()
    {
        $preOrder = PreOrder::create(
            $legal = $this->getLegal(),
            $client = $this->getClient(),
            $clientName = 'Клиентов Клиент Клиентович',
            $testator = $this->getTestator(),
            $reportType = $this->getReportType(),
            $services = $this->getService(),
        );

        $this->assertEquals($legal->getId(), $preOrder->legal);
        $this->assertEquals($client->getId(), $preOrder->user);
        $this->assertEquals($clientName, $preOrder->client_name);
        $this->assertEquals($testator->getName(), $preOrder->eval_name);
        $this->assertEquals($testator->getDate(), $preOrder->date_eval);
        $this->assertEquals($reportType->getValue(), $preOrder->report_type);
        $this->assertCount(count($services), $preOrder->getObjects());

        foreach ($services as $serviceKey => $service) {
            $this->assertArrayHasKey($serviceKey, $preOrder->getObjects());
            $object = $preOrder->getObjects()[$serviceKey];

            $this->assertEquals($service->getObjectId()->getValue(), $object->getObjectId());

            $objectFiles = $object->getFiles();
            foreach ($service->getFiles() as $serviceFileKey => $serviceFile) {
                $this->assertArrayHasKey($serviceFileKey, $objectFiles);
                $objectFile = $objectFiles[$serviceFileKey];

                $serviceFileNumber = $serviceFileKey + 1;
                $this->assertEquals("File-{$serviceFileNumber}", $objectFile->getName());
                $this->assertEquals($serviceFile->getExtension(), $objectFile->getExtension());
                $this->assertEquals($serviceFile->getSize(), $objectFile->getSize());
            }
        }

        $events = $preOrder->releaseEvents();

        $addedFileEvents = array_filter($events, function($item) {
            return $item instanceof PreOrderAddedFileEvent;
        });
        $this->assertNotEmpty($addedFileEvents);
        $this->assertCount(2, $addedFileEvents);

        $lastEvent = array_reverse($events)[0];
        $this->assertInstanceOf(PreOrderCreatedEvent::class, $lastEvent);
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
