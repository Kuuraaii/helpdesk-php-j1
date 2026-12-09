<?php

function check(bool $condition, string $message): void
{
    if ($condition) {
        echo "[OK]    " . $message . "\n";
    } else {
        echo "[ECHEC] " . $message . "\n";
    }
}