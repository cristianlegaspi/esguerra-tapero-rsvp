<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $groomName }} &amp; {{ $brideName }} · December 23, 2026</title>
    <meta name="description" content="You are invited to the wedding of {{ $groomName }} &amp; {{ $brideName }} on Wednesday, December 23, 2026 at 9:30 AM, Ibaan, Batangas.">
    <meta property="og:title" content="{{ $groomName }} &amp; {{ $brideName }} · Wedding Invitation">
    <meta property="og:image" content="{{ asset('images/couple-walk.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Pinyon+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wedding.css') }}">
</head>
<body>
<script>document.documentElement.classList.add("js")</script>

<header class="topbar" id="topbar">
    <a href="#top" class="mono">{{ mb_substr($groomName,0,1) }}<i>&amp;</i>{{ mb_substr($brideName,0,1) }}</a>
    <nav>
        <a href="#details">Details</a>
        <a href="#entourage">Entourage</a>
        <a href="#dress-code">Dress Code</a>
        <a href="#rsvp" class="nav-cta">RSVP</a>
    </nav>
</header>

{{-- ============ HERO (full-bleed photo) ============ --}}
<section class="hero" id="top">
    <picture class="hero-bg">
        <source media="(max-width: 700px)" srcset="{{ asset('images/couple-walk.jpg') }}">
        <img src="{{ asset('images/couple-kiss.jpg') }}" alt="{{ $groomName }} and {{ $brideName }} by the sea" fetchpriority="high">
    </picture>

    <div class="hero-copy">
        <p class="hero-lead">We are getting married</p>
        <h1 class="names">
            <span>{{ $groomName }}</span>
            <span class="amp">&amp;</span>
            <span>{{ $brideName }}</span>
        </h1>

        <div class="datelock" aria-label="Wednesday, December 23, 2026 at 9:30 AM">
            <span>Wednesday</span>
            <b>23</b>
            <span>at 9:30 AM</span>
        </div>
        <p class="dl-month">December 2026 &nbsp;·&nbsp; Ibaan, Batangas</p>

        @if (!empty($w['hashtag']))
            <p class="hashtag">{{ $w['hashtag'] }}</p>
        @endif



        <div class="countdown" id="countdown" data-target="{{ $weddingAt->toIso8601String() }}" aria-live="off">
            <div><b data-u="days">--</b><small>days</small></div>
            <div><b data-u="hours">--</b><small>hours</small></div>
            <div><b data-u="minutes">--</b><small>minutes</small></div>
            <div><b data-u="seconds">--</b><small>seconds</small></div>
        </div>

        <div class="hero-actions">
            <a class="btn btn-light" href="#rsvp">Kindly RSVP</a>
            <a class="btn btn-ghost" href="#details">Wedding details</a>
        </div>
    </div>
</section>

{{-- ============ WELCOME (split) ============ --}}
<section class="split" id="welcome">
    <figure class="photo reveal">
        <img src="{{ asset('images/couple-walk.jpg') }}" alt="The couple walking arm in arm on the beach" loading="lazy">
        <i class="c tl"></i><i class="c br"></i>
        <figcaption>Forever begins</figcaption>
    </figure>
    <div class="split-text reveal">
        <p class="welcome-text">{{ $w['welcome'] }}</p>
        
    </div>
</section>

{{-- ============ DETAILS: church photo + Google Map ============ --}}
<section class="section" id="details">
    <div class="reveal">
        <h2 class="h2">The Celebration</h2>
        <p class="sub">Wednesday, December 23, 2026</p>
    </div>

    @foreach (['ceremony', 'reception'] as $i => $k)
        @php $v = $w[$k]; @endphp
        <div class="venue-row {{ $i % 2 ? 'flip' : '' }} reveal">
            <div class="venue-info">
                @if (!empty($v['image']))
                    <figure class="photo wide">
                        <img src="{{ asset($v['image']) }}" alt="{{ $v['venue'] }}" loading="lazy">
                        <i class="c tl"></i><i class="c br"></i>
                        <figcaption>{{ $v['venue'] }}</figcaption>
                    </figure>
                @endif
                <h3>{{ $v['title'] }}</h3>
                <p class="venue-time">{{ $v['time'] }}</p>
                <p class="venue-name">{{ $v['venue'] }}</p>
                <p class="venue-addr">{{ $v['address'] }}</p>
                <!-- <p class="venue-links">
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($v['map']) }}" target="_blank" rel="noopener">Open in Google Maps</a>
                    @if ($k === 'ceremony')
                        <a href="{{ route('calendar') }}">Add to calendar</a>
                    @endif
                </p> -->
            </div>

            <div class="map-wrap">
                <iframe src="https://www.google.com/maps?q={{ urlencode($v['map']) }}&output=embed"
                        title="Map to {{ $v['venue'] }}" loading="lazy" allowfullscreen
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    @endforeach
</section>

