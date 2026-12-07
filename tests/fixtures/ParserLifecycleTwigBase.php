<?php
class ParserLifecycleTwigEngine
{
    public static bool $fail=false;
    public array $globals=[];
    public array $extensions=[];
    public array $loads=[];
    public $lexer;
    public function __construct(public $loader,public array $options) {}
    public function setLoader($loader) { $this->loader=$loader; }
    public function addGlobal($key,$value) { $this->globals[$key]=$value; }
    public function addExtension($extension) { $this->extensions[]=$extension; }
    public function setLexer($lexer) { $this->lexer=$lexer; }
    public function getTemplateClass($name) { return 'compiled-'.$name; }
    public function loadTemplate(...$args) { $this->loads[]=$args; if(self::$fail) { throw new RuntimeException('Twig boundary failure'); } return new ParserLifecycleTwigTemplate($this); }
    public function render($name,$data) { $this->loads[]=[$name]; if(self::$fail) { throw new RuntimeException('Twig boundary failure'); } return 'hamltwig:'.$data['name']; }
}
class ParserLifecycleTwigTemplate
{
    public function __construct(public $engine) {}
    public function render($data) { return 'twig:'.$data['name'].':'.($this->engine->globals['site'] ?? 'none'); }
}
class ParserLifecycleTwigExtension {}
