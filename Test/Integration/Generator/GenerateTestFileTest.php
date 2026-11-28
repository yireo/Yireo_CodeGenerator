<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration\Generator;

use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Generator\ModuleContextFactory;
use Yireo\CodeGenerator\Generator\PhpGeneratorFactory;
use Yireo\CodeGenerator\Model\ClassStubFactory;

final class GenerateTestFileTest extends TestCase
{
    use FixtureModuleTrait;

    protected function setUp(): void
    {
        $this->registerFixtureModule();
    }

    protected function tearDown(): void
    {
        $this->removeFixtureModule();
    }

    public function testGeneratesParsableTestFile(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $classStubFactory = $objectManager->get(ClassStubFactory::class);
        $namespace = str_replace('_', '\\', $this->fixtureModuleName);
        $testStub = $classStubFactory->createTest($classStubFactory->create($this->fixtureModuleName, $namespace.'\\Model\\Foo'), 'unit');

        $phpGenerator = $objectManager->get(PhpGeneratorFactory::class)->create($testStub);
        $phpGenerator->addClassMethod('testFoo', '$this->assertSame(?, ?);', ['foo', 'foo']);

        $relativeFile = substr($testStub->getRelativePath(), strlen('Test/Unit/'));
        $objectManager->get(ModuleContextFactory::class)->create($this->fixtureModuleName, 'unit')
            ->writeTestFile($relativeFile, $phpGenerator->output());

        $file = $this->fixtureModulePath.'/Test/Unit/Model/FooTest.php';
        $this->assertFileExists($file);
        $contents = (string)file_get_contents($file);
        $this->assertNotEmpty(token_get_all($contents, TOKEN_PARSE));
        $this->assertStringContainsString('namespace '.$namespace.'\\Test\\Unit\\Model;', $contents);
        $this->assertStringContainsString('final class FooTest extends TestCase', $contents);
        $this->assertStringContainsString("\$this->assertSame('foo', 'foo');", $contents);
    }
}
