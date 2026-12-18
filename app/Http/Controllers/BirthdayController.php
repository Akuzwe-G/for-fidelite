<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;

class BirthdayController extends Controller
{
    public function __invoke(): View
    {
        $birthday = config('birthday');
        $galleries = [];

        foreach ($birthday['galleries'] as $group => $entries) {
            $galleries[$group] = $this->media('images/'.$group, $entries, ['jpg', 'jpeg', 'png', 'webp']);
        }

        $videos = $this->media('videos', $birthday['videos'], ['mp4', 'webm']);
        $music = $birthday['music'];
        if (! is_string($music) || basename($music) !== $music || ! File::isFile(public_path('birthday/music/'.$music))) {
            $music = null;
        }

        return view('birthday', compact('birthday', 'galleries', 'videos', 'music'));
    }

    /** @return array<int, array<string, mixed>> */
    private function media(string $directory, array $entries, array $extensions): array
    {
        $path = public_path('birthday/'.$directory);
        $discovered = File::isDirectory($path) ? File::files($path) : [];
        usort($discovered, fn ($first, $second): int => strnatcasecmp($first->getFilename(), $second->getFilename()));

        foreach ($discovered as $file) {
            if (in_array(strtolower($file->getExtension()), $extensions, true)) {
                $entries[] = ['file' => $file->getFilename(), 'caption' => 'A little memory, kept with love.'];
            }
        }

        $media = [];
        foreach ($entries as $entry) {
            $filename = $entry['file'];
            if (basename($filename) !== $filename || isset($media[$filename]) || ! in_array(strtolower(pathinfo($filename, PATHINFO_EXTENSION)), $extensions, true) || ! File::isFile($path.'/'.$filename)) {
                continue;
            }
            $entry['url'] = asset('birthday/'.$directory.'/'.rawurlencode($filename));
            $entry['poster_url'] = isset($entry['poster']) && basename($entry['poster']) === $entry['poster'] && File::isFile($path.'/'.$entry['poster'])
                ? asset('birthday/'.$directory.'/'.rawurlencode($entry['poster'])) : null;
            $media[$filename] = $entry;
        }

        return array_values($media);
    }
}
