<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MarkdownDocumentMatrixTest extends TestCase
{
    public static function documents(): array
    {
        return [
            'plain' => ['Hello', '<p>Hello</p>'],
            'h1' => ['# Heading', '<h1>Heading</h1>'],
            'h2' => ['## Heading', '<h2>Heading</h2>'],
            'h3' => ['### Heading', '<h3>Heading</h3>'],
            'h4' => ['#### Heading', '<h4>Heading</h4>'],
            'h5' => ['##### Heading', '<h5>Heading</h5>'],
            'h6' => ['###### Heading', '<h6>Heading</h6>'],
            'strong' => ['**bold**', '<strong>bold</strong>'],
            'emphasis' => ['*italic*', '<em>italic</em>'],
            'code' => ['`a < b`', '<code>a &lt; b</code>'],
            'link' => ['[Read](https://example.com)', '<a href="https://example.com">Read</a>'],
            'list' => ['- one
- two', '<li>two</li>'],
            'ordered' => ['1. one
2. two', '<ol>'],
            'quote' => ['> quote', '<blockquote>'],
            'paragraphs' => ['one

two', '<p>two</p>'],
            'ampersand' => ['A & B', 'A &amp; B'],
            'unicode' => ['Café', '<p>Café</p>'],
            'escaped' => ['\\*literal\\*', '<p>&#42;literal&#42;</p>'],
            'indented' => ['    code', '<pre><code>code'],
            'rule' => ['---', '<hr'],
            'reference' => ['[Read][id]

[id]: https://example.com', 'href="https://example.com"'],
            'image' => ['![Alt](image.png)', 'alt="Alt"'],
            'setext' => ['Title
=====', '<h1>Title</h1>'],
            'setext2' => ['Title
-----', '<h2>Title</h2>'],
            'table' => ['A | B
--- | ---
x | y', '<td>y</td>'],
        ];
    }

    #[DataProvider('documents')]
    public function testLiteralFileRendering(string $source, string $expected): void
    {
        $this->assertRendered($source, $expected, false);
    }

    #[DataProvider('documents')]
    public function testPhpPreprocessingRendering(string $source, string $expected): void
    {
        $this->assertRendered('<?php echo '.var_export($source, true).';', $expected, true);
    }

    private function assertRendered(string $source, string $expected, bool $allowPhp): void
    {
        $previous = \Config::get('parser.View_Markdown.allow_php', false);
        $file = tempnam(FUEL_TEST_TMP, 'markdown-');
        self::assertNotFalse($file);
        try {
            \Config::set('parser.View_Markdown.allow_php', $allowPhp);
            file_put_contents($file, $source);
            $view = new \Parser\View_Markdown(null, [], false);
            $method = new ReflectionMethod($view, 'process_file');
            self::assertStringContainsString($expected, $method->invoke($view, $file));
        } finally {
            \Config::set('parser.View_Markdown.allow_php', $previous);
            unlink($file);
        }
    }
}
