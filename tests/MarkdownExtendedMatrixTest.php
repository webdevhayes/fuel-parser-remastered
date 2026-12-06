<?php
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
final class MarkdownExtendedMatrixTest extends TestCase {
 public static function cases(): array {return [['### Three','<h3>Three</h3>'],['#### Four','<h4>Four</h4>'],['##### Five','<h5>Five</h5>'],['###### Six','<h6>Six</h6>'],["Title\n=====",'<h1>Title</h1>'],["Title\n-----",'<h2>Title</h2>'],['__bold__','<strong>bold</strong>'],['_italic_','<em>italic</em>'],['***both***','both'],['![Alt](image.png)','alt="Alt"'],['[Link](https://example.org)','href="https://example.org"'],["* A\n* B",'<li>B</li>'],["+ A\n+ B",'<li>B</li>'],["1. A\n2. B",'<li>B</li>'],["    code",'<pre><code>code'],['---','<hr'],['***','<hr'],['___','<hr'],["A\n\nB",'<p>B</p>'],['café','café'],['猫','猫'],['0','<p>0</p>'],['A & B','A &amp; B'],['A &amp; B','A &amp; B'],['<span>text</span>','<span>text</span>']];}
 #[DataProvider('cases')]
 public function testMarkdown(string $source,string $expected): void {$file=tempnam(sys_get_temp_dir(),'fuel-md-');$old=\Config::get('parser.View_Markdown.allow_php',false);try{\Config::set('parser.View_Markdown.allow_php',false);file_put_contents($file,$source);$view=new \Parser\View_Markdown(null,[],false);self::assertStringContainsString($expected,(new ReflectionMethod($view,'process_file'))->invoke($view,$file));}finally{\Config::set('parser.View_Markdown.allow_php',$old);unlink($file);}}
}
