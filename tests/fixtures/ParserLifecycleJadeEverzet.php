<?php
namespace Everzet\Jade {
    class Parser { public function __construct(public $lexer) {} }
    class Jade {
        public static string $compiled;
        public static array $builds=[];
        public function __construct($parser,$dumper,$cache) { self::$builds[]=[$parser,$dumper,$cache]; }
        public function cache($file) { return self::$compiled; }
    }
}
namespace Everzet\Jade\Lexer { class Lexer {} }
namespace Everzet\Jade\Visitor { class AutotagsVisitor {} }
namespace Everzet\Jade\Filter { class JavaScriptFilter {} class CDATAFilter {} class PHPFilter {} class CSSFilter {} }
namespace Everzet\Jade\Dumper {
    class PHPDumper {
        public array $visitors=[];
        public array $filters=[];
        public function registerVisitor($name,$object) { $this->visitors[$name]=$object; }
        public function registerFilter($name,$object) { $this->filters[$name]=$object; }
    }
}
