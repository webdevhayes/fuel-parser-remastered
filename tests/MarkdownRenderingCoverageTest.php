<?php
use PHPUnit\Framework\TestCase;
final class MarkdownRenderingCoverageTest extends TestCase {
 public function testLiteralAndPhpRendering(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-md-');
  $old=\Config::get('parser.View_Markdown.allow_php',false);
  try {
   $view=new \Parser\View_Markdown(null,[],false);
   $method=new ReflectionMethod($view,'process_file');
   \Config::set('parser.View_Markdown.allow_php',false);
   file_put_contents($file,"# Heading\n\n**bold**");
   $html=$method->invoke($view,$file);
   self::assertStringContainsString('<h1>Heading</h1>',$html);
   self::assertStringContainsString('<strong>bold</strong>',$html);
   \Config::set('parser.View_Markdown.allow_php',true);
   file_put_contents($file,'<?php echo "# Generated"; ?>');
   self::assertStringContainsString('<h1>Generated</h1>',$method->invoke($view,$file));
  } finally {
   \Config::set('parser.View_Markdown.allow_php',$old);
   unlink($file);
  }
 }
}
