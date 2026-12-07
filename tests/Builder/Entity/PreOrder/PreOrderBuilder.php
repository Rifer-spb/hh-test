<?php

namespace Tests\Builder\Entity\PreOrder;

use App\Entity\Client\Client\Client;
use App\Entity\PreOrder\PreOrder\Passport;
use App\Entity\PreOrder\PreOrder\PreOrder;
use App\Entity\PreOrder\PreOrder\ReportType;
use App\Entity\PreOrder\PreOrder\Testator;
use App\Entity\User\Legal\Legal;

class PreOrderBuilder
{
    private $id;
    private $legal;
    private $reportType;
    private $client;
    private $passport;
    private $testator;
    private $notaryId;
    private $notarialCaseNumber;
    private $objects;

    public function __construct()
    {
        $this->reportType = new ReportType(1);
        $this->passport = new Passport(
            'name',
            'series',
            time(),
            'from'
        );
        $this->testator = new Testator('name', time());
    }

    public function withId($id): self
    {
        $model = clone $this;
        $model->id = $id;
        return $model;
    }

    public function withLegal(Legal $legal): self
    {
        $model = clone $this;
        $model->legal = $legal;
        return $model;
    }

    public function withClient(Client $client): self
    {
        $model = clone $this;
        $model->client = $client;
        return $model;
    }

    public function withReportType(int $type): self
    {
        $model = clone $this;
        $model->reportType = new ReportType($type);
        return $model;
    }

    public function withPassport(string $name, string $series, string $date, string $from): self
    {
        $model = clone $this;
        $model->passport = new Passport($name, $series, $date, $from);
        return $model;
    }

    public function withTestator(string $name, string $date): self
    {
        $model = clone $this;
        $model->testator = new Testator($name, $date);
        return $model;
    }

    public function withNotaryId(int $notaryId): self
    {
        $model = clone $this;
        $model->notaryId = $notaryId;
        return $model;
    }

    public function withNotarialCaseNumber(string $number): self
    {
        $model = clone $this;
        $model->notarialCaseNumber = $number;
        return $model;
    }

    public function withObjects(array $objects): self
    {
        $model = clone $this;
        $model->objects = $objects;
        return $model;
    }

    public function build(): PreOrder
    {
        if (
            !$this->legal
            || !$this->client
            || !$this->objects
        ) {
            throw new \InvalidArgumentException('Params not set.');
        }

        $model = PreOrder::create(
            $this->legal,
            $this->client,
            $this->reportType,
            $this->passport,
            $this->testator,
            $this->objects
        );

        if (!empty($this->id)) {
            $model->id = $this->id;
        }

        if (!empty($this->notaryId)) {
            $model->setNotaryId($this->notaryId);
        }

        if (!empty($this->notarialCaseNumber)) {
            $model->setNotarialCaseNumber($this->notarialCaseNumber);
        }

        return $model;
    }
}
