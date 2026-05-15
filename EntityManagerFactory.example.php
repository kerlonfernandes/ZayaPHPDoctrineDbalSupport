<?php

declare(strict_types=1);

namespace App\Database\Orm;

use App\Database\Database;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\ORMSetup;
use Symfony\Component\Cache\Adapter\ArrayAdapter;
use Symfony\Component\Cache\Adapter\FilesystemAdapter;

final class EntityManagerFactory
{
    /**
     * Constrói o EntityManager com config/orm.php e a ligação DBAL do projecto.
     */
    public static function create(): EntityManagerInterface
    {
        if (!class_exists(EntityManager::class)) {
            throw new \RuntimeException(
                'Doctrine ORM is not installed. Run: composer run orm:install'
            );
        }

        $root = dirname(__DIR__, 3);
        $configFile = $root . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'orm.php';
        if (!is_file($configFile)) {
            throw new \RuntimeException(
                'Missing config/orm.php. Copy config/orm.dist.php to config/orm.php (ver support/INSTALAR.md).'
            );
        }

        /** @var array{entity_paths: list<string>, dev_mode?: bool, proxy_dir: string, cache_dir?: string|null} $orm */
        $orm = require $configFile;

        $dev = (bool) ($orm['dev_mode'] ?? false);
        $proxyDir = $orm['proxy_dir'];
        if (!is_dir($proxyDir) && !@mkdir($proxyDir, 0775, true) && !is_dir($proxyDir)) {
            throw new \RuntimeException('Cannot create proxy directory: ' . $proxyDir);
        }

        $cacheDir = $orm['cache_dir'] ?? ($root . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'doctrine' . DIRECTORY_SEPARATOR . 'cache');
        if (!$dev && !is_dir($cacheDir) && !@mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
            throw new \RuntimeException('Cannot create cache directory: ' . $cacheDir);
        }

        $metadataCache = $dev
            ? new ArrayAdapter()
            : new FilesystemAdapter(namespace: 'doctrine_orm', defaultLifetime: 0, directory: $cacheDir);

        $doctrineConfig = ORMSetup::createAttributeMetadataConfiguration(
            $orm['entity_paths'],
            $dev,
            $proxyDir,
            $metadataCache,
        );

        $connection = Database::connection();
        if (!$connection instanceof Connection) {
            throw new \RuntimeException('Database::connection() must return Doctrine\DBAL\Connection for ORM.');
        }

        return new EntityManager($connection, $doctrineConfig);
    }
}
