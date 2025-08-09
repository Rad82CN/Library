<?php

class Student
{
    protected int $id;
    protected ?string $name;
    protected array $course = [];

    public function __construct(int $id, ?string $name = "")
    {
        $this->id = $id;
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }
}

?>