<?php
/**
 * Compatibility layer for legacy mysql_* calls on PHP 7.0+ installations.
 * New code should use mysqli_* directly.
 */

if (!defined('MYSQL_BOTH')) {
    define('MYSQL_BOTH', MYSQLI_BOTH);
}
if (!defined('MYSQL_NUM')) {
    define('MYSQL_NUM', MYSQLI_NUM);
}
if (!defined('MYSQL_ASSOC')) {
    define('MYSQL_ASSOC', MYSQLI_ASSOC);
}

function mysql_compat_default_link($link = null) {
    if ($link instanceof mysqli) {
        return $link;
    }
    if (isset($GLOBALS['id_link']) && $GLOBALS['id_link'] instanceof mysqli) {
        return $GLOBALS['id_link'];
    }
    if (isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli) {
        return $GLOBALS['conn'];
    }
    return null;
}

if (!function_exists('mysql_connect')) {
    function mysql_connect($host = null, $user = null, $password = null, $database = null, $port = null) {
        $host_arg = $host ?: 'localhost';
        $socket = null;
        $mysqli = @mysqli_connect($host_arg, $user, $password, $database, $port ?: ini_get('mysqli.default_port') ?: 3306, $socket);
        if ($mysqli) {
            $GLOBALS['id_link'] = $mysqli;
        }
        return $mysqli;
    }
}

