<?php declare(strict_types=1);

namespace Yireo\CodeGenerator\Test\Integration\Generator;

use FilesystemIterator;
use Magento\Framework\Component\ComponentRegistrar;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

trait FixtureModuleTrait
{
    private string $fixtureModuleName = '';
    private string $fixtureModulePath = '';

    private function registerFixtureModule(): void
    {
        $this->fixtureModuleName = 'Yireo_CodeGeneratorFixture'.uniqid();
        $this->fixtureModulePath = sys_get_temp_dir().'/'.$this->fixtureModuleName;
        mkdir($this->fixtureModulePath, 0777, true);
        ComponentRegistrar::register(ComponentRegistrar::MODULE, $this->fixtureModuleName, $this->fixtureModulePath);
    }

    private function removeFixtureModule(): void
    {
        if ($this->fixtureModulePath === '' || false === is_dir($this->fixtureModulePath)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->fixtureModulePath, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($this->fixtureModulePath);
    }
}
