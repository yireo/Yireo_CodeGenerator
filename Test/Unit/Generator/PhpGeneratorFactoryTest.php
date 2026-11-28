<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Unit\Generator;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Filesystem;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Generator\PhpGenerator;
use Yireo\CodeGenerator\Generator\PhpGeneratorFactory;
use Yireo\CodeGenerator\Model\ClassStub;
use Yireo\CodeGenerator\Model\NameValidator;

final class PhpGeneratorFactoryTest extends TestCase
{
    public function testCreatesFinalTestCaseClass(): void
    {
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());

        $this->assertInstanceOf(PhpGenerator::class, $phpGenerator);
        $classType = $phpGenerator->getClassType();
        $this->assertSame('FooTest', $classType->getName());
        $this->assertTrue($classType->isFinal());
        $this->assertSame('PHPUnit\\Framework\\TestCase', $classType->getExtends());
        $this->assertSame('Yireo\\Example\\Test\\Unit\\Model', $phpGenerator->getNamespace()->getName());
        $this->assertContains('PHPUnit\\Framework\\TestCase', $phpGenerator->getNamespace()->getUses());
    }

    private function createClassStub(): ClassStub
    {
        return new ClassStub(
            $this->createMock(ComponentRegistrar::class),
            $this->createMock(Filesystem::class),
            new NameValidator(),
            'Yireo_Example',
            'Yireo\\Example\\Test\\Unit\\Model\\FooTest'
        );
    }
}
