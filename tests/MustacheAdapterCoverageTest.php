<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MustacheAdapterCoverageTest extends TestCase {
 public static function values(): array {return [['Alice'],['Bob'],['é'],['0'],['']];}
 #[DataProvider('values')]
 public function testAdapterPassesTemplateAndData(string $value): void {
 $file=tempnam(sys_get_temp_dir(),'fuel-mustache-');$p=new ReflectionProperty(\Parser\View_Mustache::class,'_parser');$old=$p->getValue();
 $engine=new class {public array $calls=[];public function render($template,$data){$this->calls[]=[$template,$data];return 'rendered';}};
 try {file_put_contents($file,'Hello {{name}}');$p->setValue(null,$engine);$view=new \Parser\View_Mustache(null,['name'=>$value],false);self::assertSame('rendered',(new ReflectionMethod($view,'process_file'))->invoke($view,$file));self::assertSame('Hello {{name}}',$engine->calls[0][0]);self::assertSame($value,$engine->calls[0][1]['name']);}
 finally {$p->setValue(null,$old);unlink($file);}
 }
}
