# A little birthday gift for Fidelite

The shared Google Photos album was imported through its public link; no account login was needed. Original screenshots remain in `fidelite-pics`, and album downloads remain in `storage/app/album-import` (not publicly served). The website uses local copies and does not depend on expiring Google Photos URLs.

## Photographs and videos

```text
public/birthday/
  images/
    hero/       # Opening editorial portraits
    memories/   # Work, walks and little moments
    silly/      # Playful scrapbook
    portraits/  # Her beautiful side
    together/   # Friendship photographs and closing image
  videos/       # MP4 or WebM clips, optional JPG poster beside each clip
  music/        # Optional MP3, OGG or M4A
```

Seven local screenshots and seven album photographs are organized in these folders. Album video thumbnails are kept beside the video files as posters, not presented as photographs. JPG, JPEG, PNG and WebP images and MP4/WebM videos are automatically discovered. Keep filenames simple and case-correct for Linux deployment.

Edit `config/birthday.php` to change `name`, `short_name`, `nickname`, `sender`, and `date`. The birthday date is deliberately `null` until supplied. Edit `messages`, `chapters` and `letter` to personalize the writing. In each `galleries` group, list filenames in the desired order and edit `caption`; unlisted files follow in filename order. `rotate => -90` corrects sideways photographs in the page without modifying the originals. `videos` controls video order, captions and optional poster filenames. `features` toggles individual sections.

Put optional music in `public/birthday/music`, then set `music` to its filename, for example `'music' => 'our-song.mp3'`. Playback begins only when she clicks the music control. Playing a video pauses music and the other videos. Empty media sections are hidden in production; local development includes gentle fallback messages.

## Run locally

Use PHP 8.3+ and a current Node version supported by Vite 8 (Node 22.12+).

```sh
composer install
npm ci
php artisan key:generate
npm run build
php artisan serve
```

If `.env` is absent, copy `.env.example` first. Open the address printed by Artisan. `npm run dev` provides live frontend updates in another terminal. Sessions and cache use files, so no database or migrations are needed. Set `APP_URL` to the real address before deployment. After changing configuration on a cached deployment, run `php artisan config:clear` or rebuild its configuration cache.

On this Windows machine, application control blocks Rolldown's native compiler. The current assets were built with its official WebAssembly fallback and a temporary Windows path adapter. To rebuild here, install the local fallback with `npm install --no-save --package-lock=false --force @rolldown/binding-wasm32-wasi@1.5.1`, then run `node storage/app/build-local.mjs`. The adapter is local tooling; ordinary `npm run build` remains the deployment command on Laravel Cloud.

## Laravel Cloud

Connect a private Git repository to Laravel Cloud and select its deployment branch, PHP 8.3+ and a Vite-compatible Node version. Include the `public/birthday` media in the deployed source. Keep individual files below your Git provider's limits. Runtime uploads are not part of this application.

Configure the build commands:

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci
npm run build
php artisan optimize
```

Set `APP_ENV=production`, `APP_DEBUG=false`, a generated `APP_KEY`, the correct HTTPS `APP_URL`, `SESSION_DRIVER=cookie`, `CACHE_STORE=file`, and `QUEUE_CONNECTION=sync`. No database or workers are required. Review and deploy in Cloud when ready. See [Laravel Cloud deployments](https://laravel.com/cloud/docs/deployments) for the current deployment workflow.

The page discourages indexing, includes no analytics, and uses a graphic without personal photos for its sharing metadata. Files under `public` are accessible to anyone who has their URL; the opening envelope is part of the gift experience, not access control. Apache directory indexes are already disabled by the application's `.htaccess`; Laravel Cloud serves the public document root.
