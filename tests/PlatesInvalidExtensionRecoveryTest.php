<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class PlatesInvalidExtensionRecoveryTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['tpl','php','html','txt','view'] as $ext)foreach(['MissingFixtureExtension','stdClass',false,true,0,123,null,[],['bad'],new stdClass] as $invalid)$r[]=[$ext,$invalid];return $r;}
 #[DataProvider('cases')]
 public function testRecovery(string $ext,mixed $invalid): void {
 $p=new ReflectionProperty(\Parser\View_Plates::class,'_parser');$old=$p->getValue();$config=\Config::get('parser.View_Plates.extensions');
 try{$p->setValue(null,null);\Config::set('parser.View_Plates.extensions',[$invalid]);
 try{\Parser\View_Plates::parser($ext);self::fail('Invalid extension accepted');}catch(\FuelException $e){self::assertStringContainsString('not a valid extension',$e->getMessage());}
 self::assertNull($p->getValue());\Config::set('parser.View_Plates.extensions',[]);$engine=\Parser\View_Plates::parser($ext);self::assertSame($engine,\Parser\View_Plates::parser());}
 finally{$p->setValue(null,$old);\Config::set('parser.View_Plates.extensions',$config);}
 }
}
