<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Happy Birthday, {{ $birthday['name'] }} ♡</title>
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="description" content="A little birthday gift, made with love from miles away.">
    <meta property="og:title" content="A little birthday surprise ♡">
    <meta property="og:description" content="Made with love, from miles away.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="{{ asset('birthday/share-card.svg') }}">
    <meta name="theme-color" content="#FFF5F8">
    <link rel="icon" type="image/svg+xml" href="{{ asset('birthday/heart.svg') }}">
    {{ Illuminate\Support\Facades\Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="birthday-atmosphere" aria-hidden="true"></div>
<div class="reading-progress" aria-hidden="true"></div>
<button type="button" class="motion-toggle" id="motion-toggle" aria-pressed="true" aria-label="Pause decorative animations">✧ Motion on</button>
<a class="skip-link" href="#main">Skip to your birthday gift</a>
@if($birthday['features']['opening'])
<dialog id="gift" class="gift-dialog" aria-labelledby="gift-title">
    <div class="gift-sparkles" aria-hidden="true"></div>
    <div class="gift-inner">
        <span class="eyebrow">A SPECIAL DELIVERY · WITH ALL MY LOVE</span>
        <div class="envelope" aria-hidden="true"><span class="envelope-flap"></span><span class="seal">♡</span></div>
        <p class="script">For {{ $birthday['short_name'] }}</p>
        <h2 id="gift-title">A little something for<br>a very special girl.</h2>
        <p>Made with love, from miles away.</p>
        <button type="button" class="button" id="open-gift">Open your gift ♡</button>
        <span class="tiny-note">a friendship, wrapped in a little pink bow</span>
    </div>
</dialog>
@endif
<header class="site-header">
    <a href="#" class="wordmark">for {{ strtolower($birthday['short_name']) }}<span>♡</span></a>
    <nav aria-label="Birthday chapters">
        @if($birthday['features']['story'])<a href="#story">Our story</a>@endif
        @if($birthday['features']['silly'] && count($galleries['silly']))<a href="#memories">The memories</a>@endif
        @if($birthday['features']['letter'])<a href="#letter">A little letter <span>↗</span></a>@endif
    </nav>
    <span class="header-note">from miles away, with love</span>
</header>
<main id="main">
    <section class="hero section-shell">
        <div class="hero-copy">
            <div class="eyebrow"><span class="small-star">✧</span> TODAY IS ALL ABOUT YOU</div>
            @if($birthday['date'])<p class="birthday-date">{{ $birthday['date'] }}</p>@endif
            <h1>Happy Birthday,<br><em>Pretty Girl!</em><span class="heading-heart" aria-hidden="true">♡</span></h1>
            <p class="hero-dedication">{{ $birthday['messages']['hero'] }}</p>
            <p class="hero-intro">{{ $birthday['messages']['intro'] }}</p>
            <a class="button" href="#story">A little story about us <span>↓</span></a>
            <p class="script hero-signature">{{ $birthday['nickname'] }}, this is for you ♡</p>
        </div>
        <div class="hero-collage">
            <div class="collage-orbit" aria-hidden="true"></div>
            <span class="bow" aria-hidden="true"><svg viewBox="0 0 160 100" fill="none"><path d="M78 44C22-9 1 11 15 43C25 65 59 54 78 44ZM82 44C138-9 159 11 145 43C135 65 101 54 82 44Z" fill="#eeabc3" stroke="#b8537b" stroke-width="2"/><path d="M73 48C59 72 44 84 32 87L56 89L61 100C73 82 80 68 82 48M87 48C101 72 116 84 128 87L104 89L99 100C87 82 80 68 78 48" fill="#d985a6"/><ellipse cx="80" cy="44" rx="10" ry="14" fill="#c96890"/><path d="M22 26L65 40M138 26L95 40" stroke="#fff0f6" stroke-width="3" stroke-linecap="round"/></svg></span>
            <span class="collage-star" aria-hidden="true">✧</span>
            @if(count($galleries['hero']))<x-birthday-photo :photo="$galleries['hero'][0]" :eager="true" class="hero-photo" />@elseif(app()->isLocal())<div class="photo-placeholder">A place for your favourite portrait ♡</div>@endif
            @if(count($galleries['portraits']))<x-birthday-photo :photo="$galleries['portraits'][0]" class="hero-photo-small" />@endif
            <span class="script collage-note">a beautiful face,<br>an even more beautiful soul.</span>
            <span class="round-stamp">ONE OF MY<br><i>favourite</i><br>PEOPLE ♡</span>
        </div>
        <a href="#story" class="scroll-note">LET ME TELL YOU A LITTLE STORY <span>↓</span></a>
    </section>
    <div class="ribbon-strip" aria-hidden="true"><span>A LITTLE LAUGHTER</span> ✧ <span>A LOT OF LOVE</span> ✧ <span>OUR BEAUTIFUL LITTLE FRIENDSHIP</span> ✧ <span>ALL THE MEMORIES YET TO COME</span></div>
    @if($birthday['features']['story'])
    <section id="story" class="story section-shell reveal">
        <div class="section-heading"><span class="eyebrow">01 / OUR UNEXPECTED LITTLE STORY</span><h2>It all started <em>at work...</em></h2><p>Two interns. A few ordinary days. A friendship I’ll always be grateful for.</p></div>
        <div class="timeline">
            @foreach($birthday['chapters'] as $chapter)
            <article class="chapter">
                <div class="chapter-picture">
                    @if(is_file(public_path('birthday/images/'.$chapter['image'])))
                    <img src="{{ asset('birthday/images/'.$chapter['image']) }}" alt="{{ $chapter['title'] }}" loading="lazy" decoding="async" class="{{ $loop->index === 2 ? 'walk-photo' : '' }}">
                    @elseif(app()->isLocal())<div class="photo-placeholder">A little memory goes here ♡</div>@endif
                    <span class="tape" aria-hidden="true"></span>
                </div>
                <div class="chapter-copy"><span class="eyebrow">CHAPTER {{ ['ONE', 'TWO', 'THREE', 'FOUR'][$loop->index] ?? $loop->iteration }}</span><h3>{{ $chapter['title'] }}</h3><p>{{ $chapter['text'] }}</p></div>
            </article>
            @endforeach
        </div>
        <p class="script story-afterword">Who knew the best part of work would be you?</p>
        @if(count($galleries['together']) > 1)
        <div class="together-strip">@foreach(array_slice($galleries['together'], 1) as $photo)<x-birthday-photo :photo="$photo" />@endforeach</div>
        @endif
    </section>
    @endif
    @if($birthday['features']['silly'] && (count($galleries['silly']) || app()->isLocal()))
    <section id="memories" class="silly-section reveal">
        <div class="section-shell">
            <div class="section-heading"><span class="eyebrow">02 / THE UNSERIOUS SIDE OF US</span><h2>The evidence <em>against us.</em></h2><p>Because apparently, being normal was never part of the friendship agreement.</p><span class="script margin-note">HR, please look away ↘</span></div>
            <div class="scrapbook">@foreach($galleries['silly'] as $photo)<x-birthday-photo :photo="$photo" />@endforeach</div>
            <p class="tiny-note centered">tap a memory to take a closer look ♡</p>
        </div>
    </section>
    @endif
    @if($birthday['features']['portraits'] && (count($galleries['portraits']) || app()->isLocal()))
    <section id="her" class="portraits section-shell reveal">
        <div class="section-heading"><span class="eyebrow">03 / AN ODE TO THE BIRTHDAY GIRL</span><h2>And then there’s <em>HER...</em></h2><p>Beautiful inside and out, effortlessly.</p></div>
        <div class="editorial-gallery">
            @foreach($galleries['portraits'] as $photo)
            <div class="editorial-entry"><span class="editorial-number">0{{ $loop->iteration }} / THE {{ strtoupper($birthday['short_name']) }} EDIT</span><x-birthday-photo :photo="$photo" />@if($loop->first)<p class="script">A beautiful face,<br>an even more beautiful soul.</p>@endif</div>
            @endforeach
        </div>
        <p class="editorial-quote">“May life be as beautiful to you<br>as you are to the people around you.”</p>
    </section>
    @endif
    @if($birthday['features']['videos'] && (count($videos) || app()->isLocal()))
    <section id="cinema" class="cinema reveal"><div class="section-shell">
        <div class="section-heading"><span class="eyebrow">04 / OUR LITTLE MEMORY CINEMA</span><h2>Moments I wish I could<br><em>replay forever.</em></h2><p>A few little pieces of us. Press play, stay a while.</p></div>
        <div class="video-gallery">@forelse($videos as $video)<figure class="video-card"><video controls playsinline preload="none" @if($video['poster_url']) poster="{{ $video['poster_url'] }}" @endif aria-label="{{ $video['caption'] }}"><source src="{{ $video['url'] }}" type="{{ str_ends_with(strtolower($video['file']), '.webm') ? 'video/webm' : 'video/mp4' }}"><p>Your browser cannot play this video. <a href="{{ $video['url'] }}">Download this memory</a>.</p></video><figcaption><span>▶ MEMORY {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>{{ $video['caption'] }}</figcaption></figure>@empty<p class="cinema-empty">Our next little memory belongs here. Add your clips to birthday/videos.</p>@endforelse</div>
    </div></section>
    @endif
    @if($birthday['features']['letter'])
    <section id="letter" class="letter-section section-shell reveal">
        <span class="eyebrow">05 / FROM MAURITIUS TO YOU</span><h2>One last thing<br><em>I want you to know...</em></h2>
        <div class="envelope letter-envelope" aria-hidden="true"><span class="envelope-flap"></span><span class="seal">♡</span></div>
        <p class="script">A little piece of my heart, on paper.</p>
        <button type="button" class="button" id="read-letter" aria-expanded="false" aria-controls="personal-letter">Read my letter ♡</button>
        <article id="personal-letter" class="stationery" hidden tabindex="-1"><div class="stationery-top">A LETTER FOR YOU <span>♡</span> WITH ALL MY LOVE</div><h3 class="script">To my beautiful girl,</h3>@foreach($birthday['letter'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach<p class="letter-signoff">With so much love,<br><span class="script">{{ $birthday['sender'] }} ♡</span></p></article>
    </section>
    @endif
    @if($birthday['features']['cake'])
    <section id="wish" class="wish-section reveal"><div class="section-shell"><span class="eyebrow">06 / A LITTLE BIRTHDAY MAGIC</span><h2>Close your eyes<br><em>and make a wish.</em></h2>
        <div class="cake" role="img" aria-label="A pink birthday cake with three glowing candles"><div class="candles"><i><b class="flame"></b><b class="smoke"></b></i><i><b class="flame"></b><b class="smoke"></b></i><i><b class="flame"></b><b class="smoke"></b></i></div><div class="cake-top"></div><div class="cake-body"><span>୨୧</span><span>୨୧</span><span>୨୧</span></div><div class="cake-plate"></div></div>
        <button class="button" id="blow-candles" type="button">Blow out the candles ♡</button><p id="wish-message" class="wish-message" aria-live="polite"></p><template id="wish-text">{{ $birthday['messages']['wish'] }}</template>
    </div></section>
    @endif
    <section class="closing section-shell reveal">
        @if(count($galleries['together']))<x-birthday-photo :photo="$galleries['together'][0]" class="closing-photo" />@endif
        <div><span class="eyebrow">TO ALL THE MEMORIES YET TO COME</span><h2>Different places.<br><em>Same friendship.</em></h2><p>{{ $birthday['messages']['closing'] }}</p><p class="script">Happy Birthday, my girl! ♡</p><button type="button" class="text-button" id="replay">Replay this little birthday gift ↺</button></div>
    </section>
</main>
<footer><a href="#" class="wordmark">for {{ strtolower($birthday['short_name']) }}<span>♡</span></a><p>Made with love, by {{ $birthday['sender'] }}.</p><span>From Mauritius to you, with love.</span></footer>
@if($music)<audio id="background-music" loop preload="none" src="{{ asset('birthday/music/'.rawurlencode($music)) }}"></audio><button class="music-control" type="button" id="music-toggle" aria-pressed="false">♫ Play music</button>@endif
<dialog id="lightbox" aria-label="Photo viewer"><button type="button" id="close-lightbox" aria-label="Close photo viewer">×</button><button type="button" id="previous-photo" aria-label="Previous photograph">←</button><figure><div class="lightbox-image"><img alt=""></div><figcaption></figcaption></figure><button type="button" id="next-photo" aria-label="Next photograph">→</button></dialog>
<div id="confetti" aria-hidden="true"></div>
</body>
</html>
