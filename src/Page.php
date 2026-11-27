<?php

namespace Pier\Sample;

final class Page
{
    public static function html(string $path): string
    {
        $php = PHP_VERSION;

        return <<<HTML
        <!doctype html><meta charset="utf-8"><title>pier sample · php</title>
        <main style="font-family:system-ui;margin:3rem auto;max-width:34rem;line-height:1.7">
        <h1>pier sample · PHP (Apache)</h1>
        <p>PHP {$php} · composer 의존성(fast-route)으로 라우팅합니다.</p>
        <p>요청 경로: {$path}</p>
        <p><a href="/healthz">/healthz</a></p></main>
        HTML;
    }
}
