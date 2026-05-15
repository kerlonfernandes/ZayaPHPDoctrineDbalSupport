# Install (ZayaPHP support — commands and file copies only)

Order: **1 → 2** for the database stack; **3** optional (ORM).

*Português:* [INSTALAR.md](./INSTALAR.md)

## 1. Doctrine DBAL + Migrations (GitHub)

Official metapackage repository: **[kerlonfernandes/ZayaPHPDoctrineDbalSupport](https://github.com/kerlonfernandes/ZayaPHPDoctrineDbalSupport)**.

From the API project root:

```bash
composer run doctrine:install -- kerlonfernandes/ZayaPHPDoctrineDbalSupport main
```

Change `main` if you use another branch. Same as `composer run package:install -- …`.

The package `lib.conf` copies **`config/cli-config.php`** and **`config/migrations.php`** into the API (only if they do not already exist — `if_not_exists`).

**Monorepo (iterate on the package from this tree):**

```bash
composer run package:install -- ./support/doctrine-stack
```

## 2. Migrations (CLI)

After step 1:

```bash
composer run migrations:status
composer run migrations:migrate
composer run migrations:create
```

## 3. Doctrine ORM (optional)

After step 1:

```bash
composer run orm:install
cp config/orm.dist.php config/orm.php
cp support/doctrine-stack/EntityManagerFactory.example.php app/Database/Orm/EntityManagerFactory.php
```

If you installed only from GitHub (`doctrine:install`), the ORM example lives under `packages/zayaphp-doctrine-dbal-support/EntityManagerFactory.example.php`.

Entities go under `app/Entities/` — see **`docs/php/doctrine-orm.md`**.
