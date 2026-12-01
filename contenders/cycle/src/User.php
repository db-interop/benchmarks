<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\Cycle;

class User
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public int $age;
    public \DateTimeImmutable $createdAt;

    /** @var list<Post> */
    public array $posts = [];
}
