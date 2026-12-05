<?php
use PHPUnit\Framework\TestCase;

final class MarkdownCoverageTest extends TestCase
{
    public function testParserIsReusedAndRendersMarkdown(): void
    {
        $parser = \Parser\View_Markdown::parser();
        self::assertSame($parser, \Parser\View_Markdown::parser());
        self::assertStringContainsString('<h1>Heading</h1>', $parser->transform("# Heading\n"));
        self::assertStringContainsString('<strong>bold</strong>', $parser->transform('**bold**'));
    }

    public function testPreprocessingCapturesOutputAndVariables(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'fuel-markdown-');
        try {
            file_put_contents($file, '<?php echo $message;');
            $method = new ReflectionMethod(\Parser\View_Markdown::class, 'pre_process');
            self::assertSame('hello', $method->invoke(null, $file, 'php', ['message'=>'hello']));
            self::assertNull($method->invoke(null, $file, 'unsupported'));
        } finally {
            unlink($file);
        }
    }

    public function testPreprocessingRestoresBufferOnException(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'fuel-markdown-');
        $level = ob_get_level();
        try {
            file_put_contents($file, '<?php throw new RuntimeException("fixture failure");');
            $method = new ReflectionMethod(\Parser\View_Markdown::class, 'pre_process');
            try {
                $method->invoke(null, $file);
                self::fail('Expected fixture exception');
            } catch (RuntimeException $e) {
                self::assertSame('fixture failure', $e->getMessage());
                self::assertSame($level, ob_get_level());
            }
        } finally {
            unlink($file);
        }
    }
}
