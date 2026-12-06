<?php
namespace League\Plates\Extension {if(!interface_exists(ExtensionInterface::class)){interface ExtensionInterface {}}}
namespace League\Plates {if(!class_exists(Engine::class)){class Engine {public array $extensions=[];public function __construct(public $directory,public $extension){}public function loadExtension($extension){$this->extensions[]=$extension;}}}}
namespace {
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class PlatesExtensionFixture implements \League\Plates\Extension\ExtensionInterface {}
final class PlatesExtensionRegistrationTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['tpl','php','html','txt','view'] as $ext)foreach(range(1,5) as $count)foreach([true,false] as $objects)$r[]=[$ext,$count,$objects];return $r;}
 #[DataProvider('cases')]
 public function testRegistration(string $ext,int $count,bool $objects): void {$p=new ReflectionProperty(\Parser\View_Plates::class,'_parser');$old=$p->getValue();$config=\Config::get('parser.View_Plates.extensions');try{$p->setValue(null,null);$items=[];for($i=0;$i<$count;$i++)$items[]=$objects?new PlatesExtensionFixture:PlatesExtensionFixture::class;\Config::set('parser.View_Plates.extensions',$items);$engine=\Parser\View_Plates::parser($ext);self::assertSame($ext,$engine->extension);self::assertCount($count,$engine->extensions);foreach($engine->extensions as $i=>$item){self::assertInstanceOf(PlatesExtensionFixture::class,$item);if($objects)self::assertSame($items[$i],$item);}self::assertSame($engine,\Parser\View_Plates::parser());}finally{$p->setValue(null,$old);\Config::set('parser.View_Plates.extensions',$config);}}
}
}
