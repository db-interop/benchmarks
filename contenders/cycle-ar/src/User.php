<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks\CycleAr;

use Cycle\ActiveRecord\ActiveRecord;

class User extends ActiveRecord
{
    public ?int $id = null;
    public string $name;
    public string $email;
    public int $age;
    public \DateTimeImmutable $createdAt;

    /** @var list<Post> */
    public array $posts = [];
}
