<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use League\Glide\Server;
use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;

class ImageController extends Controller
{
    protected function server(): Server
    {
        $source = new Filesystem(new LocalFilesystemAdapter(public_path('assets/client/img')));
        $cache  = new Filesystem(new LocalFilesystemAdapter(storage_path('app/glide-cache')));

        return new Server($source, $cache);
    }

    public function show(Request $request, string $path)
    {
        $path = ltrim($path, '/');
        if (str_contains($path, '..')) abort(404);

        $accept = $request->header('Accept', '');
        $fmt = str_contains($accept, 'image/avif') ? 'avif'
             : (str_contains($accept, 'image/webp') ? 'webp' : null);

        $params = $request->query();
        if ($fmt) $params['fm'] = $fmt;      // fm=avif|webp
        $params += ['fit' => 'cover'];       // sane default

        $server = $this->server();

        $cachedPath = $server->makeImage($path, $params);

        // read bytes from cache filesystem
        $cacheProp = (new \ReflectionClass($server))->getProperty('cache');
        $cacheProp->setAccessible(true);
        /** @var Filesystem $cache */
        $cache = $cacheProp->getValue($server);
        $bytes = $cache->read($cachedPath);
        if ($bytes === false) abort(404);

        $mime = match ($params['fm'] ?? '') {
            'avif' => 'image/avif',
            'webp' => 'image/webp',
            default => str_ends_with($cachedPath, '.webp') ? 'image/png' : 'image/jpeg'
        };

        return Response::make($bytes, 200, [
            'Content-Type'  => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'Vary'          => 'Accept',
        ]);
    }
}
