<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SmartyFormDelegationMatrixTest extends TestCase
{
    public static function fields(): array
    {
        $cases = [];
        foreach (['input','password','hidden','button','submit','reset','textarea','checkbox','radio','file'] as $method) {
            foreach ([
                ['field'=>'candidate'],
                ['field'=>'candidate','value'=>'0'],
                ['field'=>'candidate','value'=>'Café','attrs'=>['id'=>'candidate-id']],
                ['field'=>'candidate','value'=>'<tag>','checked'=>true],
                ['field'=>'candidate','value'=>'no','checked'=>false,'attrs'=>['class'=>'choice']],
            ] as $params) {
                $cases[] = [$method,$params];
            }
        }
        return $cases;
    }

    #[DataProvider('fields')]
    public function testDelegatesToCoreForm(string $method, array $params): void
    {
        $adapter = (new ReflectionClass(\Parser\Smarty_Fuel_Extension::class))->newInstanceWithoutConstructor();
        $args = [$params['field']];
        if ($method !== 'file') {
            $args[] = $params['value'] ?? null;
        }
        if (in_array($method, ['checkbox','radio'], true)) {
            $args[] = $params['checked'] ?? null;
        }
        $args[] = $params['attrs'] ?? [];
        $expected = \Form::$method(...$args);
        self::assertSame($expected, $adapter->{'form_'.$method}($params));
    }
}
