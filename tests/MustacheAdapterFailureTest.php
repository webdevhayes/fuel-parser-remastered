<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MustacheAdapterFailureTest extends TestCase {
 public static function messages(): array {return [['invalid template'],['missing partial'],['render failed']];}
 #[DataProvider('messages')]
 public function testExceptionPropagation(string $message): void {$file=tempnam(sys_get_temp_dir(),'fuel-mustache-');$p=new ReflectionProperty(\Parser\View_Mustache::class,'_parser');$old=$p->getValue();$level=ob_get_level();$engine=new class($message){public function __construct(private string $message){}public function render($template,$data){throw new RuntimeException($this->message);}};try{$p->setValue(null,$engine);$view=new \Parser\View_Mustache(null,[],false);ob_start();try{(new ReflectionMethod($view,'process_file'))->invoke($view,$file);self::fail('Expected exception');}catch(RuntimeException $e){self::assertSame($message,$e->getMessage());self::assertSame($level,ob_get_level());}}finally{while(ob_get_level()>$level)ob_end_clean();$p->setValue(null,$old);unlink($file);}}
}
