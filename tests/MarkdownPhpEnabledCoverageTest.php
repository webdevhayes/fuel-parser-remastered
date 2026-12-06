<?php
use PHPUnit\Framework\TestCase;
final class MarkdownPhpEnabledCoverageTest extends TestCase {
 public function testEnabledPhpTemplate(): void {
 $file=tempnam(sys_get_temp_dir(),'fuel-md-');$old=\Config::get('parser.View_Markdown.allow_php',false);
 try {\Config::set('parser.View_Markdown.allow_php',true);file_put_contents($file,'# <?php echo $name; ?>');$view=new \Parser\View_Markdown(null,['name'=>'Fixture'],false);$html=(new ReflectionMethod($view,'process_file'))->invoke($view,$file);self::assertStringContainsString('<h1>Fixture</h1>',$html);}
 finally {\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}
 }
}
