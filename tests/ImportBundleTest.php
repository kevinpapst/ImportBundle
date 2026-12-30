<?php

/*
 * This file is part of the "Import bundle" for Kimai.
 * All rights reserved by Kevin Papst (www.kevinpapst.de).
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace KimaiPlugin\ImportBundle\Tests;

use App\Plugin\PluginInterface;
use KimaiPlugin\ImportBundle\ImportBundle;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ImportBundle::class)]
class ImportBundleTest extends TestCase
{
    public function testImplementsPluginInterface(): void
    {
        $bundle = new ImportBundle();

        self::assertInstanceOf(PluginInterface::class, $bundle);
    }
}
