<?php

class mysql_compat_result
{
    public $rows;
    public $pos = 0;

    function __construct($rows)
    {
        $this->rows = $rows;
    }
}

function __mysql_result_ok($result, $fn)
{
    if ($result instanceof mysql_compat_result)
        return true;
    trigger_error($fn . '() expects parameter 1 to be resource, ' . gettype($result) . ' given', E_USER_WARNING);
    return false;
}

function mysql_query($sql, $link = null)
{
    $st = $GLOBALS['db']->query($sql);
    if ($st === false) {
        error_log('mysql_query failed: ' . substr($sql, 0, 300));
        return false;
    }
    return $st->columnCount() ? new mysql_compat_result($st->fetchAll(PDO::FETCH_BOTH)) : true;
}

function mysql_fetch_array($result, $type = PDO::FETCH_BOTH)
{
    if (!__mysql_result_ok($result, __FUNCTION__) || !isset($result->rows[$result->pos]))
        return false;
    $row = $result->rows[$result->pos++];
    if ($type == PDO::FETCH_BOTH)
        return $row;
    return array_filter($row, $type == PDO::FETCH_ASSOC ? 'is_string' : 'is_int', ARRAY_FILTER_USE_KEY);
}

function mysql_fetch_assoc($result)
{
    return mysql_fetch_array($result, PDO::FETCH_ASSOC);
}

function mysql_fetch_row($result)
{
    return mysql_fetch_array($result, PDO::FETCH_NUM);
}

function mysql_num_rows($result)
{
    return __mysql_result_ok($result, __FUNCTION__) ? count($result->rows) : false;
}

function mysql_result($result, $row = 0, $field = 0)
{
    if (!__mysql_result_ok($result, __FUNCTION__) || !isset($result->rows[$row]))
        return false;
    return array_key_exists($field, $result->rows[$row]) ? $result->rows[$row][$field] : false;
}

function mysql_real_escape_string($string, $link = null)
{
    return substr($GLOBALS['db']->quote((string) $string), 1, -1);
}

function mysql_insert_id($link = null)
{
    return (int) $GLOBALS['db']->lastInsertId();
}

function mysql_error($link = null)
{
    return (string) $GLOBALS['db']->errorInfo()[2];
}

function mysql_free_result($result)
{
    if (__mysql_result_ok($result, __FUNCTION__))
        $result->rows = array();
    return true;
}
