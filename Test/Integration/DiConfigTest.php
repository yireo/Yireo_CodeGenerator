<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration;

use Magento\Framework\Console\CommandListInterface;
use Magento\Framework\ObjectManager\ConfigInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Console\Command\GenerateCommand;
use Yireo\CodeGenerator\Generator\PhpGenerator;
use Yireo\CodeGenerator\Generator\PhpGeneratorInterface;

final class DiConfigTest extends TestCase
{
    public function testPhpGeneratorPreference(): void
    {
        $diConfig = Bootstrap::getObjectManager()->get(ConfigInterface::class);

        $this->assertSame(PhpGenerator::class, $diConfig->getPreference(PhpGeneratorInterface::class));
    }

    public function testCommandIsAddedToCommandList(): void
    {
        $commands = Bootstrap::getObjectManager()->get(CommandListInterface::class)->getCommands();

        $this->assertArrayHasKey('Yireo_CodeGenerator::generate', $commands);
        $this->assertInstanceOf(GenerateCommand::class, $commands['Yireo_CodeGenerator::generate']);
        $this->assertSame('yireo:code:generate', $commands['Yireo_CodeGenerator::generate']->getName());
    }
}
