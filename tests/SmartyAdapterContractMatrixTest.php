<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class SmartyAdapterContractMatrixTest extends TestCase
{
    private function adapter(): \Parser\Smarty_Fuel_Extension
    {
        return (new ReflectionClass(\Parser\Smarty_Fuel_Extension::class))->newInstanceWithoutConstructor();
    }

    public static function requiredFields(): array
    {
        $cases = [];
        foreach (['input','password','hidden','button','submit','reset','textarea','checkbox','radio','select','file'] as $method) {
            $cases[] = ['form_'.$method, [], 'field'];
            $cases[] = ['form_'.$method, ['field'=>null], 'field'];
        }
        return array_merge($cases, [
            ['form_label', [], 'text'],
            ['form_label', ['text'=>null], 'text'],
            ['asset_add_path', [], 'path'],
            ['asset_css', [], 'refs'],
            ['asset_js', [], 'refs'],
            ['asset_img', [], 'refs'],
            ['asset_find_file', [], 'file'],
            ['asset_find_file', ['file'=>'style.css'], 'type'],
            ['html_anchor', [], 'href'],
            ['html_anchor', ['href'=>'/'], 'text'],
            ['session_get_flash', [], 'var'],
            ['auth_has_access', [], 'cond'],
        ]);
    }

    #[DataProvider('requiredFields')]
    public function testMissingRequiredParameter(string $method, array $params, string $field): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessageMatches('/'.preg_quote($field, '/').'/i');
        $this->adapter()->$method($params);
    }

    public static function defaults(): array
    {
        return [[null],[false],[true],[0],[1],[''],['fallback'],[[]],[['a'=>1]],['0']];
    }

    #[DataProvider('defaults')]
    public function testMissingConfigUsesExplicitDefault(mixed $default): void
    {
        self::assertSame($default, $this->adapter()->config_get(['item'=>'smarty_coverage_missing_92f7', 'default'=>$default]));
    }

    public static function missingOptional(): array
    {
        return [
            ['config_get', [], ''],
            ['config_get', ['item'=>null], ''],
            ['lang_get', [], false],
            ['lang_get', ['line'=>null], false],
            ['uri_segment', [], false],
            ['uri_segment', ['segment'=>null], false],
        ];
    }

    #[DataProvider('missingOptional')]
    public function testMissingOptionalParameter(string $method, array $params, mixed $expected): void
    {
        self::assertSame($expected, $this->adapter()->$method($params));
    }
}
