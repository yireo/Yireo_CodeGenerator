<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration\Generator;

use InvalidArgumentException;
use Magento\Framework\Component\ComponentRegistrar;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Generator\ModuleContextFactory;

final class ModuleContextTest extends TestCase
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

    public function testResolvesRealModule(): void
    {
        $moduleContext = $this->getFactory()->create('Yireo_CodeGenerator', 'integration');
        $modulePath = Bootstrap::getObjectManager()->get(ComponentRegistrar::class)
            ->getPath(ComponentRegistrar::MODULE, 'Yireo_CodeGenerator');

        $this->assertSame($modulePath, $moduleContext->getPath());
        $this->assertSame('Yireo\\CodeGenerator\\Test\\Integration', $moduleContext->getTestNamespace());
    }

    public function testWritesTestFileInFixtureModule(): void
    {
        $moduleContext = $this->getFactory()->create($this->fixtureModuleName, 'unit');
        $moduleContext->writeTestFile('Model/FooTest.php', '<?php // test');

        $this->assertSame($this->fixtureModulePath.'/Test/Unit/', $moduleContext->getTestPath());
        $this->assertStringEqualsFile($this->fixtureModulePath.'/Test/Unit/Model/FooTest.php', '<?php // test');
    }

    public function testRefusesPathTraversal(): void
    {
        $moduleContext = $this->getFactory()->create($this->fixtureModuleName, 'unit');

        try {
            $moduleContext->writeTestFile('../../registration.php', '<?php // evil');
            $this->fail('Expected an InvalidArgumentException');
        } catch (InvalidArgumentException) {
            $this->assertFileDoesNotExist($this->fixtureModulePath.'/registration.php');
        }
    }

    private function getFactory(): ModuleContextFactory
    {
        return Bootstrap::getObjectManager()->get(ModuleContextFactory::class);
    }
}
