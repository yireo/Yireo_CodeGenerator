<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration\Model;

use InvalidArgumentException;
use Magento\Framework\Component\ComponentRegistrar;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Model\ClassStub;
use Yireo\CodeGenerator\Model\ClassStubFactory;

final class ClassStubFactoryTest extends TestCase
{
    public function testCreateResolvesRealModuleFile(): void
    {
        $classStub = $this->getFactory()->create('Yireo_CodeGenerator', ClassStub::class);
        $modulePath = Bootstrap::getObjectManager()->get(ComponentRegistrar::class)
            ->getPath(ComponentRegistrar::MODULE, 'Yireo_CodeGenerator');

        $this->assertSame($modulePath.'/Model/ClassStub.php', $classStub->getAbsolutePath());
        $this->assertStringEqualsFile($modulePath.'/Model/ClassStub.php', $classStub->getContents());
        $this->assertSame(ClassStub::class, $classStub->getReflection()->getName());
    }

    public function testCreateTest(): void
    {
        $factory = $this->getFactory();
        $testStub = $factory->createTest($factory->create('Yireo_CodeGenerator', ClassStub::class));

        $this->assertSame('Yireo\\CodeGenerator\\Test\\Integration\\Model\\ClassStubTest', $testStub->getFullQualifiedClassName());
        $this->assertSame('Test/Integration/Model/ClassStubTest.php', $testStub->getRelativePath());
    }

    public function testCreateRejectsClassOfOtherModule(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->getFactory()->create('Yireo_CodeGenerator', 'Magento\\Framework\\App\\ObjectManager');
    }

    private function getFactory(): ClassStubFactory
    {
        return Bootstrap::getObjectManager()->get(ClassStubFactory::class);
    }
}
