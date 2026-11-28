<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Unit\Generator;

use Magento\Framework\ObjectManagerInterface;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Generator\ModuleContext;
use Yireo\CodeGenerator\Generator\ModuleContextFactory;

final class ModuleContextFactoryTest extends TestCase
{
    public function testCreatePassesArguments(): void
    {
        $moduleContext = $this->createMock(ModuleContext::class);
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->expects($this->once())
            ->method('create')
            ->with(ModuleContext::class, ['moduleName' => 'Yireo_Example', 'testType' => 'unit'])
            ->willReturn($moduleContext);

        $this->assertSame($moduleContext, (new ModuleContextFactory($objectManager))->create('Yireo_Example', 'unit'));
    }
}