if (!function_exists('mysql_pconnect')) {
    function mysql_pconnect($host = null, $user = null, $password = null) {
        return mysql_connect($host, $user, $password);
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($database, $link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_select_db($link, $database) : false;
    }
}

if (!function_exists('mysql_db_query')) {
    function mysql_db_query($database, $query, $link = null) {
        $link = mysql_compat_default_link($link);
        if (!$link) {
            return false;
        }
        if (!mysqli_select_db($link, $database)) {
            return false;
        }
        return mysqli_query($link, $query);
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_query($link, $query) : false;
    }
}

if (!function_exists('mysql_unbuffered_query')) {
    function mysql_unbuffered_query($query, $link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_query($link, $query, MYSQLI_USE_RESULT) : false;
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        return $result ? mysqli_fetch_array($result, $result_type) : false;
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result) {
        return $result ? mysqli_fetch_assoc($result) : false;
    }
}

if (!function_exists('mysql_fetch_row')) {
    function mysql_fetch_row($result) {
        return $result ? mysqli_fetch_row($result) : false;
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return $result ? mysqli_num_rows($result) : false;
    }
}

if (!function_exists('mysql_numrows')) {
    function mysql_numrows($result) {
        return mysql_num_rows($result);
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result) {
        return $result ? mysqli_free_result($result) : false;
    }
}

if (!function_exists('mysql_data_seek')) {
    function mysql_data_seek($result, $offset) {
        return $result ? mysqli_data_seek($result, $offset) : false;
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($value, $link = null) {
        $link = mysql_compat_default_link($link);
        if (!$link) {
            return addslashes($value);
        }
        return mysqli_real_escape_string($link, $value);
    }
}

if (!function_exists('mysql_escape_string')) {
    function mysql_escape_string($value) {
        return mysql_real_escape_string($value);
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id($link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_insert_id($link) : false;
    }
}

if (!function_exists('mysql_affected_rows')) {
    function mysql_affected_rows($link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_affected_rows($link) : false;
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_error($link) : mysqli_connect_error();
    }
}

if (!function_exists('mysql_errno')) {
    function mysql_errno($link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_errno($link) : mysqli_connect_errno();
    }
}

if (!function_exists('mysql_close')) {
    function mysql_close($link = null) {
        $link = mysql_compat_default_link($link);
        return $link ? mysqli_close($link) : false;
    }
}

if (!function_exists('mysql_num_fields')) {
    function mysql_num_fields($result) {
        return $result ? mysqli_num_fields($result) : false;
    }
}

if (!function_exists('mysql_field_name')) {
    function mysql_field_name($result, $field_offset) {
        $field = $result ? mysqli_fetch_field_direct($result, $field_offset) : false;
        return $field ? $field->name : false;
    }
}

if (!function_exists('mysql_field_table')) {
    function mysql_field_table($result, $field_offset) {
        $field = $result ? mysqli_fetch_field_direct($result, $field_offset) : false;
        return $field ? $field->table : false;
    }
}

if (!function_exists('mysql_field_len')) {
    function mysql_field_len($result, $field_offset) {
        $field = $result ? mysqli_fetch_field_direct($result, $field_offset) : false;
        return $field ? $field->length : false;
    }
}

if (!function_exists('mysql_field_type')) {
    function mysql_field_type($result, $field_offset) {
        $field = $result ? mysqli_fetch_field_direct($result, $field_offset) : false;
        if (!$field) {
            return false;
        }
        $types = array(
            MYSQLI_TYPE_DECIMAL => 'real', MYSQLI_TYPE_TINY => 'int', MYSQLI_TYPE_SHORT => 'int',
            MYSQLI_TYPE_LONG => 'int', MYSQLI_TYPE_FLOAT => 'real', MYSQLI_TYPE_DOUBLE => 'real',
            MYSQLI_TYPE_NULL => 'null', MYSQLI_TYPE_TIMESTAMP => 'timestamp', MYSQLI_TYPE_LONGLONG => 'int',
            MYSQLI_TYPE_INT24 => 'int', MYSQLI_TYPE_DATE => 'date', MYSQLI_TYPE_TIME => 'time',
            MYSQLI_TYPE_DATETIME => 'datetime', MYSQLI_TYPE_YEAR => 'year', MYSQLI_TYPE_NEWDATE => 'date',
            MYSQLI_TYPE_VAR_STRING => 'var string', MYSQLI_TYPE_STRING => 'string',
            MYSQLI_TYPE_BLOB => 'blob'
        );
        return isset($types[$field->type]) ? $types[$field->type] : 'unknown';
    }
}

if (!function_exists('mysql_field_flags')) {
    function mysql_field_flags($result, $field_offset) {
        $field = $result ? mysqli_fetch_field_direct($result, $field_offset) : false;
        if (!$field) {
            return false;
        }
        $flags = array();
        if ($field->flags & MYSQLI_NOT_NULL_FLAG) $flags[] = 'not_null';
        if ($field->flags & MYSQLI_PRI_KEY_FLAG) $flags[] = 'primary_key';
        if ($field->flags & MYSQLI_UNIQUE_KEY_FLAG) $flags[] = 'unique_key';
        if ($field->flags & MYSQLI_MULTIPLE_KEY_FLAG) $flags[] = 'multiple_key';
        if ($field->flags & MYSQLI_BLOB_FLAG) $flags[] = 'blob';
        if ($field->flags & MYSQLI_UNSIGNED_FLAG) $flags[] = 'unsigned';
        if ($field->flags & MYSQLI_ZEROFILL_FLAG) $flags[] = 'zerofill';
        if ($field->flags & MYSQLI_AUTO_INCREMENT_FLAG) $flags[] = 'auto_increment';
        if ($field->flags & MYSQLI_TIMESTAMP_FLAG) $flags[] = 'timestamp';
        if ($field->flags & MYSQLI_SET_FLAG) $flags[] = 'set';
        if ($field->flags & MYSQLI_NUM_FLAG) $flags[] = 'numeric';
        if ($field->flags & MYSQLI_NO_DEFAULT_VALUE_FLAG) $flags[] = 'no_default_value';
        return implode(' ', $flags);
    }
}

if (!function_exists('mysql_list_fields')) {
    function mysql_list_fields($database, $table, $link = null) {
        $link = mysql_compat_default_link($link);
        if (!$link) {
            return false;
        }
        return mysqli_query($link, 'SHOW COLUMNS FROM `' . str_replace('`', '``', $table) . '` FROM `' . str_replace('`', '``', $database) . '`');
    }
}
