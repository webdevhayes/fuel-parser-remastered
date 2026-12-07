<?php
class Mustache_Engine
{
    public bool $fail=false;
    public function __construct(public array $options) {}
    public function render($text,$data) { if($this->fail) { throw new RuntimeException('Mustache boundary failure'); } return 'mustache:'.$data['name']; }
}
class Mustache_Loader_FilesystemLoader { public function __construct(public $paths) {} }
