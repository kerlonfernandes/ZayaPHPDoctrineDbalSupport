<?php

/**
 * Doctrine Migrations: paths, tabela de tracking.
 * A ligação à BD está em `config/cli-config.php` (mesmo DBAL que a app).
 *
 * Instalado em `config/migrations.php` pelo pacote doctrine-stack (`lib.conf` → copy).
 *
 * ORM (aplicação) partilha a mesma ligação DBAL; as **classes** em `migrations/` não devem depender de entidades ORM.
 */
return [
    'table_storage' => [
        'table_name'                 => 'doctrine_migration_versions',
        'version_column_name'        => 'version',
        'version_column_length'      => 191,
        'executed_at_column_name'   => 'executed_at',
        'execution_time_column_name' => 'execution_time',
    ],
    'migrations_paths' => [
        'DoctrineMigrations' => dirname(__DIR__) . '/migrations',
    ],
    'all_or_nothing'          => false,
    'check_database_platform' => true,
];
