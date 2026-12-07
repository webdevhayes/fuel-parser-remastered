<?php
class Auth
{
    public static array $calls=[];
    public static function has_access($condition)
    {
        self::$calls[]=['has_access',$condition];
        if($condition==='explode') { throw new RuntimeException('Auth boundary failure'); }
        return $condition==='articles.read';
    }
    public static function check() { self::$calls[]=['check']; return true; }
}
