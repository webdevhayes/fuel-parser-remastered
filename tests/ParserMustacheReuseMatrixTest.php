<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class ParserMustacheReuseMatrixTest extends TestCase {
 public static function cases(): array {return [['one','two'],['','zero'],['é','猫']];}
 #[DataProvider('cases')]
 public function testIndependentViews(string $first,string $second): void {$file=tempnam(sys_get_temp_dir(),'fuel-mustache-');$p=new ReflectionProperty(\Parser\View_Mustache::class,'_parser');$old=$p->getValue();$engine=new class {public function render($template,$data){return $data['value'];}};try{$p->setValue(null,$engine);$m=new ReflectionMethod(\Parser\View_Mustache::class,'process_file');$a=new \Parser\View_Mustache(null,['value'=>$first],false);$b=new \Parser\View_Mustache(null,['value'=>$second],false);self::assertSame($first,$m->invoke($a,$file));self::assertSame($second,$m->invoke($b,$file));self::assertSame($first,$m->invoke($a,$file));}finally{$p->setValue(null,$old);unlink($file);}}
}
