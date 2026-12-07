<?php

mysqli_report(MYSQLI_REPORT_OFF);
$GLOBALS['__mysql_link'] = null;

function __mysql_result_ok($result, $fn)
{
    if ($result instanceof mysqli_result)
        return true;
    trigger_error($fn . '() expects parameter 1 to be resource, ' . gettype($result) . ' given', E_USER_WARNING);
    return false;
}

function mysql_connect($host, $user, $pass)
{
    $link = mysqli_connect($host, $user, $pass);
    if (!$link)
        return false;
    mysqli_set_charset($link, 'utf8mb4');
    mysqli_query($link, "SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
    $GLOBALS['__mysql_link'] = $link;
    return $link;
}

function mysql_select_db($name, $link = null)
{
    return mysqli_select_db($GLOBALS['__mysql_link'], $name);
}

function mysql_query($sql, $link = null)
{
    $result = mysqli_query($GLOBALS['__mysql_link'], $sql);
    if ($result === false)
        error_log('mysql_query failed: ' . mysqli_error($GLOBALS['__mysql_link']) . ' | ' . substr($sql, 0, 300));
    return $result;
}

function mysql_fetch_array($result, $type = MYSQLI_BOTH)
{
    if (!__mysql_result_ok($result, __FUNCTION__))
        return false;
    return mysqli_fetch_array($result, $type) ?? false;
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
    if (!__mysql_result_ok($result, __FUNCTION__) || !mysqli_data_seek($result, $row))
        return false;
    $data = mysqli_fetch_array($result, MYSQLI_BOTH);
    return $data !== null && array_key_exists($field, $data) ? $data[$field] : false;
}

function mysql_real_escape_string($string, $link = null)
{
    return mysqli_real_escape_string($GLOBALS['__mysql_link'], (string) $string);
}

function mysql_insert_id($link = null)
{
    return mysqli_insert_id($GLOBALS['__mysql_link']);
}

function mysql_error($link = null)
{
    return mysqli_error($GLOBALS['__mysql_link']);
}

function mysql_free_result($result)
{
    if (__mysql_result_ok($result, __FUNCTION__))
        mysqli_free_result($result);
    return true;
}
