<?php
// Syntax/token census only. Never evaluates application source or autoloads it.
$files = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
$result = [];
foreach ($files as $file) {
    try {
        $tokens = token_get_all($file['source'], TOKEN_PARSE);
        $symbols = [];
        foreach ($tokens as $i => $token) {
            if (!is_array($token) || !in_array($token[0], [T_CLASS, T_TRAIT, T_INTERFACE, T_ENUM, T_FUNCTION])) continue;
            $j = $i + 1;
            while (isset($tokens[$j]) && (is_array($tokens[$j]) && in_array($tokens[$j][0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT, T_AMPERSAND_NOT_FOLLOWED_BY_VAR_OR_VARARG, T_AMPERSAND_FOLLOWED_BY_VAR_OR_VARARG]) || $tokens[$j] === '&')) $j++;
            if (isset($tokens[$j]) && is_array($tokens[$j]) && $tokens[$j][0] === T_STRING) {
                $symbols[] = ['kind' => token_name($token[0]), 'name' => $tokens[$j][1], 'line' => $token[2]];
            }
        }
        $result[] = ['path' => $file['path'], 'parse' => 'PASS_PHP_SYNTAX', 'symbols' => $symbols];
    } catch (ParseError $e) {
        $result[] = ['path' => $file['path'], 'parse' => 'FAIL_PHP_SYNTAX', 'line' => $e->getLine()];
    }
}
echo json_encode(['php_version' => PHP_VERSION, 'files' => $result], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), "\n";
