<?php

namespace app\utils;

/**
 * FlashMsg - Simple Flash Message Handler
 *
 * Provides an easy way to set and display flash messages across requests.
 * Flash messages are stored in the session and automatically deleted after display.
 */
class FlashMsg
{
    /**
     * Set a flash message
     *
     * @param string $key The message key/identifier
     * @param string $message The message text
     * @param string $type Message type: 'success', 'error', 'warning', 'info'
     * @return void
     */
    public static function set(string $key, string $message, string $type = 'info'): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['flash_messages'][$key] = [
            'message' => $message,
            'type' => $type,
        ];
    }

    /**
     * Get a flash message and remove it from session
     *
     * @param string $key The message key/identifier
     * @return array|null Array with 'message' and 'type' keys, or null if not found
     */
    public static function get(string $key): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['flash_messages'][$key])) {
            $message = $_SESSION['flash_messages'][$key];
            unset($_SESSION['flash_messages'][$key]);
            return $message;
        }

        return null;
    }

    /**
     * Check if a flash message exists
     *
     * @param string $key The message key/identifier
     * @return bool
     */
    public static function has(string $key): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['flash_messages'][$key]);
    }

    /**
     * Display a flash message if it exists
     *
     * @param string $key The message key/identifier
     * @param bool $escapeHtml Whether to escape HTML in the message (default: true)
     * @return void
     */
    public static function displayIfExists(string $key, bool $escapeHtml = true): void
    {
        $flash = self::get($key);

        if ($flash !== null) {
            $message = $escapeHtml ? htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') : $flash['message'];
            $type = htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8');

            // Map types to CSS classes (compatible with Semantic UI and basic Bootstrap)
            $typeClasses = [
                'success' => 'success',
                'error' => 'error negative',
                'warning' => 'warning',
                'info' => 'info',
            ];

            $cssClass = $typeClasses[$type] ?? 'info';

            echo '<div class="ui message ' . $cssClass . '">';
            echo '  <i class="close icon"></i>';
            echo '  <p>' . $message . '</p>';
            echo '</div>';

            // Add JavaScript to handle close button
            echo '<script>';
            echo "document.querySelectorAll('.ui.message .close').forEach(function(el) {";
            echo "  el.addEventListener('click', function() {";
            echo "    this.parentElement.style.display = 'none';";
            echo "  });";
            echo "});";
            echo '</script>';
        }
    }

    /**
     * Clear all flash messages
     *
     * @return void
     */
    public static function clearAll(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        unset($_SESSION['flash_messages']);
    }
}
