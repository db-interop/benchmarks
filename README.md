# PHP ORM benchmarks

The same scenarios on Cycle ORM (as a data mapper with [PromiseMapper](https://github.com/cycle/orm-promise-mapper) and as [ActiveRecord](https://github.com/cycle/active-record)), Doctrine ORM, Eloquent and Yii ActiveRecord, each measured against hand-written PDO code doing the same work, on SQLite, PostgreSQL and MySQL.

## Results

The tables below are written by the [Benchmarks](.github/workflows/benchmarks.yml) workflow on a GitHub-hosted runner (ubuntu-24.04). Each release of this repository carries the results of the ORM versions it ships:

1. [Renovate](.github/renovate.json) opens a `deps:` PR for every new release of an ORM under test, and [Verify](.github/workflows/verify.yml) checks that every contender still does the same work as PDO.
2. Once merged, [release-please](.github/workflows/create-release.yml) opens or updates the release PR, and the benchmarks run on its branch and commit these tables into it.
3. Merging the release PR publishes the release with its changelog and its results.

<!-- results:start -->
### SQLite (in memory)

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.0 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 2.3 µs | **24.1×** · 56.6 µs ±4% | **28.7×** · 67.3 µs ±1% | **30.6×** · 71.7 µs ±1% | **41.3×** · 96.9 µs ±2% | **24.2×** · 56.7 µs ±2% |
| List of 10 rows | 12.7 µs | **9.8×** · 124 µs ±2% | **11.6×** · 147 µs ±1% | **12.5×** · 158 µs ±2% | **14.1×** · 179 µs ±1% | **8.7×** · 111 µs ±1% |
| List of 100 rows | 101 µs | **6.2×** · 620 µs ±1% | **7.3×** · 732 µs ±3% | **7.2×** · 727 µs ±2% | **7.8×** · 784 µs ±1% | **4.7×** · 478 µs ±4% |
| List of 1000 rows | 957 µs | **4.8×** · 4.60 ms ±2% | **5.6×** · 5.40 ms ±2% | **5.5×** · 5.30 ms ±1% | **4.1×** · 3.96 ms ±2% | **2.7×** · 2.55 ms ±3% |
| 100 rows fetched again | 101 µs | **5.2×** · 520 µs ±2% | **4.9×** · 499 µs ±4% | **4.7×** · 477 µs ±4% | **7.8×** · 788 µs ±2% | **4.4×** · 446 µs ±6% |
| 100 rows as arrays | 33.2 µs | **9.3×** · 310 µs ±3% | **10.3×** · 343 µs ±2% | **10.6×** · 352 µs ±4% | **8.9×** · 296 µs ±6% | **12.8×** · 426 µs ±2% |
| Eager belongs-to, 100 posts | 151 µs | **10.7×** · 1.61 ms ±3% | **11.4×** · 1.73 ms ±3% | **7.0×** · 1.06 ms ±1% | **12.3×** · 1.86 ms ±2% | **6.0×** · 909 µs ±5% |
| Eager has-many, 20 users | 290 µs | **6.6×** · 1.91 ms ±3% | **6.9×** · 2.01 ms ±4% | **6.0×** · 1.74 ms ±1% | **7.7×** · 2.22 ms ±2% | **4.1×** · 1.19 ms ±6% |
| Lazy belongs-to, 100 posts | 145 µs | **8.3×** · 1.20 ms ±3% | **9.4×** · 1.36 ms ±3% | **10.8×** · 1.57 ms ±4% | **33.2×** · 4.82 ms ±2% | **14.8×** · 2.15 ms ±3% |
| All 10 000 posts | 10.42 ms | **4.7×** · 49.33 ms ±2% | **5.1×** · 53.29 ms ±1% | **5.2×** · 54.28 ms ±2% | **3.7×** · 38.51 ms ±8% | **2.4×** · 25.50 ms ±0% |
| Insert 100 users | 238 µs | **11.3×** · 2.68 ms ±4% | **19.4×** · 4.63 ms ±2% | **8.9×** · 2.13 ms ±2% | **22.2×** · 5.29 ms ±3% | **9.4×** · 2.23 ms ±2% |
| Insert 20 users + 100 posts | 332 µs | **10.5×** · 3.48 ms ±2% | **14.6×** · 4.86 ms ±2% | **7.6×** · 2.51 ms ±7% | **24.0×** · 7.96 ms ±3% | **8.2×** · 2.73 ms ±5% |
| Update 100 users | 186 µs | **19.9×** · 3.69 ms ±2% | **27.2×** · 5.06 ms ±2% | **11.7×** · 2.17 ms ±4% | **31.9×** · 5.93 ms ±2% | **10.0×** · 1.87 ms ±6% |
| Delete 100 posts | 196 µs | **14.3×** · 2.79 ms ±4% | **21.2×** · 4.15 ms ±2% | **11.5×** · 2.25 ms ±4% | **16.7×** · 3.27 ms ±4% | **7.4×** · 1.44 ms ±6% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DataMapper | Cycle ActiveRecord | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|---|
| 13.6 MiB | 36.7 MiB | 40.2 MiB | 22.1 MiB | 21.9 MiB | 18.7 MiB |

### PostgreSQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.0 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 119 µs | **2.2×** · 260 µs ±3% | **2.5×** · 294 µs ±3% | **2.9×** · 339 µs ±5% | **5.1×** · 604 µs ±1% | **4.1×** · 487 µs ±2% |
| List of 10 rows | 178 µs | **2.3×** · 418 µs ±3% | **2.5×** · 454 µs ±3% | **2.8×** · 501 µs ±3% | **4.0×** · 710 µs ±2% | **3.2×** · 572 µs ±2% |
| List of 100 rows | 357 µs | **3.3×** · 1.17 ms ±5% | **3.7×** · 1.32 ms ±3% | **3.8×** · 1.35 ms ±3% | **5.0×** · 1.80 ms ±2% | **3.1×** · 1.10 ms ±2% |
| List of 1000 rows | 2.35 ms | **3.2×** · 7.42 ms ±6% | **4.0×** · 9.48 ms ±6% | **4.1×** · 9.72 ms ±2% | **3.2×** · 7.64 ms ±4% | **2.0×** · 4.69 ms ±3% |
| 100 rows fetched again | 352 µs | **2.7×** · 952 µs ±5% | **2.9×** · 1.04 ms ±5% | **2.8×** · 980 µs ±5% | **4.9×** · 1.74 ms ±2% | **3.0×** · 1.06 ms ±8% |
| 100 rows as arrays | 243 µs | **2.7×** · 651 µs ±4% | **3.1×** · 760 µs ±4% | **3.2×** · 782 µs ±3% | **3.7×** · 888 µs ±8% | **4.1×** · 989 µs ±5% |
| Eager belongs-to, 100 posts | 724 µs | **3.7×** · 2.70 ms ±2% | **4.6×** · 3.34 ms ±5% | **2.9×** · 2.12 ms ±4% | **5.3×** · 3.87 ms ±3% | **3.0×** · 2.16 ms ±4% |
| Eager has-many, 20 users | 1.01 ms | **3.2×** · 3.27 ms ±5% | **3.7×** · 3.76 ms ±5% | **3.3×** · 3.29 ms ±4% | **4.4×** · 4.42 ms ±2% | **2.7×** · 2.68 ms ±4% |
| Lazy belongs-to, 100 posts | 1.61 ms | **2.4×** · 3.77 ms ±4% | **2.6×** · 4.24 ms ±3% | **3.1×** · 4.98 ms ±4% | **35.1×** · 56.38 ms ±1% | **28.8×** · 46.22 ms ±1% |
| All 10 000 posts | 35.79 ms | **2.7×** · 97.50 ms ±5% | **3.1×** · 112.39 ms ±2% | **2.7×** · 97.34 ms ±1% | **2.7×** · 95.16 ms ±3% | **1.8×** · 62.94 ms ±3% |
| Insert 100 users | 12.99 ms | **1.7×** · 21.99 ms ±2% | **4.1×** · 52.81 ms ±2% | **2.7×** · 35.02 ms ±2% | **4.3×** · 56.20 ms ±1% | **3.4×** · 44.78 ms ±2% |
| Insert 20 users + 100 posts | 17.74 ms | **1.7×** · 30.15 ms ±4% | **2.2×** · 39.04 ms ±3% | **2.6×** · 45.87 ms ±2% | **4.0×** · 71.75 ms ±1% | **3.2×** · 55.90 ms ±2% |
| Update 100 users | 12.21 ms | **2.1×** · 25.29 ms ±5% | **4.4×** · 53.59 ms ±1% | **2.0×** · 24.96 ms ±2% | **4.7×** · 56.97 ms ±1% | **3.7×** · 44.74 ms ±1% |
| Delete 100 posts | 10.53 ms | **1.8×** · 19.00 ms ±4% | **4.6×** · 48.58 ms ±3% | **2.1×** · 22.09 ms ±3% | **4.4×** · 46.70 ms ±2% | **3.7×** · 38.69 ms ±1% |

Peak memory of the process loading all 10 000 posts:

| PDO | Cycle DataMapper | Cycle ActiveRecord | Doctrine ORM | Eloquent | Yii ActiveRecord |
|---|---|---|---|---|---|
| 13.6 MiB | 33.8 MiB | 37.2 MiB | 22.1 MiB | 21.9 MiB | 18.1 MiB |

### MySQL

PHP 8.5.13, Linux, 2026-12-01. Each cell: time relative to hand-written PDO (lower is better), then the time per operation and its relative standard deviation. PDO runs alongside every contender on the same runner; the PDO column is the median of those runs.

| Scenario | PDO | Cycle DataMapper 2.19.0 | Cycle ActiveRecord 1.2.1 | Doctrine ORM 3.8.0 | Eloquent 13.44.1 | Yii ActiveRecord 1.1.0 |
|---|---|---|---|---|---|---|
| Find by primary key | 178 µs | **1.8×** · 315 µs ±2% | **2.0×** · 351 µs ±3% | **1.9×** · 332 µs ±2% | **3.0×** · 540 µs ±2% | **1.6×** · 287 µs ±3% |
| List of 10 rows | 202 µs | **2.1×** · 428 µs ±2% | **2.3×** · 468 µs ±3% | **2.3×** · 472 µs ±3% | **3.2×** · 649 µs ±2% | **1.8×** · 366 µs ±3% |
| List of 100 rows | 397 µs | **3.0×** · 1.21 ms ±4% | **3.5×** · 1.39 ms ±4% | **3.5×** · 1.38 ms ±5% | **4.1×** · 1.63 ms ±2% | **2.2×** · 869 µs ±2% |
| List of 1000 rows | 2.28 ms | **3.5×** · 8.09 ms ±2% | **4.2×** · 9.47 ms ±4% | **4.2×** · 9.55 ms ±8% | **3.3×** · 7.48 ms ±2% | **2.0×** · 4.45 ms ±4% |
| 100 rows fetched again | 397 µs | **2.6×** · 1.03 ms ±4% | **2.7×** · 1.06 ms ±4% | **2.5×** · 999 µs ±3% | **4.1×** · 1.64 ms ±1% | **2.2×** · 883 µs ±2% |
| 100 rows as arrays | 275 µs | **2.6×** · 722 µs ±2% | **2.8×** · 765 µs ±5% | **2.8×** · 783 µs ±4% | **2.9×** · 805 µs ±3% | **2.9×** · 790 µs ±10% |
| Eager belongs-to, 100 posts | 677 µs | **4.0×** · 2.70 ms ±2% | **4.3×** · 2.90 ms ±1% | **3.0×** · 2.00 ms ±7% | **5.4×** · 3.67 ms ±2% | **2.5×** · 1.71 ms ±2% |
| Eager has-many, 20 users | 1.30 ms | **2.9×** · 3.75 ms ±1% | **3.0×** · 3.94 ms ±3% | **2.6×** · 3.36 ms ±6% | **3.5×** · 4.56 ms ±7% | **1.9×** · 2.45 ms ±4% |
| Lazy belongs-to, 100 posts | 2.27 ms | **2.0×** · 4.61 ms ±3% | **2.1×** · 4.81 ms ±3% | **2.1×** · 4.80 ms ±3% | **22.6×** · 51.25 ms ±1% | **11.3×** · 25.65 ms ±1% |
| All 10 000 posts | 27.43 ms | **3.6×** · 99.89 ms ±1% | **4.0×** · 110.30 ms ±3% | **3.6×** · 99.18 ms ±4% | **2.9×** · 78.62 ms ±3% | **2.0×** · 53.97 ms ±9% |
| Insert 100 users | 18.56 ms | **1.5×** · 28.33 ms ±1% | **3.5×** · 65.31 ms ±1% | **1.3×** · 24.38 ms ±2% | **2.9×** · 53.36 ms ±1% | **1.4×** · 25.58 ms ±1% |
| Insert 20 users + 100 posts | 23.98 ms | **1.5×** · 36.02 ms ±1% | **1.8×** · 44.00 ms ±1% | **1.3×** · 31.39 ms ±2% | **2.8×** · 67.72 ms ±1% | **1.3×** · 32.29 ms ±1% |
| Update 100 users | 20.73 ms | **1.7×** · 34.31 ms ±1% | **3.4×** · 69.99 ms ±1% | **1.3×** · 26.74 ms ±2% | **2.7×** · 55.79 ms ±1% | **1.4×** · 28.01 ms ±2% |
| Delete 100 posts | 19.32 ms | **1.5×** · 29.64 ms ±2% | **3.4×** · 64.86 ms ±1% | **1.3×** · 25.22 ms ±2% | **2.4×** · 45.86 ms ±1% | **1.3×** · 24.24 ms ±2% |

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
