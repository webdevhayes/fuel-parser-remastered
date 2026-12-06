<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class LexAdapterMatrixTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['.','/',':'] as $glue)foreach([true,false] as $php)foreach(['Alice','0','é',''] as $value)$r[]=[$glue,$php,$value];return $r;}
 #[DataProvider('cases')]
 public function testAdapter(string $glue,bool $php,string $value): void {$file=tempnam(sys_get_temp_dir(),'fuel-lex-');$p=new ReflectionProperty(\Parser\View_Lex::class,'_parser');$old=$p->getValue();$config=\Config::get('parser.View_Lex');$engine=new class {public $glue;public array $args=[];public function scopeGlue($glue){$this->glue=$glue;}public function parse(...$args){$this->args=$args;return 'rendered';}};$callback=static fn()=>null;try{file_put_contents($file,'{{ name }}');\Config::set('parser.View_Lex.scope_glue',$glue);\Config::set('parser.View_Lex.allow_php',$php);$p->setValue(null,$engine);$v=new \Parser\View_Lex(null,['name'=>$value],false);self::assertSame($v,$v->setCallback($callback));self::assertSame('rendered',(new ReflectionMethod($v,'process_file'))->invoke($v,$file));self::assertSame($glue,$engine->glue);self::assertSame('{{ name }}',$engine->args[0]);self::assertSame($value,$engine->args[1]['name']);self::assertSame($callback,$engine->args[2]);self::assertSame($php,$engine->args[3]);}finally{$p->setValue(null,$old);\Config::set('parser.View_Lex',$config);unlink($file);}}
 public function testDefaultCallback(): void {$v=new \Parser\View_Lex(null,[],false);self::assertSame($v,$v->setCallback());self::assertFalse((new ReflectionProperty($v,'callback'))->getValue($v));}
}
