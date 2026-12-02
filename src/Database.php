<?php

declare(strict_types=1);

namespace DbInterop\Benchmarks;

/**
 * The database every contender connects to, chosen by the `DB` env variable: `sqlite` (default), `pgsql`, `mysql`.
 *
 * SQLite is in memory: each benchmark process creates and fills its own database through the contender's connection.
 * PostgreSQL and MySQL are filled once per run by `bin/seed`.
 */
final class Database
{
    public static function driver(): string
    {
        $driver = \getenv('DB') ?: 'sqlite';
        \in_array($driver, ['sqlite', 'pgsql', 'mysql'], true)
            or throw new \InvalidArgumentException("Unknown DB `{$driver}`, expected sqlite, pgsql or mysql.");

        return $driver;
    }

    public static function isMemory(): bool
    {
        return self::driver() === 'sqlite';
    }

    public static function host(): string
    {
        return \getenv('DB_HOST') ?: '127.0.0.1';
    }

    public static function port(): int
    {
        // The ports of docker-compose.yml.
        return (int) (\getenv('DB_PORT') ?: (self::driver() === 'mysql' ? 13306 : 15432));
    }

    public static function name(): string
    {
        return \getenv('DB_NAME') ?: 'bench';
    }

    public static function user(): string
    {
        return \getenv('DB_USER') ?: 'bench';
    }

    public static function password(): string
    {
        return \getenv('DB_PASSWORD') ?: 'bench';
    }

    public static function dsn(): string
    {
        return match (self::driver()) {
            'sqlite' => 'sqlite::memory:',
            'pgsql' => \sprintf('pgsql:host=%s;port=%d;dbname=%s', self::host(), self::port(), self::name()),
            'mysql' => \sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', self::host(), self::port(), self::name()),
        };
    }

    /**
     * The machine and the database server the results come from.
     *
     * @return array{cpu: string, cores: int, os: string, runner: ?string, server: string}
     */
    public static function environment(): array
    {
        $cpuinfo = (string) @\file_get_contents('/proc/cpuinfo');
        \preg_match('/^model name\s*:\s*(.+)$/m', $cpuinfo, $cpu);

        return [
            'cpu' => \trim($cpu[1] ?? (\getenv('PROCESSOR_IDENTIFIER') ?: '?')),
            'cores' => \preg_match_all('/^processor\s*:/m', $cpuinfo) ?: (int) (\getenv('NUMBER_OF_PROCESSORS') ?: 0),
            'os' => \php_uname('s') . ' ' . \php_uname('r'),
            // Set on GitHub-hosted runners, e.g. `ubuntu24 20261124.1`.
            'runner' => \getenv('ImageOS') ? \getenv('ImageOS') . ' ' . \getenv('ImageVersion') : null,
            'server' => self::serverVersion(),
        ];
    }

    public static function pdo(): \PDO
    {
        return new \PDO(self::dsn(), self::user(), self::password(), [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);
    }

    private static function serverVersion(): string
    {
        $pdo = self::pdo();

        return match (self::driver()) {
            'sqlite' => 'SQLite ' . $pdo->query('SELECT sqlite_version()')->fetchColumn(),
            'pgsql' => 'PostgreSQL ' . $pdo->query('SHOW server_version')->fetchColumn(),
            'mysql' => 'MySQL ' . $pdo->query('SELECT VERSION()')->fetchColumn(),
        };
    }
}
