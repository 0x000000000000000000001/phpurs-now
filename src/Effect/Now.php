<?php
declare(strict_types=1);

function now(): float
{
    return \round(\microtime(true) * 1000.0);
}

function getTimezoneOffset(): float
{
    return -((int) \date('Z') / 60);
}
