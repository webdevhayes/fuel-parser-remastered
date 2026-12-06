<?php
use PHPUnit\Framework\TestCase;
final class ParserPlainViewCoverageTest extends TestCase {
 public function testPlainPhpViewFallback(): void {$file=tempnam(sys_get_temp_dir(),'fuel-view-');$path=$file.'.php';rename($file,$path);try{file_put_contents($path,'<?php echo $value; ?>');$view=\Parser\View::forge($path,['value'=>'fixture'],false);self::assertInstanceOf(\Parser\View::class,$view);self::assertSame('fixture',$view->render());}finally{unlink($path);}}
}