{{-- ============ ENTOURAGE ============ --}}
<section class="section tint" id="entourage">
    <div class="reveal">
        <h2 class="h2">Our Entourage</h2>
        <p class="sub">The people who stand with us</p>
    </div>

       <div class="roles duo reveal">
        @foreach ($w['grooms_parents'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

     <div class="roles duo reveal">
        @foreach ($w['bride_parents'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

    <h3 class="group reveal"><span>Principal Sponsors</span></h3>
    <ul class="pairs reveal">
        @foreach ($w['principal_sponsors'] as [$a, $b])
            <li class="{{ $b ? '' : 'solo' }}">
                <span class="l">{{ $a }}</span>
                @if ($b) <span class="r">{{ $b }}</span> @endif
            </li>
        @endforeach
    </ul>

    <div class="roles duo reveal">
        @foreach ($w['principals'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

   

    <h3 class="group reveal"><span>Secondary Sponsors</span></h3>
    <div class="roles trio reveal">
        @foreach ($w['secondary_sponsors'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

    <div class="roles duo reveal">
        @foreach ($w['party'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

    <h3 class="group reveal"><span>Our Little Ones</span></h3>
    <div class="roles trio reveal">
        @foreach ($w['little_ones'] as $g)
            <div class="role"><h4>{{ $g['role'] }}</h4>@foreach ($g['names'] as $n)<p>{{ $n }}</p>@endforeach</div>
        @endforeach
    </div>

    <!-- <p class="center"><a class="text-link" href="{{ asset('images/invitation-entourage.jpg') }}" target="_blank" rel="noopener">View the printed invitation</a></p> -->
</section>

{{-- ============ DRESS CODE (split, reversed) ============ --}}
<section class="split rev" id="dress-code">
    <figure class="photo reveal">
        <img src="{{ asset('images/couple-tree.jpg') }}" alt="The couple in matching blue tie-dye" loading="lazy">
        <i class="c tl"></i><i class="c br"></i>
        <figcaption>Soft blues, to match the day</figcaption>
    </figure>

    <div class="split-text reveal">
        <h2 class="h2">Dress Code</h2>
        <p class="sub">Please wear shades of blue</p>

        <article class="venue">
            <h3>Guests</h3>
            <p class="venue-name">{{ $w['dress_code']['guest']['style'] }}</p>
            <div class="swatches">
                @foreach ($w['dress_code']['guest']['colors'] as $c)
                    <div class="swatch"><i style="background: {{ $c['hex'] }}"></i><span>{{ $c['name'] }}</span></div>
                @endforeach
            </div>
        </article>

        <article class="venue">
            <h3>Principal Sponsors</h3>
            @foreach ($w['dress_code']['principal'] as $d)
                <p><span class="venue-name">{{ $d['who'] }}</span><br>{{ $d['attire'] }}</p>
            @endforeach
        </article>
    </div>
</section>

{{-- ============ SEND A GIFT (QR codes) ============ --}}
@if (!empty($w['gifts']))
<section class="section" id="gifts">
    <div class="reveal">
        <h2 class="h2">Send a Gift</h2>
        <p class="sub">Scan to send your blessing our way</p>
        @if (!empty($w['gift_note']))<p class="gift-note">“{{ $w['gift_note'] }}”</p>@endif
    </div>

    <div class="gifts reveal">
       @foreach ($w['gifts'] as $g)
    <article class="gift">
        <h3>{{ $g['bank'] }}</h3>

        @if (!empty($g['number']))
            <p class="gift-label">Account number</p>
            <p class="gift-value">{{ $g['number'] }}</p>
        @endif

        @if (!empty($g['name']))
            <p class="gift-label">Account name</p>
            <p class="gift-value">{{ $g['name'] }}</p>
        @endif

        @if (!empty($g['number']))
            <button type="button" class="copy-btn" data-copy="{{ $g['number'] }}">Copy number</button>
        @endif

        @if (!empty($g['qr']) && file_exists(public_path($g['qr'])))
            <div class="gift-qr"><img src="{{ asset($g['qr']) }}" alt="{{ $g['bank'] }} QR code" loading="lazy"></div>
        @endif
    </article>
@endforeach
    </div>
</section>
@endif

{{-- ============ RSVP (split: photo + form on same paper) ============ --}}
<section class="split tint" id="rsvp">
    <figure class="photo reveal">
        <img src="{{ asset('images/couple-kiss.jpg') }}" alt="A kiss on the cheek" loading="lazy" style="object-position:62% center">
        <i class="c tl"></i><i class="c br"></i>
        <figcaption>We hope to see you there</figcaption>
    </figure>

    <div class="split-text reveal">
        <h2 class="h2">Kindly Reply</h2>
        <p class="sub">@if ($w['rsvp']['deadline']) Please respond on or before {{ \Carbon\Carbon::parse($w['rsvp']['deadline'])->format('F j, Y') }} @else Let us know if you can make it @endif</p>

        @if (session('rsvp_done'))
            <div class="thanks">
                <h3 class="script">{{ session('rsvp_done') === 'no' ? 'We will miss you' : 'See you there!' }}</h3>
                <p>{{ session('rsvp_done') === 'no'
                    ? 'Thank you for letting us know. You will be in our hearts on our special day.'
                    : 'Thank you for your reply. We are so happy you will celebrate with us.' }}</p>
            </div>
        @elseif ($rsvpClosed)
            <div class="thanks">
                <h3 class="script">RSVP is closed</h3>
                <p>Thank you to everyone who replied.</p>
            </div>
        @else
            <form method="POST" action="{{ route('rsvp.store') }}" id="rsvpForm" class="form" novalidate>
                @csrf
                <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">

                @if ($errors->any())
                    <div class="alert" role="alert">@foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>
                @endif

                <label class="field"><span>Full name</span>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name">
                </label>

                <label class="field"><span>Email <em>(optional)</em></span>
                    <input type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email">
                </label>

                <fieldset class="field choice">
                    <legend>Will you be attending?</legend>
                    <label><input type="radio" name="attending" value="yes" {{ old('attending') === 'yes' ? 'checked' : '' }} required><span>Joyfully accepts</span></label>
                    <label><input type="radio" name="attending" value="no" {{ old('attending') === 'no' ? 'checked' : '' }}><span>Regretfully declines</span></label>
                </fieldset>

                <div id="yesOnly" hidden>
                    <label class="field"><span>How many will attend? <em>(including you)</em></span>
                        <select name="party_size">
                            @for ($i = 1; $i <= $w['rsvp']['max_party']; $i++)
                                <option value="{{ $i }}" {{ (int) old('party_size', 1) === $i ? 'selected' : '' }}>{{ $i }} {{ $i === 1 ? 'guest' : 'guests' }}</option>
                            @endfor
                        </select>
                    </label>
                    <label class="field"><span>Dietary needs or allergies <em>(optional)</em></span>
                        <input type="text" name="dietary_needs" value="{{ old('dietary_needs') }}" maxlength="500">
                    </label>
                </div>

                <label class="field"><span>A message for the couple <em>(optional)</em></span>
                    <textarea name="message" rows="2" maxlength="1000">{{ old('message') }}</textarea>
                </label>

                <button type="submit" class="btn btn-dark">Send my reply</button>
            </form>
        @endif
    </div>
</section>

<footer class="footer">
    <p class="script">{{ $groomName }} &amp; {{ $brideName }}</p>
    @if (!empty($w['hashtag']))
        <p class="hashtag">{{ $w['hashtag'] }}</p>
    @endif
    <p>December 23, 2026 &nbsp;·&nbsp; Ibaan, Batangas</p>
</footer>

<audio id="bgm" src="{{ asset('audio/music.mp3') }}" loop preload="auto"></audio>
<button type="button" class="music-btn" id="musicBtn" aria-label="Play music" title="Music on/off">
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>
        <line class="slash" x1="3" y1="3" x2="21" y2="21"/>
    </svg>
</button>

<script src="{{ asset('js/wedding.js') }}" defer></script>
</body>
</html>