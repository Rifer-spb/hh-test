<?php

namespace Tests\Builder\Entity\Direction;

use App\Entity\Direction\Direction;

class DirectionBuilder
{
    protected $id;
    protected $name;
    protected $shortName;

    public function __construct()
    {
        $this->id = 1;
        $this->name = 'name';
        $this->shortName = 'short_name';
    }

    public function withId(int $id): self
    {
        $model = clone $this;
        $model->id = $id;
        return $model;
    }

    public function withName(string $name): self
    {
        $model = clone $this;
        $model->name = $name;
        return $model;
    }

    public function withShortName(string $shortname): self
    {
        $model = clone $this;
        $model->shortName = $shortname;
        return $model;
    }

    public function build(): Direction
    {
        $model = new Direction();
        $model->id = $this->id;
        $model->name = $this->name;
        $model->shortname = $this->shortName;
        return $model;
    }
}