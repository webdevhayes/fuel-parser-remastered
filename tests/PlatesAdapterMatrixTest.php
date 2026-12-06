<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class PlatesAdapterMatrixTest extends TestCase {
 public static function cases(): array {$r=[];foreach(['tpl','php','html','txt',''] as $ext)foreach(['index','profile','nested.name','0','café'] as $name)foreach(['Alice',''] as $value)$r[]=[$ext,$name,$value];return $r;}
 #[DataProvider('cases')]
 public function testAdapter(string $ext,string $name,string $value): void {$p=new ReflectionProperty(\Parser\View_Plates::class,'_parser');$old=$p->getValue();$engine=new class {public $dir;public $ext;public $args;public function setDirectory($v){$this->dir=$v;}public function setFileExtension($v){$this->ext=$v;}public function render($name,$data){$this->args=[$name,$data];return 'rendered';}};$file='/tmp/fuel-plates/'.$name.($ext===''?'':'.'.$ext);try{$p->setValue(null,$engine);$v=new \Parser\View_Plates(null,['name'=>$value],false);self::assertSame('rendered',(new ReflectionMethod($v,'process_file'))->invoke($v,$file));$info=pathinfo($file);self::assertSame($info['dirname'],$engine->dir);self::assertSame(empty($info['extension'])?null:$info['extension'],$engine->ext);self::assertSame($info['filename'],$engine->args[0]);self::assertSame($value,$engine->args[1]['name']);}finally{$p->setValue(null,$old);}}
}
