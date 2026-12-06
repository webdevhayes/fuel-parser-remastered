<?php
use PHPUnit\Framework\TestCase;
final class MarkdownPreprocessingCoverageTest extends TestCase {
 public function testTemplateVariablesAndUnsupportedType(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-md-');
  try {
   file_put_contents($file,'<?php echo $name; ?>');
   $m=new ReflectionMethod(\Parser\View_Markdown::class,'pre_process');
   self::assertSame('Alice',$m->invoke(null,$file,'php',['name'=>'Alice']));
   self::assertNull($m->invoke(null,$file,'unsupported',[]));
  } finally {unlink($file);}
 }
 public function testExceptionRestoresOutputBuffer(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-md-');
  $level=ob_get_level();
  try {
   file_put_contents($file,'<?php echo "discard"; throw new RuntimeException("fixture"); ?>');
   $m=new ReflectionMethod(\Parser\View_Markdown::class,'pre_process');
   try {$m->invoke(null,$file,'php',[]); self::fail('Expected exception');}
   catch(RuntimeException $e){self::assertSame('fixture',$e->getMessage());}
   self::assertSame($level,ob_get_level());
  } finally {unlink($file);}
 }
}
