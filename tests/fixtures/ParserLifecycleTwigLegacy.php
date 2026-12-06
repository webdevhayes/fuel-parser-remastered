<?php
class Twig_Autoloader { public static int $registrations=0; public static function register() { ++self::$registrations; } }
class Twig_Environment extends ParserLifecycleTwigEngine { public const VERSION='2.15.0'; }
class Twig_Loader_Filesystem { public function __construct(public array $paths) {} }
class Twig_Lexer { public function __construct(public $engine,public $options) {} }
abstract class Twig_Extension {}
class Twig_Function_Function { public function __construct(public $callback) {} }
class Twig_Function_Method { public function __construct(public $owner,public string $method) {} }
