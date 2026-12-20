<?php

declare(strict_types=1);

namespace Jlms\Component\Jlms\Administrator\Infrastructure;

use Joomla\CMS\Application\CMSApplicationInterface;

final class MaterialDownload
{
    /** Authorisation and opening the immutable file must precede this method. */
    public static function send(CMSApplicationInterface $app, array $file): void
    {
        $handle = $file["handle"];
        try {
            $method = strtoupper($app->getInput()->getMethod());
            if (!in_array($method, ["GET", "HEAD"], true)) {
                throw new \RuntimeException("COM_JLMS_METHOD_NOT_ALLOWED", 405);
            }
            $size = $file["size"];
            $start = 0;
            $end = $size - 1;
            $status = 200;
            $range = $app->getInput()->server->getString("HTTP_RANGE", "");
            $ifRange = $app->getInput()->server->getString("HTTP_IF_RANGE", "");
            if ($method === "GET" && $range !== "" && ($ifRange === "" || $ifRange === $file["etag"])) {
                if (
                    !preg_match("/\Abytes=([0-9]{0,16})-([0-9]{0,16})\z/D", $range, $parts) ||
                    ($parts[1] === "" && $parts[2] === "")
                ) {
                    $app->setHeader("Content-Range", "bytes */" . $size, true);
                    throw new \RuntimeException("COM_JLMS_RANGE_INVALID", 416);
                }
                if ($parts[1] === "") {
                    $suffix = (int) $parts[2];
                    $start = max(0, $size - $suffix);
                    if ($suffix < 1) {
                        $start = $size;
                    }
                } else {
                    $start = (int) $parts[1];
                    $end = $parts[2] === "" ? $size - 1 : min($size - 1, (int) $parts[2]);
                }
                if ($start >= $size || $end < $start) {
                    $app->setHeader("Content-Range", "bytes */" . $size, true);
                    throw new \RuntimeException("COM_JLMS_RANGE_INVALID", 416);
                }
                $status = 206;
            }
            MaterialFilePolicy::name($file["name"]);
            // Fail before sending a success status if an open stream cannot supply the requested offset.
            if ($method === "GET" && !isset($file["read_at"]) && fseek($handle, $start) !== 0) {
                throw new \RuntimeException("COM_JLMS_STORAGE_UNAVAILABLE", 503);
            }
            $ascii =
                preg_replace(
                    "/[^A-Za-z0-9._-]/",
                    "_",
                    (string) iconv("UTF-8", "ASCII//TRANSLIT//IGNORE", $file["name"]),
                ) ?:
                "download";
            $app->setHeader("status", $status === 206 ? "206 Partial Content" : "200 OK", true);
            $app->setHeader("Content-Type", $file["mime"], true);
            $app->setHeader(
                "Content-Disposition",
                (($file["inline"] ?? false) === true ? "inline" : "attachment") .
                    '; filename="' .
                    $ascii .
                    '"; filename*=UTF-8\'\'' .
                    rawurlencode($file["name"]),
                true,
            );
            $app->setHeader("Content-Length", (string) ($end - $start + 1), true);
            $app->setHeader("Accept-Ranges", "bytes", true);
            $app->setHeader("ETag", $file["etag"], true);
            $app->setHeader("X-Content-Type-Options", "nosniff", true);
            $app->setHeader("X-Robots-Tag", "noindex, nofollow", true);
            $app->setHeader("Cache-Control", "private, no-store, no-transform", true);
            if ($status === 206) {
                $app->setHeader("Content-Range", "bytes " . $start . "-" . $end . "/" . $size, true);
            }
            $app->getSession()->close();
            // The raw response is terminal. Do not retain the entire binary in a PHP output buffer.
            self::releaseOutputBuffers();
            $app->sendHeaders();
            if ($method !== "HEAD") {
                $remaining = $end - $start + 1;
                $offset = $start;
                while ($remaining > 0 && !connection_aborted()) {
                    $length = min(65536, $remaining);
                    $chunk = isset($file["read_at"]) ? $file["read_at"]($offset, $length) : fread($handle, $length);
                    if ($chunk === false || $chunk === "") {
                        break;
                    }
                    echo $chunk;
                    $remaining -= strlen($chunk);
                    $offset += strlen($chunk);
                    if ($remaining > 0) {
                        flush();
                    }
                }
            }
        } finally {
            fclose($handle);
        }
        $app->close();
    }

    private static function releaseOutputBuffers(): void
    {
        // Exact Content-Length and Range refer to the uncompressed representation.
        $compression = ini_get('zlib.output_compression');
        if ((int) $compression > 0 || filter_var($compression, FILTER_VALIDATE_BOOLEAN)) {
            ini_set('zlib.output_compression', '0');
        }
        while (ob_get_level() > 0) {
            $status = ob_get_status();
            if (!(($status['flags'] ?? 0) & PHP_OUTPUT_HANDLER_REMOVABLE) || !ob_end_clean()) {
                break;
            }
        }
    }
}
