<?php

namespace Base\Health\Tests;

use Base\Database\Repository\Repositories;
use Base\Health\Entity\Fee;
use Base\Health\HealthBundle;
use Base\Testing\PackageKernel;
use Base\Testing\WithoutPackages;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * omnipack/health 2.2 requires no Doctrine package: Doctrine's namespaces made absent from the process
 * (Base\Testing\WithoutPackages), the bundle on the core alone and omnibridge/eloquent on SQLite
 * (Base\Testing\PackageKernel). Its entities are discovered, omnibridge:schema:create makes their tables, a fee
 * is written and read back through its repository.
 */
final class WithoutDoctrineTest extends TestCase
{
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testTheHealthPracticeRunsWithoutDoctrine(): void
    {
        if (!class_exists(PackageKernel::class) || !class_exists('Omnibridge\\Eloquent\\Omnibase\\EloquentPersistence') || !\extension_loaded('pdo_sqlite')) {
            self::markTestSkipped('Needs omnisense/omnibase 7.2, omnibridge/eloquent and pdo_sqlite.');
        }
        ini_set('memory_limit', '1G');
        // Doctrine, and the video gateways office suggests.
        WithoutPackages::install([...WithoutPackages::DOCTRINE, 'Omnimeet\\Direct\\', 'Omnimeet\\Jitsi\\']);
        self::assertFalse(class_exists(\Doctrine\ORM\EntityManager::class));

        $kernel = new PackageKernel([\League\FlysystemBundle\FlysystemBundle::class, \Base\Admin\AdminBundle::class, \Omnimeet\Bridge\Symfony\OmnimeetBundle::class, \Base\Office\OfficeBundle::class, HealthBundle::class], ['framework' => ['http_client' => true, 'lock' => true], 'office' => ['recipient' => 'contact@example.org', 'sender' => 'noreply@example.org'], 'flysystem' => ['storages' => ['local.cache' => ['adapter' => 'local', 'options' => ['directory' => sys_get_temp_dir().'/flysystem-cache']]]]], name: 'health-without-doctrine');
        $kernel->clean();
        ob_start(); // omnibase's cache warmers say what they warm
        try {
            $kernel->createSchema();
        } finally {
            ob_end_clean();
        }
        $container = $kernel->getContainer();
        self::assertSame('eloquent', $container->getParameter('base.persistence'));

        $pdo = $container->get('omnibridge.eloquent.connection')->getPdo();
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(\PDO::FETCH_COLUMN);
        foreach (['health_fee', 'health_patient_profile', 'office'] as $table) {
            self::assertContains($table, $tables, $table.' made by omnibridge:schema:create');
        }

        $unitOfWork = $container->get(\Base\Contract\UnitOfWork::class);
        $unitOfWork->persist(new Fee('Consultation', '30.00'));
        $unitOfWork->flush();
        $unitOfWork->clear();
        self::assertSame('30.00', $container->get(Repositories::class)->of(Fee::class)->findOneBy(['label' => 'Consultation'])?->getAmount());

        self::assertSame([], array_values(array_filter(get_declared_classes(), static fn (string $class): bool => str_starts_with($class, 'Doctrine\\ORM\\') || str_starts_with($class, 'Symfony\\Bridge\\Doctrine\\'))));
        $kernel->shutdown();
        $kernel->clean();
    }
}
