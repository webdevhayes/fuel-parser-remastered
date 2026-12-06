<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MarkdownPhpVariableMatrixTest extends TestCase {
 public static function cases(): array {return [['Alice'],['Bob'],['0'],['café']];}
 #[DataProvider('cases')]
 public function testVariable(string $value): void {$file=tempnam(sys_get_temp_dir(),'fuel-md-');$old=\Config::get('parser.View_Markdown.allow_php',false);try{\Config::set('parser.View_Markdown.allow_php',true);file_put_contents($file,'**<?php echo $value; ?>**');$view=new \Parser\View_Markdown(null,['value'=>$value],false);self::assertStringContainsString('<strong>'.$value.'</strong>',(new ReflectionMethod($view,'process_file'))->invoke($view,$file));}finally{\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}}
}
