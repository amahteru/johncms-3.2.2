<?php

/*
////////////////////////////////////////////////////////////////////////////////
// JohnCMS                             Content Management System              //
// Официальный сайт сайт проекта:      http://johncms.com                     //
// Дополнительный сайт поддержки:      http://gazenwagen.com                  //
////////////////////////////////////////////////////////////////////////////////
// JohnCMS core team:                                                         //
// Евгений Рябинин aka john77          john77@gazenwagen.com                  //
// Олег Касьянов aka AlkatraZ          alkatraz@gazenwagen.com                //
//                                                                            //
// Информацию о версиях смотрите в прилагаемом файле version.txt              //
////////////////////////////////////////////////////////////////////////////////
*/

defined('_IN_JOHNCMS') or die('禁止直接访问');

class ipinit {
    public $ip;
    public $flood_chk = 1;
    public $flood_interval = '120';
    public $flood_limit = '50';
    public $flood_file = 'http_antiflood.dat';
    private $requests;
    private $key;

    function __construct() {
        $this->ip = $this->getip();
        $bin = @inet_pton($this->ip);
        if ($bin !== false && strlen($bin) == 16 && substr($bin, 0, 12) !== str_repeat("\0", 10) . "\xff\xff")
            $bin = substr($bin, 0, 8);
        $this->key = crc32($bin === false ? $this->ip : $bin);
        if ($this->flood_chk) {
            $this->requests = $this->reqcount();
            if ($this->requests > $this->flood_limit) {
                http_response_code(429);
                die('访问过于频繁，请稍后再试');
            }
        }
    }

    private function getip() {
        if (!empty ($_SERVER['REMOTE_ADDR'])) {
            return $_SERVER['REMOTE_ADDR'];
        }
        else {
            die('无法识别您的 IP 地址');
        }
    }

    private function reqcount() {
        global $rootpath;
        $tmp = array();
        $requests = 1;
        if (!file_exists($rootpath . 'cache/' . $this->flood_file))
            $in = fopen($rootpath . 'cache/' . $this->flood_file, "w+");
        else
            $in = fopen($rootpath . 'cache/' . $this->flood_file, "r+");
        flock($in, LOCK_EX) or die('防刷记录文件加锁失败');
        $now = time();
        while ($block = fread($in, 8)) {
            $arr = unpack("Lip/Ltime", $block);
            if (($now - $arr['time']) > $this->flood_interval) {
                continue;
            }
            if ($arr['ip'] == $this->key) {
                $requests++;
            }
            $tmp[] = $arr;
        }
        fseek($in, 0);
        ftruncate($in, 0);
        for ($i = 0; $i < count($tmp); $i++) {
            fwrite($in, pack('LL', $tmp[$i]['ip'], $tmp[$i]['time']));
        }
        fwrite($in, pack('LL', $this->key, $now));
        fclose($in);
        return $requests;
    }
}

?>