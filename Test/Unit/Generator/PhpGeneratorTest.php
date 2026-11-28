<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Unit\Generator;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Filesystem;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Generator\PhpGeneratorFactory;
use Yireo\CodeGenerator\Model\ClassStub;
use Yireo\CodeGenerator\Model\NameValidator;

final class PhpGeneratorTest extends TestCase
{
    public function testPlaceholderArgumentsAreExportedAsLiterals(): void
    {
        $value = "foo'; system('id'); //";
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());
        $phpGenerator->addClassMethod('testFoo', '$this->assertSame(?, $value);', [$value]);

        $output = $phpGenerator->output();
        $this->assertStringContainsString('namespace Yireo\\Example\\Test\\Unit;', $output);
        $this->assertStringContainsString('final class FooTest extends TestCase', $output);
        $this->assertStringContainsString(var_export($value, true), $output);
        $this->assertStringNotContainsString("'foo'; system", $output);
    }

    public function testClassMethodIsFinalPublicVoid(): void
    {
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());
        $phpGenerator->addClassMethod('testFoo', '$this->assertTrue(true);');

        $method = $phpGenerator->getClassType()->getMethod('testFoo');
        $this->assertTrue($method->isFinal());
        $this->assertSame('public', $method->getVisibility());
        $this->assertSame('void', $method->getReturnType());
        $this->assertStringContainsString('final public function testFoo(): void', $phpGenerator->output());
    }

    public function testTraitUseAndConstant(): void
    {
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());
        $phpGenerator->addTrait('Yireo\\Example\\Test\\Traits\\FooTrait');
        $phpGenerator->addUse('Magento\\TestFramework\\Helper\\Bootstrap', 'MagentoBootstrap');
        $phpGenerator->addConstant('MODULE_NAME', 'Yireo_Example');

        $output = $phpGenerator->output();
        $this->assertStringContainsString('use Yireo\\Example\\Test\\Traits\\FooTrait;', $output);
        $this->assertStringContainsString('use FooTrait;', $output);
        $this->assertStringContainsString('use Magento\\TestFramework\\Helper\\Bootstrap as MagentoBootstrap;', $output);
        $this->assertStringContainsString("const MODULE_NAME = 'Yireo_Example';", $output);
    }

    public function testOutputIsValidStrictPhp(): void
    {
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());
        $phpGenerator->addClassMethod('testFoo', '$this->assertSame(?, ?);', ['a', 'a']);

        $output = $phpGenerator->output();
        $this->assertStringStartsWith('<?php', $output);
        $this->assertStringContainsString('declare(strict_types=1);', $output);
        $this->assertStringContainsString('use PHPUnit\\Framework\\TestCase;', $output);
        $this->assertNotEmpty(token_get_all($output, TOKEN_PARSE));
    }

    public function testOutputCanBeCalledTwice(): void
    {
        $phpGenerator = (new PhpGeneratorFactory())->create($this->createClassStub());
        $phpGenerator->addClassMethod('testFoo', '$this->assertTrue(true);');

        $this->assertSame($phpGenerator->output(), $phpGenerator->output());
    }

    private function createClassStub(): ClassStub
    {
        return new ClassStub(
            $this->createMock(ComponentRegistrar::class),
            $this->createMock(Filesystem::class),
            new NameValidator(),
            'Yireo_Example',
            'Yireo\\Example\\Test\\Unit\\FooTest'
        );
    }
}
