<?php

// Ensure writable /tmp Blade view cache directory exists on Vercel Serverless
if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0755, true);
}

require __DIR__ . '/../public/index.php';
