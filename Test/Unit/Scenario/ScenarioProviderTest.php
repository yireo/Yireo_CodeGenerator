<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Unit\Scenario;

use PHPUnit\Framework\TestCase;
use Yireo\CodeGenerator\Scenario\ScenarioInterface;
use Yireo\CodeGenerator\Scenario\ScenarioProvider;

final class ScenarioProviderTest extends TestCase
{
    public function testHasNoScenariosByDefault(): void
    {
        $this->assertSame([], (new ScenarioProvider())->getScenarios());
    }

    public function testReturnsInjectedScenarios(): void
    {
        $scenarios = ['example' => $this->createMock(ScenarioInterface::class)];

        $this->assertSame($scenarios, (new ScenarioProvider($scenarios))->getScenarios());
    }
}
