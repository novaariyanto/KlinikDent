<?php

namespace App\Support\Backup;

final class MysqlDumpPath
{
    public static function directory(): string
    {
        $configured = env('MYSQL_DUMP_BINARY_PATH');

        if (is_string($configured) && $configured !== '') {
            return rtrim(str_replace('\\', '/', $configured), '/');
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $matches = glob('C:/laragon/bin/mysql/*/bin/mysqldump.exe') ?: [];

            if ($matches !== []) {
                return rtrim(str_replace('\\', '/', dirname($matches[0])), '/');
            }
        }

        foreach (['/usr/bin/mysqldump', '/usr/local/bin/mysqldump', '/usr/local/mysql/bin/mysqldump'] as $path) {
            if (is_file($path)) {
                return dirname($path);
            }
        }

        return '';
    }
}
