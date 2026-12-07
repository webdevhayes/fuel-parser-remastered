<?php
namespace Twig {
    class Environment extends \ParserLifecycleTwigEngine { public const VERSION='3.20.0'; }
    class Lexer { public function __construct(public $engine,public $options) {} }
    class TwigFunction { public function __construct(public string $name,public $callback) {} }
}
namespace Twig\Loader { class FilesystemLoader { public function __construct(public array $paths) {} } }
namespace Twig\Extension { abstract class AbstractExtension {} }
