# Instalar (suporte ZayaPHP — só comandos e cópias)

Ordem: **1 → 2** para BD; **3** opcional (ORM).

*English:* [INSTALL.md](./INSTALL.md)

## 1. Doctrine DBAL + Migrations (GitHub)

Repo oficial do metapackage: **[kerlonfernandes/ZayaPHPDoctrineDbalSupport](https://github.com/kerlonfernandes/ZayaPHPDoctrineDbalSupport)**.

Na raiz do projecto API:

```bash
composer run doctrine:install -- kerlonfernandes/ZayaPHPDoctrineDbalSupport main
```

Troca `main` se usares outro branch. Equivale a `composer run package:install -- …`.

O `lib.conf` do pacote copia **`config/cli-config.php`** e **`config/migrations.php`** para o API (só se ainda não existirem — `if_not_exists`).

**Monorepo (desenvolver o pacote a partir desta árvore):**

```bash
composer run package:install -- ./support/doctrine-stack
```

## 2. Migrations (CLI)

Após o passo 1:

```bash
composer run migrations:status
composer run migrations:migrate
composer run migrations:create
```

## 3. Doctrine ORM (opcional)

Após o passo 1:

```bash
composer run orm:install
cp config/orm.dist.php config/orm.php
cp support/doctrine-stack/EntityManagerFactory.example.php app/Database/Orm/EntityManagerFactory.php
```

Se o stack veio só do GitHub (`doctrine:install`), o exemplo ORM fica em `packages/zayaphp-doctrine-dbal-support/EntityManagerFactory.example.php`.

Entidades em `app/Entities/` — pormenores em `docs/php/doctrine-orm.md`.
