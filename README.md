<p align="center">
    <a href="https://php-testo.github.io"><img alt="TESTO"
         src="https://github.com/php-testo/.github/blob/1.x/resources/logo-full.svg?raw=true"
         style="width: 2in; display: block"
    /></a>
</p>

<p align="center">PHP ORM benchmarks</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://php-testo.github.io)
[![Support on Boosty](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsorship&logo=Boosty&logoColor=white&color=%23F15F2C)](https://boosty.to/roxblnfk)

[![Latest release](https://img.shields.io/github/v/release/php-testo/benchmarks-orm?style=flat-square)](https://github.com/php-testo/benchmarks-orm/releases/latest)
[![Verify](https://img.shields.io/github/actions/workflow/status/php-testo/benchmarks-orm/verify.yml?branch=main&style=flat-square&label=verify)](https://github.com/php-testo/benchmarks-orm/actions/workflows/verify.yml?query=branch%3Amain)
[![Security](https://img.shields.io/github/actions/workflow/status/php-testo/benchmarks-orm/security.yml?branch=main&style=flat-square&label=security)](https://github.com/php-testo/benchmarks-orm/actions/workflows/security.yml?query=branch%3Amain)
[![License](https://img.shields.io/github/license/php-testo/benchmarks-orm?style=flat-square)](LICENSE.md)

</div>

<br />

The same scenarios on Cycle ORM (as a data mapper with [PromiseMapper](https://github.com/cycle/orm-promise-mapper) and as [ActiveRecord](https://github.com/cycle/active-record)), Doctrine ORM, Eloquent and Yii ActiveRecord, each measured against hand-written PDO code doing the same work, on SQLite, PostgreSQL and MySQL.

## Results

The tables below are written by the [Benchmarks](.github/workflows/benchmarks.yml) workflow on a GitHub-hosted runner (ubuntu-24.04). Each release of this repository carries the results of the ORM versions it ships:

1. [Renovate](.github/renovate.json) opens a `deps:` PR for every new release of an ORM under test, and [Verify](.github/workflows/verify.yml) checks that every contender still does the same work as PDO.
2. Once merged, [release-please](.github/workflows/create-release.yml) opens or updates the release PR, and the benchmarks run on its branch and commit these tables into it, along with [`results.json`](results.json): the same numbers with the metadata of the run, in the format of [`schema/results.schema.json`](schema/results.schema.json).
3. Merging the release PR publishes the release with its changelog and its results. [Publish](.github/workflows/publish.yml) attaches `results.json` to the release and sends it to the [Testo site](https://php-testo.github.io), which keeps every published run. It opens a PR there, or pushes directly when the repository variable `DOCS_PUBLISH_MODE` is `push`.

<!-- results:start -->
### SQLite (in memory)

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.1 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 3.3 µs | **22.3×** · 74.7 µs ±1% | **26.7×** · 89.4 µs ±3% | **29.1×** · 97.3 µs ±2% | **39.9×** · 133 µs ±1% | **23.8×** · 79.6 µs ±1% |
| List of 10 rows | 17.5 µs | **9.5×** · 166 µs ±1% | **11.3×** · 198 µs ±2% | **12.7×** · 223 µs ±5% | **14.1×** · 246 µs ±3% | **8.7×** · 153 µs ±4% |
| List of 100 rows | 144 µs | **5.5×** · 788 µs ±7% | **6.4×** · 923 µs ±3% | **6.8×** · 974 µs ±5% | **7.6×** · 1.09 ms ±2% | **4.4×** · 637 µs ±3% |
| List of 1000 rows | 1.35 ms | **4.3×** · 5.85 ms ±3% | **5.2×** · 6.99 ms ±2% | **5.3×** · 7.21 ms ±4% | **4.2×** · 5.68 ms ±2% | **2.6×** · 3.57 ms ±4% |
| 100 rows fetched again | 143 µs | **3.7×** · 531 µs ±6% | **3.6×** · 511 µs ±5% | **4.5×** · 645 µs ±8% | **7.6×** · 1.09 ms ±3% | **4.5×** · 644 µs ±3% |
| 100 rows as arrays | 48.0 µs | **8.6×** · 412 µs ±4% | **9.3×** · 444 µs ±4% | **10.1×** · 485 µs ±5% | **9.3×** · 445 µs ±7% | **12.5×** · 600 µs ±5% |
| Eager belongs-to, 100 posts | 216 µs | **9.6×** · 2.07 ms ±2% | **10.3×** · 2.22 ms ±4% | **6.8×** · 1.47 ms ±3% | **11.9×** · 2.58 ms ±2% | **5.7×** · 1.24 ms ±5% |
| Eager has-many, 20 users | 412 µs | **6.2×** · 2.54 ms ±2% | **6.4×** · 2.64 ms ±4% | **5.7×** · 2.34 ms ±3% | **7.2×** · 2.99 ms ±3% | **3.9×** · 1.62 ms ±2% |
| Lazy belongs-to, 100 posts | 206 µs | **7.8×** · 1.61 ms ±8% | **9.0×** · 1.86 ms ±3% | **10.3×** · 2.12 ms ±5% | **31.4×** · 6.49 ms ±3% | **14.4×** · 2.96 ms ±3% |
| All 10 000 posts | 15.91 ms | **4.1×** · 65.29 ms ±2% | **4.7×** · 74.58 ms ±5% | **4.6×** · 73.76 ms ±10% | **3.5×** · 56.18 ms ±2% | **2.4×** · 38.22 ms ±7% |
| Insert 100 users | 322 µs | **11.0×** · 3.55 ms ±8% | **17.7×** · 5.70 ms ±5% | **9.2×** · 2.96 ms ±3% | **22.3×** · 7.17 ms ±4% | **9.4×** · 3.02 ms ±3% |
| Insert 20 users + 100 posts | 453 µs | **9.5×** · 4.29 ms ±4% | **13.8×** · 6.26 ms ±7% | **7.4×** · 3.37 ms ±10% | **23.8×** · 10.80 ms ±3% | **7.9×** · 3.59 ms ±3% |
| Update 100 users | 263 µs | **18.5×** · 4.88 ms ±4% | **26.6×** · 7.01 ms ±2% | **10.8×** · 2.85 ms ±9% | **32.2×** · 8.48 ms ±3% | **10.4×** · 2.74 ms ±8% |
| Delete 100 posts | 267 µs | **14.1×** · 3.77 ms ±3% | **21.8×** · 5.84 ms ±6% | **11.5×** · 3.07 ms ±2% | **16.3×** · 4.35 ms ±3% | **7.4×** · 1.99 ms ±9% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DataMapper | Cycle ActiveRecord | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|---|
| 13.6 MiB | 36.7 MiB | 40.2 MiB | 22.1 MiB | 21.9 MiB | 18.7 MiB |

### PostgreSQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.1 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 151 µs | **1.8×** · 270 µs ±3% | **2.0×** · 298 µs ±2% | **2.3×** · 348 µs ±3% | **4.4×** · 661 µs ±1% | **3.7×** · 555 µs ±1% |
| List of 10 rows | 207 µs | **2.0×** · 411 µs ±1% | **2.2×** · 450 µs ±2% | **2.4×** · 494 µs ±5% | **3.7×** · 757 µs ±2% | **3.0×** · 625 µs ±3% |
| List of 100 rows | 379 µs | **3.0×** · 1.12 ms ±4% | **3.4×** · 1.29 ms ±2% | **3.6×** · 1.36 ms ±4% | **4.5×** · 1.70 ms ±3% | **3.1×** · 1.19 ms ±4% |
| List of 1000 rows | 2.46 ms | **2.9×** · 7.23 ms ±3% | **3.4×** · 8.26 ms ±3% | **3.7×** · 9.13 ms ±5% | **3.1×** · 7.75 ms ±2% | **2.0×** · 4.84 ms ±3% |
| 100 rows fetched again | 372 µs | **2.1×** · 792 µs ±3% | **2.1×** · 769 µs ±7% | **2.6×** · 969 µs ±3% | **4.6×** · 1.70 ms ±2% | **3.2×** · 1.19 ms ±3% |
| 100 rows as arrays | 249 µs | **2.6×** · 638 µs ±2% | **2.8×** · 704 µs ±3% | **3.2×** · 792 µs ±4% | **3.5×** · 872 µs ±4% | **4.4×** · 1.09 ms ±3% |
| Eager belongs-to, 100 posts | 810 µs | **3.3×** · 2.66 ms ±3% | **3.6×** · 2.92 ms ±4% | **2.7×** · 2.19 ms ±5% | **4.7×** · 3.81 ms ±3% | **2.9×** · 2.36 ms ±4% |
| Eager has-many, 20 users | 1.10 ms | **2.9×** · 3.23 ms ±3% | **3.1×** · 3.40 ms ±2% | **3.8×** · 4.14 ms ±3% | **3.9×** · 4.30 ms ±1% | **2.6×** · 2.85 ms ±3% |
| Lazy belongs-to, 100 posts | 1.99 ms | **2.0×** · 3.99 ms ±3% | **2.1×** · 4.26 ms ±2% | **2.5×** · 4.96 ms ±3% | **31.1×** · 61.92 ms ±0% | **26.5×** · 52.79 ms ±1% |
| All 10 000 posts | 27.25 ms | **3.1×** · 85.09 ms ±3% | **3.5×** · 95.58 ms ±5% | **3.5×** · 94.48 ms ±3% | **3.3×** · 88.86 ms ±5% | **2.0×** · 55.27 ms ±7% |
| Insert 100 users | 15.94 ms | **1.5×** · 24.44 ms ±3% | **3.5×** · 56.44 ms ±1% | **2.4×** · 38.98 ms ±2% | **3.9×** · 61.40 ms ±1% | **3.2×** · 51.51 ms ±1% |
| Insert 20 users + 100 posts | 21.37 ms | **1.5×** · 31.34 ms ±1% | **1.8×** · 38.47 ms ±2% | **2.3×** · 49.05 ms ±1% | **3.7×** · 78.40 ms ±0% | **3.0×** · 63.19 ms ±1% |
| Update 100 users | 15.66 ms | **1.7×** · 26.50 ms ±2% | **3.8×** · 59.15 ms ±2% | **1.7×** · 26.30 ms ±2% | **4.0×** · 62.05 ms ±1% | **3.3×** · 50.99 ms ±1% |
| Delete 100 posts | 14.02 ms | **1.6×** · 22.17 ms ±2% | **3.9×** · 54.32 ms ±1% | **1.7×** · 23.90 ms ±2% | **3.8×** · 53.64 ms ±1% | **3.3×** · 46.70 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DataMapper | Cycle ActiveRecord | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|---|
| 13.6 MiB | 33.8 MiB | 37.2 MiB | 22.1 MiB | 21.9 MiB | 18.1 MiB |

### MySQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.1 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 64.1 µs | **2.5×** · 158 µs ±8% | **2.6×** · 166 µs ±7% | **2.6×** · 169 µs ±7% | **4.0×** · 257 µs ±7% | **2.1×** · 138 µs ±11% |
| List of 10 rows | 75.1 µs | **3.1×** · 230 µs ±9% | **3.6×** · 268 µs ±7% | **3.5×** · 264 µs ±6% | **4.6×** · 343 µs ±5% | **2.6×** · 199 µs ±7% |
| List of 100 rows | 223 µs | **3.3×** · 737 µs ±3% | **4.1×** · 908 µs ±7% | **3.9×** · 867 µs ±6% | **4.5×** · 1.01 ms ±5% | **2.6×** · 588 µs ±6% |
| List of 1000 rows | 1.57 ms | **3.0×** · 4.78 ms ±1% | **3.5×** · 5.51 ms ±2% | **3.7×** · 5.74 ms ±1% | **2.8×** · 4.47 ms ±3% | **1.7×** · 2.69 ms ±4% |
| 100 rows fetched again | 246 µs | **2.2×** · 535 µs ±5% | **2.0×** · 489 µs ±7% | **2.4×** · 589 µs ±5% | **4.2×** · 1.03 ms ±6% | **2.3×** · 558 µs ±6% |
| 100 rows as arrays | 135 µs | **3.2×** · 435 µs ±6% | **3.4×** · 465 µs ±8% | **3.4×** · 454 µs ±12% | **4.0×** · 539 µs ±8% | **3.6×** · 485 µs ±9% |
| Eager belongs-to, 100 posts | 368 µs | **4.9×** · 1.79 ms ±3% | **5.1×** · 1.89 ms ±3% | **3.4×** · 1.24 ms ±7% | **6.4×** · 2.35 ms ±3% | **3.0×** · 1.12 ms ±6% |
| Eager has-many, 20 users | 734 µs | **3.2×** · 2.36 ms ±3% | **3.4×** · 2.53 ms ±3% | **2.8×** · 2.05 ms ±5% | **4.0×** · 2.93 ms ±4% | **2.1×** · 1.57 ms ±3% |
| Lazy belongs-to, 100 posts | 963 µs | **2.4×** · 2.31 ms ±7% | **2.5×** · 2.45 ms ±8% | **2.5×** · 2.44 ms ±6% | **22.3×** · 21.52 ms ±3% | **10.3×** · 9.90 ms ±5% |
| All 10 000 posts | 15.38 ms | **3.6×** · 55.79 ms ±2% | **3.9×** · 59.96 ms ±2% | **3.9×** · 59.31 ms ±3% | **3.0×** · 46.85 ms ±6% | **2.0×** · 31.44 ms ±5% |
| Insert 100 users | 7.02 ms | **1.5×** · 10.88 ms ±4% | **4.3×** · 29.89 ms ±2% | **1.4×** · 9.85 ms ±4% | **3.8×** · 26.42 ms ±2% | **1.4×** · 10.02 ms ±5% |
| Insert 20 users + 100 posts | 9.53 ms | **1.6×** · 14.88 ms ±3% | **2.2×** · 21.41 ms ±2% | **1.3×** · 12.77 ms ±2% | **3.6×** · 34.46 ms ±2% | **1.4×** · 13.21 ms ±4% |
| Update 100 users | 8.12 ms | **1.9×** · 15.59 ms ±3% | **4.3×** · 35.03 ms ±2% | **1.4×** · 11.00 ms ±3% | **3.3×** · 27.07 ms ±2% | **1.5×** · 11.85 ms ±3% |
| Delete 100 posts | 7.39 ms | **1.6×** · 11.93 ms ±3% | **4.1×** · 30.51 ms ±2% | **1.3×** · 9.96 ms ±5% | **2.9×** · 21.15 ms ±2% | **1.3×** · 9.77 ms ±3% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DataMapper | Cycle ActiveRecord | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|---|
| 16.7 MiB | 33.8 MiB | 37.3 MiB | 25.3 MiB | 21.9 MiB | 18.9 MiB |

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
- **Lazy relations.** With Cycle DataMapper (PromiseMapper) a lazy relation holds a `Promise` the code calls `fetch()` on; Cycle ActiveRecord and Doctrine put a proxy object there; Eloquent and Yii load it on property or method access.
- **Eager loading.** Cycle and Doctrine join the author into the posts query; Cycle loads a has-many collection with a second query, Doctrine fetch-joins it. Eloquent and Yii load every eager relation with a second query.
- **Writing.** The data mappers collect the changes and flush them in one unit of work: one `run()` for Cycle DataMapper, one `flush()` for Doctrine. The ActiveRecords save one record per call, each in its own unit of work: `saveOrFail()` for Cycle ActiveRecord, `save()` for Eloquent and Yii.
- **Saving a graph.** Both Cycle modes and Doctrine save the posts by cascade from their user; with Eloquent the posts are saved through the relation, with Yii one by one.

## Running locally

Requires PHP 8.5 with `pdo_sqlite` (and `pdo_pgsql`, `pdo_mysql` for those databases).

```shell
composer install
for c in contenders/*/; do composer install --working-dir="$c"; done

php bin/verify                  # every contender does the same work as PDO
php bin/run                     # all contenders on SQLite: results/sqlite/*.xml
php bin/report                  # the tables
php bin/report --json=results.json && php bin/validate results.json

docker compose up -d --wait     # PostgreSQL on 15432, MySQL on 13306
DB=pgsql php bin/run cycle doctrine -- --iterations=5
```

`bin/run` passes everything after `--` to PHPBench. The connection is set by `DB` (`sqlite`, `pgsql`, `mysql`) and `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`.

## Adding a contender

1. Create `contenders/<name>` with a `composer.json` that autoloads `DbInterop\Benchmarks\<Name>\` from `src/`.
2. Put the entities into `src/` and a `bench/<Name>Bench.php` extending [`OrmBench`](src/OrmBench.php).
3. Register it in [`Contenders`](src/Contenders.php) and make `php bin/verify <name>` pass.
