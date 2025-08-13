<?php
namespace App\Helpers;

class ViewHelper
{
    public static function debugData($data, $label = 'Debug')
    {
        if (config('app.debug')) {
            echo "<div style='background: #f8f9fa; border: 1px solid #dee2e6; padding: 10px; margin: 10px 0;'>";
            echo "<strong>{$label}:</strong><br>";
            echo "<pre>" . print_r($data, true) . "</pre>";
            echo "</div>";
        }
    }

    public static function formatFileSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
