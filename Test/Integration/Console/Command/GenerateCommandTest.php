<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration\Console\Command;

use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Yireo\CodeGenerator\Console\Command\GenerateCommand;
use Yireo\CodeGenerator\Scenario\ScenarioInterface;
use Yireo\CodeGenerator\Scenario\ScenarioProvider;

final class GenerateCommandTest extends TestCase
{
    public function testInvalidModuleName(): void
    {
        $commandTester = $this->createCommandTester();

        $this->assertSame(Command::INVALID, $commandTester->execute(['moduleName' => '../../etc', 'scenario' => 'example']));
        $this->assertStringContainsString('Invalid module name', $commandTester->getDisplay());
    }

    public function testUnregisteredModule(): void
    {
        $commandTester = $this->createCommandTester();

        $this->assertSame(Command::INVALID, $commandTester->execute(['moduleName' => 'Yireo_DoesNotExist', 'scenario' => 'example']));
        $this->assertStringContainsString('not registered', $commandTester->getDisplay());
    }

    public function testNoScenariosAreRegisteredByDefault(): void
    {
        $commandTester = new CommandTester(Bootstrap::getObjectManager()->create(GenerateCommand::class));

        $this->assertSame(Command::INVALID, $commandTester->execute(['moduleName' => 'Yireo_CodeGenerator', 'scenario' => 'example']));
        $this->assertStringContainsString('Unknown scenario', $commandTester->getDisplay());
    }

    public function testSuccessWithRegisteredModuleAndScenario(): void
    {
        $commandTester = $this->createCommandTester();

        $this->assertSame(Command::SUCCESS, $commandTester->execute([
            'moduleName' => 'Yireo_CodeGenerator',
            'scenario' => 'example',
            '--type' => 'unit',
        ]));
    }

    private function createCommandTester(): CommandTester
    {
        $scenarioProvider = new ScenarioProvider(['example' => $this->createMock(ScenarioInterface::class)]);
        $command = Bootstrap::getObjectManager()->create(GenerateCommand::class, ['scenarioProvider' => $scenarioProvider]);

        return new CommandTester($command);
    }
}
