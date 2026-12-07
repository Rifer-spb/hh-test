<?php

namespace Tests\Builder\Entity\Notary;

use App\Entity\Notary\Region;
use App\Entity\Notary\Profile;

class NotaryBuilder
{
    private $id;
    private $notaryDataId;
    private $region;
    private $name;
    private $address;
    private $phones;
    private $emails;

    public function __construct()
    {
        $this->id = 1;
        $this->notaryDataId = 11;
        $this->name = 'name';
        $this->address = 'address';
        $this->phones = [79112223344];
        $this->emails = [];
    }

    public function withId($id): self
    {
        $model = clone $this;
        $model->id = $id;
        return $model;
    }

    public function withNotaryDataId($id): self
    {
        $model = clone $this;
        $model->notaryDataId = $id;
        return $model;
    }

    public function withRegion(Region $region): self
    {
        $model = clone $this;
        $model->region = $region;
        return $model;
    }

    public function withName(string $name): self
    {
        $model = clone $this;
        $model->name = $name;
        return $model;
    }

    public function withAddress(string $address): self
    {
        $model = clone $this;
        $model->address = $address;
        return $model;
    }

    public function withPhones(array $phones): self
    {
        $model = clone $this;
        $model->phones = $phones;
        return $model;
    }

    public function withEmails(array $emails): self
    {
        $model = clone $this;
        $model->emails = $emails;
        return $model;
    }

    public function build(): Profile
    {
        $model = Profile::create(
            $this->notaryDataId,
            $this->region,
            $this->name,
            $this->address,
            $this->phones,
            $this->emails
        );
        $model->id = $this->id;
        return $model;
    }
}
