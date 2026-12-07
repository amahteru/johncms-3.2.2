<?php

if (!function_exists('mysql_connect')) {
    define('MYSQL_ASSOC', MYSQLI_ASSOC);
    define('MYSQL_NUM', MYSQLI_NUM);
    define('MYSQL_BOTH', MYSQLI_BOTH);

    mysqli_report(MYSQLI_REPORT_OFF);
    $GLOBALS['__mysql_link'] = null;

    function __mysql_link($link = null)
    {
        return $link instanceof mysqli ? $link : $GLOBALS['__mysql_link'];
    }

    function __mysql_result_ok($result, $fn)
    {
        if ($result instanceof mysqli_result)
            return true;
        trigger_error($fn . '() expects parameter 1 to be resource, ' . gettype($result) . ' given', E_USER_WARNING);
        return false;
    }

    function mysql_connect($host = null, $user = null, $pass = null)
    {
        $link = mysqli_connect($host, $user, $pass);
        if (!$link)
            return false;
        mysqli_query($link, "SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
        $GLOBALS['__mysql_link'] = $link;
        return $link;
    }

    function mysql_pconnect($host = null, $user = null, $pass = null)
    {
        return mysql_connect($host, $user, $pass);
    }

    function mysql_select_db($name, $link = null)
    {
        $link = __mysql_link($link);
        return $link ? mysqli_select_db($link, $name) : false;
    }

    function mysql_query($sql, $link = null)
    {
        $link = __mysql_link($link);
        if (!$link)
            return false;
        $result = mysqli_query($link, $sql);
        if ($result === false)
            error_log('mysql_query failed: ' . mysqli_error($link) . ' | ' . substr($sql, 0, 300));
        return $result;
    }

    function mysql_fetch_array($result, $type = MYSQLI_BOTH)
    {
        if (!__mysql_result_ok($result, __FUNCTION__))
            return false;
        $row = mysqli_fetch_array($result, $type);
        return $row === null ? false : $row;
    }

    function mysql_fetch_assoc($result)
    {
        return mysql_fetch_array($result, MYSQLI_ASSOC);
    }

    function mysql_fetch_row($result)
    {
        return mysql_fetch_array($result, MYSQLI_NUM);
    }

    function mysql_num_rows($result)
    {
        return __mysql_result_ok($result, __FUNCTION__) ? mysqli_num_rows($result) : false;
    }

    function mysql_result($result, $row = 0, $field = 0)
    {
        if (!__mysql_result_ok($result, __FUNCTION__))
            return false;
        if (!mysqli_data_seek($result, $row))
            return false;
        $data = mysqli_fetch_array($result, MYSQLI_BOTH);
        return $data !== null && array_key_exists($field, $data) ? $data[$field] : false;
    }

    function mysql_real_escape_string($string, $link = null)
    {
        $link = __mysql_link($link);
        return $link ? mysqli_real_escape_string($link, (string) $string) : addslashes((string) $string);
    }

    function mysql_insert_id($link = null)
    {
        $link = __mysql_link($link);
        return $link ? mysqli_insert_id($link) : false;
    }

    function mysql_error($link = null)
    {
        $link = __mysql_link($link);
        return $link ? mysqli_error($link) : mysqli_connect_error();
    }

    function mysql_free_result($result)
    {
        if ($result instanceof mysqli_result)
            mysqli_free_result($result);
        return true;
    }
}
