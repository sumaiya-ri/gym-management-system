<?php
/**
 * Security Helper Functions
 * 
 * This file contains helper functions for preventing security vulnerabilities
 * such as Cross-Site Scripting (XSS) attacks.
 */

/**
 * Escape output to prevent XSS attacks
 * 
 * Converts special characters to HTML entities to prevent malicious scripts
 * from being executed in the browser. Use this function whenever displaying
 * user-generated or dynamic content.
 * 
 * @param string|null $string The string to escape
 * @return string Safely escaped string ready for HTML output
 * 
 * @example
 * // Instead of: echo $user['name'];
 * // Use: echo esc($user['name']);
 */
function esc($string) {
    if ($string === null) {
        return '';
    }
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
