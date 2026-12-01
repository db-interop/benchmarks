# PHP ORM benchmarks

The same scenarios on Cycle ORM (as a data mapper with [PromiseMapper](https://github.com/cycle/orm-promise-mapper) and as [ActiveRecord](https://github.com/cycle/active-record)), Doctrine ORM, Eloquent and Yii ActiveRecord, each measured against hand-written PDO code doing the same work, on SQLite, PostgreSQL and MySQL.

## Results

The tables below are written by the [Benchmarks](.github/workflows/benchmarks.yml) workflow on a GitHub-hosted runner (ubuntu-24.04), with the latest stable release of every library.

<!-- results:start -->
### SQLite (in memory)

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO in the same run (lower is better), then the time per operation and its relative standard deviation.

| Scenario | PDO | Cycle ORM 2.19.0 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|
| Find by primary key | 3.7 µs | **27.6×** · 103 µs ±3% | **33.8×** · 124 µs ±2% | **44.3×** · 178 µs ±1% | **27.0×** · 101 µs ±1% |
| List of 10 rows | 18.2 µs | **12.2×** · 220 µs ±4% | **14.6×** · 267 µs ±1% | **15.9×** · 288 µs ±2% | **9.6×** · 178 µs ±5% |
| List of 100 rows | 149 µs | **7.2×** · 1.08 ms ±2% | **7.7×** · 1.15 ms ±7% | **8.0×** · 1.19 ms ±3% | **4.8×** · 717 µs ±5% |
| List of 1000 rows | 1.46 ms | **5.8×** · 8.51 ms ±9% | **6.0×** · 8.68 ms ±3% | **4.6×** · 6.68 ms ±1% | **2.9×** · 4.19 ms ±2% |
| 100 rows fetched again | 150 µs | **5.0×** · 735 µs ±4% | **4.9×** · 749 µs ±6% | **8.0×** · 1.21 ms ±2% | **4.8×** · 716 µs ±3% |
| 100 rows as arrays | 46.7 µs | **10.1×** · 472 µs ±3% | **11.9×** · 565 µs ±3% | **9.8×** · 443 µs ±7% | **13.5×** · 629 µs ±5% |
| Eager belongs-to, 100 posts | 222 µs | **10.7×** · 2.36 ms ±4% | **7.6×** · 1.68 ms ±2% | **12.3×** · 2.72 ms ±4% | **6.0×** · 1.33 ms ±2% |
| Eager has-many, 20 users | 454 µs | **6.4×** · 2.86 ms ±3% | **6.3×** · 2.85 ms ±4% | **7.2×** · 3.27 ms ±3% | **3.9×** · 1.77 ms ±6% |
| Lazy belongs-to, 100 posts | 218 µs | **10.3×** · 2.23 ms ±2% | **11.7×** · 2.55 ms ±2% | **64.6×** · 14.07 ms ±2% | **29.5×** · 6.49 ms ±4% |
| All 10 000 posts | 20.26 ms | **4.8×** · 97.34 ms ±5% | **5.2×** · 95.21 ms ±2% | **3.6×** · 72.76 ms ±1% | **2.4×** · 49.96 ms ±3% |
| Insert 100 users | 389 µs | **15.4×** · 5.91 ms ±4% | **9.7×** · 3.79 ms ±4% | **36.7×** · 14.21 ms ±2% | **16.2×** · 6.32 ms ±6% |
| Insert 20 users + 100 posts | 543 µs | **14.9×** · 7.80 ms ±3% | **8.7×** · 4.70 ms ±5% | **34.3×** · 18.65 ms ±1% | **14.5×** · 7.91 ms ±4% |
| Update 100 users | 293 µs | **23.3×** · 6.76 ms ±4% | **11.8×** · 3.45 ms ±2% | **46.8×** · 13.81 ms ±2% | **14.5×** · 4.26 ms ±5% |
| Delete 100 posts | 298 µs | **16.1×** · 4.78 ms ±4% | **11.3×** · 3.54 ms ±5% | **24.4×** · 7.23 ms ±2% | **8.9×** · 2.69 ms ±11% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle ORM | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|
| 13.6 MiB | 40.1 MiB | 22.1 MiB | 21.9 MiB | 18.7 MiB |

### PostgreSQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO in the same run (lower is better), then the time per operation and its relative standard deviation.

| Scenario | PDO | Cycle ORM 2.19.0 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|
| Find by primary key | 153 µs | **1.9×** · 296 µs ±3% | **2.3×** · 356 µs ±2% | **4.4×** · 666 µs ±1% | **3.7×** · 556 µs ±2% |
| List of 10 rows | 210 µs | **2.5×** · 446 µs ±3% | **2.3×** · 495 µs ±3% | **3.8×** · 792 µs ±2% | **3.0×** · 635 µs ±2% |
| List of 100 rows | 397 µs | **3.4×** · 1.30 ms ±2% | **3.6×** · 1.39 ms ±1% | **4.2×** · 1.73 ms ±3% | **2.7×** · 1.13 ms ±8% |
| List of 1000 rows | 2.68 ms | **3.8×** · 9.20 ms ±4% | **3.3×** · 9.25 ms ±4% | **3.0×** · 7.82 ms ±3% | **1.8×** · 5.29 ms ±3% |
| 100 rows fetched again | 394 µs | **2.5×** · 955 µs ±5% | **2.6×** · 1.00 ms ±5% | **4.2×** · 1.73 ms ±2% | **2.7×** · 1.15 ms ±3% |
| 100 rows as arrays | 267 µs | **2.7×** · 687 µs ±5% | **3.1×** · 790 µs ±9% | **3.2×** · 910 µs ±6% | **3.8×** · 1.06 ms ±6% |
| Eager belongs-to, 100 posts | 833 µs | **3.5×** · 2.97 ms ±3% | **2.8×** · 2.26 ms ±5% | **4.5×** · 3.97 ms ±3% | **2.7×** · 2.23 ms ±7% |
| Eager has-many, 20 users | 1.12 ms | **3.2×** · 3.50 ms ±3% | **2.9×** · 3.28 ms ±4% | **4.0×** · 4.54 ms ±3% | **2.5×** · 2.81 ms ±2% |
| Lazy belongs-to, 100 posts | 2.02 ms | **2.2×** · 4.34 ms ±3% | **2.5×** · 5.00 ms ±2% | **31.1×** · 62.72 ms ±1% | **26.5×** · 53.72 ms ±1% |
| All 10 000 posts | 28.60 ms | **2.7×** · 113.20 ms ±4% | **3.6×** · 93.19 ms ±4% | **2.8×** · 81.15 ms ±3% | **2.2×** · 61.84 ms ±3% |
| Insert 100 users | 30.34 ms | **0.8×** · 25.15 ms ±3% | **1.3×** · 38.56 ms ±2% | **2.1×** · 62.81 ms ±1% | **1.7×** · 51.61 ms ±1% |
| Insert 20 users + 100 posts | 39.20 ms | **0.8×** · 33.03 ms ±1% | **1.3×** · 50.43 ms ±2% | **2.0×** · 79.61 ms ±1% | **1.7×** · 63.92 ms ±1% |
| Update 100 users | 15.90 ms | **1.7×** · 27.11 ms ±1% | **1.7×** · 26.31 ms ±3% | **3.8×** · 61.73 ms ±1% | **3.3×** · 51.64 ms ±1% |
| Delete 100 posts | 14.32 ms | **1.6×** · 22.80 ms ±3% | **1.7×** · 24.84 ms ±3% | **3.7×** · 53.50 ms ±1% | **3.3×** · 47.22 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle ORM | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|
| 13.6 MiB | 37.2 MiB | 22.1 MiB | 21.9 MiB | 18.1 MiB |

### MySQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO in the same run (lower is better), then the time per operation and its relative standard deviation.

| Scenario | PDO | Cycle ORM 2.19.0 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|
| Find by primary key | 63.3 µs | **2.4×** · 169 µs ±10% | **2.3×** · 157 µs ±8% | **4.3×** · 249 µs ±5% | **2.5×** · 138 µs ±9% |
| List of 10 rows | 66.9 µs | **3.7×** · 239 µs ±6% | **3.8×** · 264 µs ±7% | **4.5×** · 326 µs ±6% | **3.3×** · 202 µs ±6% |
| List of 100 rows | 241 µs | **3.6×** · 853 µs ±8% | **3.8×** · 920 µs ±5% | **4.3×** · 1.04 ms ±4% | **3.4×** · 559 µs ±4% |
| List of 1000 rows | 1.61 ms | **3.9×** · 5.73 ms ±3% | **3.5×** · 5.65 ms ±2% | **2.8×** · 4.47 ms ±5% | **1.6×** · 2.72 ms ±5% |
| 100 rows fetched again | 218 µs | **2.7×** · 652 µs ±7% | **2.7×** · 582 µs ±5% | **5.4×** · 1.08 ms ±4% | **2.5×** · 549 µs ±6% |
| 100 rows as arrays | 121 µs | **3.2×** · 452 µs ±5% | **3.4×** · 448 µs ±8% | **5.2×** · 519 µs ±6% | **4.7×** · 513 µs ±6% |
| Eager belongs-to, 100 posts | 353 µs | **5.3×** · 1.89 ms ±2% | **3.4×** · 1.24 ms ±5% | **6.6×** · 2.31 ms ±5% | **3.2×** · 1.12 ms ±6% |
| Eager has-many, 20 users | 737 µs | **3.4×** · 2.45 ms ±4% | **0.7×** · 2.05 ms ±4% | **3.9×** · 2.85 ms ±3% | **2.1×** · 1.54 ms ±6% |
| Lazy belongs-to, 100 posts | 916 µs | **2.7×** · 2.39 ms ±6% | **2.5×** · 2.53 ms ±6% | **23.3×** · 20.65 ms ±2% | **10.1×** · 9.42 ms ±4% |
| All 10 000 posts | 14.83 ms | **4.3×** · 62.36 ms ±1% | **4.0×** · 58.52 ms ±4% | **2.9×** · 43.73 ms ±1% | **1.9×** · 29.59 ms ±1% |
| Insert 100 users | 6.69 ms | **1.6×** · 10.99 ms ±2% | **1.4×** · 9.47 ms ±3% | **3.9×** · 25.83 ms ±2% | **1.5×** · 9.81 ms ±2% |
| Insert 20 users + 100 posts | 9.26 ms | **1.6×** · 14.95 ms ±3% | **1.4×** · 13.41 ms ±2% | **3.7×** · 34.05 ms ±2% | **1.4×** · 13.16 ms ±2% |
| Update 100 users | 7.90 ms | **1.9×** · 15.05 ms ±3% | **1.3×** · 10.59 ms ±2% | **3.5×** · 26.31 ms ±2% | **1.5×** · 11.67 ms ±2% |
| Delete 100 posts | 7.36 ms | **1.6×** · 12.00 ms ±3% | **1.4×** · 10.35 ms ±2% | **2.9×** · 20.33 ms ±2% | **1.3×** · 9.51 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle ORM | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|
| 16.7 MiB | 37.3 MiB | 25.3 MiB | 21.9 MiB | 18.9 MiB |

<!-- results:end -->

## How it works

- **Same data.** 1000 users with 10 posts each. SQLite lives in memory and every benchmark process fills its own copy; PostgreSQL and MySQL are filled once per run by `bin/seed`.
- **Same work.** Every contender implements the operations of [`OrmBench`](src/OrmBench.php), and `bin/verify` checks before each run that it loads and writes exactly the rows the PDO baseline does.
- **One process per contender.** Each ORM lives in `contenders/<name>` with its own `composer.json`, so their dependencies never meet. [PHPBench](https://github.com/phpbench/phpbench) runs every iteration in a fresh process.
- **Relative to PDO.** Each ORM runs together with the PDO baseline, all of one database on the same runner, and the tables show ORM time divided by the median PDO time of those runs. The ratio can be compared across databases and runners, where absolute times can't; the absolute time and its relative standard deviation are shown next to it.
- **PDO at its best.** The baseline uses prepared statements and one round trip per row written: `INSERT … RETURNING id` on PostgreSQL, where `lastInsertId()` would query the sequence again.
- **Reads start cold.** The identity map is cleared before each read, except in "100 rows fetched again", which repeats a query while its entities are still loaded.
- **Writes are rolled back.** Each write runs in a transaction that is rolled back, so the data never drifts.
- **Production-like setup.** OPcache on, Xdebug off; Doctrine caches metadata and DQL in memory, as a production setup would.

### Scenarios

| Scenario | What it does |
|---|---|
| Find by primary key | One user by id |
| List of 10 / 100 / 1000 rows | The first users ordered by id |
| 100 rows fetched again | The same 100 users while they are still in the identity map |
| 100 rows as arrays | 100 users through the ORM query layer, without entities |
| Eager belongs-to, 100 posts | 100 posts with their authors loaded up front (10 distinct users) |
| Eager has-many, 20 users | 20 users with all their posts (200 posts) |
| Lazy belongs-to, 100 posts | 100 posts, then each author through the relation |
| All 10 000 posts | Every post at once; the memory table comes from this one |
| Insert 100 users | 100 new users saved |
| Insert 20 users + 100 posts | 20 users with 5 posts each saved together |
| Update 100 users | Load 100 users, change a field, save |
| Delete 100 posts | Load 100 posts, delete each one |

### Differences between the ORMs that show in the numbers

- **Identity map.** Cycle (both modes) and Doctrine keep one object per row: a lazy relation loads each of the 10 authors once, and a repeated query reuses the loaded entities. Eloquent and Yii ActiveRecord have no identity map: a lazy relation queries once per post (100 queries), and a repeated query builds new models.
- **Lazy relations.** With PromiseMapper a lazy relation holds a `Promise` the code calls `fetch()` on; Cycle ActiveRecord and Doctrine put a proxy object there; Eloquent and Yii load it on property or method access.
- **Eager loading.** Cycle and Doctrine join the author into the posts query; Cycle loads a has-many collection with a second query, Doctrine fetch-joins it. Eloquent and Yii load every eager relation with a second query.
- **Writing.** The data mappers collect the changes and flush them in one unit of work: one `run()` for Cycle with PromiseMapper, one `flush()` for Doctrine. The ActiveRecords save one record per call, each in its own unit of work: `saveOrFail()` for Cycle ActiveRecord, `save()` for Eloquent and Yii.
- **Saving a graph.** Both Cycle modes and Doctrine save the posts by cascade from their user; with Eloquent the posts are saved through the relation, with Yii one by one.

## Running locally

Requires PHP 8.5 with `pdo_sqlite` (and `pdo_pgsql`, `pdo_mysql` for those databases).

```shell
composer install
for c in contenders/*/; do composer install --working-dir="$c"; done

php bin/verify                  # every contender does the same work as PDO
php bin/run                     # all contenders on SQLite: results/sqlite/*.xml
php bin/report                  # the tables

docker compose up -d --wait     # PostgreSQL on 15432, MySQL on 13306
DB=pgsql php bin/run cycle doctrine -- --iterations=5
```

`bin/run` passes everything after `--` to PHPBench. The connection is set by `DB` (`sqlite`, `pgsql`, `mysql`) and `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Adding a contender

1. Create `contenders/<name>` with a `composer.json` that autoloads `DbInterop\Benchmarks\<Name>\` from `src/`.
2. Put the entities into `src/` and a `bench/<Name>Bench.php` extending [`OrmBench`](src/OrmBench.php).
3. Register it in [`Contenders`](src/Contenders.php) and make `php bin/verify <name>` pass.

## License

MIT
