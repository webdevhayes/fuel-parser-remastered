<?php
namespace MtHaml {
    class Autoloader { public static int $registrations=0; public static function register() { ++self::$registrations; } }
    class Environment { public function __construct(public $target,public $options) {} }
}
namespace MtHaml\Support\Twig {
    class Loader { public function __construct(public $environment,public $filesystem) {} }
    class Extension {}
}
