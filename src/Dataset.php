<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

/**
 * The same schema and rows for every contender: 1000 users with 10 posts each.
 *
 * Ids follow insertion order, so post `n` belongs to user `ceil(n / 10)`: the first 100 posts reference 10 users.
 */
final class Dataset
{
    public const USERS = 1000;
    public const POSTS_PER_USER = 10;
    public const DATE = '2026-01-01 12:00:00';

    /**
     * Creates the tables and fills them.
     *
     * @param \Closure(string): mixed $execute Runs one SQL statement on the contender's own connection.
     */
    public static function load(\Closure $execute, ?string $driver = null): void
    {
        foreach (self::schema($driver ?? Database::driver()) as $sql) {
            $execute($sql);
        }

        $date = self::DATE;
        foreach (\array_chunk(\range(1, self::USERS), 100) as $ids) {
            $execute('INSERT INTO users (name, email, age, created_at) VALUES ' . \implode(', ', \array_map(
                static fn(int $id): string => \sprintf("('User %d', 'user%d@example.com', %d, '%s')", $id, $id, 18 + $id % 50, $date),
                $ids,
            )));

            $posts = [];
            foreach ($ids as $id) {
                for ($i = 1; $i <= self::POSTS_PER_USER; ++$i) {
                    $posts[] = \sprintf("(%d, 'Post %d of user %d', '%s', '%s')", $id, $i, $id, \str_repeat('Lorem ipsum ', 20), $date);
                }
            }
            $execute('INSERT INTO posts (user_id, title, body, created_at) VALUES ' . \implode(', ', $posts));
        }
    }

    public const DROP = ['DROP TABLE IF EXISTS posts', 'DROP TABLE IF EXISTS users'];

    /**
     * Field values of the `$i`-th user a write scenario creates.
     *
     * @return array{name: string, email: string, age: int}
     */
    public static function newUser(int $i): array
    {
        return ['name' => "New user {$i}", 'email' => "new{$i}@example.com", 'age' => 30];
    }

    /**
     * Field values of the `$j`-th post a write scenario creates.
     *
     * @return array{title: string, body: string}
     */
    public static function newPost(int $j): array
    {
        return ['title' => "New post {$j}", 'body' => \str_repeat('Lorem ipsum ', 20)];
    }

    /**
     * @return list<non-empty-string>
     */
    private static function schema(string $driver): array
    {
        return match ($driver) {
            'sqlite' => [
                'CREATE TABLE users (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INTEGER NOT NULL,
                    created_at DATETIME NOT NULL
                )',
                'CREATE TABLE posts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id INTEGER NOT NULL REFERENCES users (id),
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at DATETIME NOT NULL
                )',
                'CREATE INDEX posts_user_id ON posts (user_id)',
            ],
            'pgsql' => [
                'CREATE TABLE users (
                    id SERIAL PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INTEGER NOT NULL,
                    created_at TIMESTAMP(0) NOT NULL
                )',
                'CREATE TABLE posts (
                    id SERIAL PRIMARY KEY,
                    user_id INTEGER NOT NULL REFERENCES users (id),
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at TIMESTAMP(0) NOT NULL
                )',
                'CREATE INDEX posts_user_id ON posts (user_id)',
            ],
            'mysql' => [
                'CREATE TABLE users (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(255) NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    age INT NOT NULL,
                    created_at DATETIME NOT NULL
                ) ENGINE=InnoDB',
                'CREATE TABLE posts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    title VARCHAR(255) NOT NULL,
                    body TEXT NOT NULL,
                    created_at DATETIME NOT NULL,
                    INDEX posts_user_id (user_id),
                    FOREIGN KEY (user_id) REFERENCES users (id)
                ) ENGINE=InnoDB',
            ],
        };
    }
}
