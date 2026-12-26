<?php declare(strict_types=1);

namespace inquid\tests;

use inquid\enhancedgii\model\Generator;

class ModelGeneratorTest extends TestCase
{
    public function testEmptyModuleNameKeepsConfiguredNamespaces(): void
    {
        $generator = new class extends Generator {
            protected function generateRelations(): array
            {
                return [];
            }

            public function getDbConnection()
            {
                return null;
            }

            protected function getTableNames(): array
            {
                return [];
            }
        };

        $generator->moduleName = '';
        $generator->nsModel = 'app\\models';
        $generator->nsSearchModel = 'app\\models\\search';
        $generator->queryNs = 'app\\models\\ActiveQuery';
        $generator->nsComponent = 'app\\components';

        $generator->generate();

        $this->assertSame('app\\models', $generator->nsModel);
        $this->assertSame('app\\models\\search', $generator->nsSearchModel);
        $this->assertSame('app\\models\\ActiveQuery', $generator->queryNs);
        $this->assertSame('app\\components', $generator->nsComponent);

    }
}
