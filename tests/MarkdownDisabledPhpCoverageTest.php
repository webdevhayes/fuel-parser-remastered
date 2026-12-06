<?php
use PHPUnit\Framework\TestCase;
final class MarkdownDisabledPhpCoverageTest extends TestCase {
 public function testPhpIsNotExecutedByDefault(): void {
  $file=tempnam(sys_get_temp_dir(),'fuel-md-');
  $old=\Config::get('parser.View_Markdown.allow_php',false);
  try {
   \Config::set('parser.View_Markdown.allow_php',false);
   file_put_contents($file,'<?php throw new RuntimeException("must not execute"); ?>'."\n\n# Safe");
   $view=new \Parser\View_Markdown(null,[],false);
   $html=(new ReflectionMethod($view,'process_file'))->invoke($view,$file);
   self::assertStringContainsString('<h1>Safe</h1>',$html);
  } finally {\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}
 }
}
