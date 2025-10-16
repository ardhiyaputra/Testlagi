@extends('layouts.app')

@section('content')
<div class="container mt-4">
    
    {{-- Featured Events Slider --}}
    <h2 class="mb-3 fw-bold event-section-title">★ Featured Events</h2>
    
    @if($featuredEvents->count())
    <div class="event-slider-wrapper position-relative mb-4">
        <div class="event-slider d-flex gap-3 overflow-auto pb-3">
            @foreach($featuredEvents as $event)
            <div class="card flex-shrink-0 event-card" style="width: 280px; height: 360px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                @if($event->image)
                <div class="card-img-wrapper">
                    <img src="{{ asset('storage/' . $event->image) }}" 
                         class="card-img-top" 
                         alt="{{ $event->title }}" 
                         style="height: 160px; object-fit: cover; border-radius: 12px 12px 0 0;">
                </div>
                @else
                <div class="card-img-placeholder" style="height: 160px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center;">
                    <span class="text-muted">📷</span>
                </div>
                @endif
                <div class="card-body d-flex flex-column p-3">
                    <h6 class="card-title fw-semibold mb-2 text-dark" style="font-size: 1.1rem; line-height: 1.3;">{{ $event->title }}</h6>
                    <p class="text-muted mb-2" style="font-size: 0.85rem;">
                        📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}
                    </p>
                    <p class="flex-grow-1 mb-3" style="font-size: 0.8rem; line-height: 1.4; color: #6c757d;">
                        {{ \Illuminate\Support\Str::limit($event->description, 70) }}
                    </p>
                    <a href="{{ route('events.detail', $event->id) }}" 
                       class="btn btn-unique mt-auto w-100 rounded-pill fw-medium d-flex align-items-center justify-content-center gap-2 position-relative overflow-hidden" 
                       aria-label="Lihat detail event {{ $event->title }}">
                        <span>Detail Event</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="py-3 mb-4">
        <p class="text-muted">Belum ada featured event tersedia.</p>
    </div>
    @endif

    {{-- GIF Banner Section with Description --}}
    <div class="gif-banner-section my-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-7">
                <div class="banner-wrapper">
                    <img id="rotatingBanner" 
                         src="{{ asset('images/peloid.gif') }}" 
                         alt="Promotional Banner" 
                         class="banner-gif">
                </div>
            </div>
            <div class="col-md-5">
                <div class="banner-description">
                    <h2 id="bannerTitle" class="banner-title">🎸 David Gilmour: The Eternal Sound of Emotion</h2>
                    <p id="bannerText" class="banner-text">
                      A Timeless Legend. More than just a musician — David Gilmour is the soul of sound itself. His melodies transcend generations, blending emotion, precision, and peace into timeless beauty.
                    </p>
                    <div id="bannerHighlights" class="banner-highlights">
                        <div class="highlight-item">
                            <span class="highlight-icon">🎵</span>
                            <span class="highlight-text">The iconic voice and guitar of Pink Floyd's golden era.</span>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">⭐</span>
                            <span class="highlight-text">A legacy of artistry that redefined progressive rock.</span>
                        </div>
                        <div class="highlight-item">
                            <span class="highlight-icon">🎭</span>
                            <span class="highlight-text">Music that speaks beyond words — pure, eternal emotion.</span>
                        </div>
                    </div>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-banner mt-3">
                            Daftar Sekarang
                        </a>
                    @else
                        
                    @endguest
                </div>
            </div>
        </div>
    </div>

    {{-- Upcoming Events Slider --}}
   <h2 id="upcoming-events" class="mb-3 mt-4 fw-bold event-section-title">⊡  Upcoming Events</h2>
    @if($upcomingEvents->count())
    <div class="event-slider-wrapper position-relative mb-4">
        <div class="event-slider d-flex gap-3 overflow-auto pb-3">
            @foreach($upcomingEvents as $event)
            <div class="card flex-shrink-0 event-card" style="width: 280px; height: 360px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-radius: 12px; transition: transform 0.2s ease, box-shadow 0.2s ease;">
                @if($event->image)
                <div class="card-img-wrapper">
                    <img src="{{ asset('storage/' . $event->image) }}" 
                         class="card-img-top" 
                         alt="{{ $event->title }}" 
                         style="height: 160px; object-fit: cover; border-radius: 12px 12px 0 0;">
                </div>
                @else
                <div class="card-img-placeholder" style="height: 160px; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center;">
                    <span class="text-muted">📷</span>
                </div>
                @endif
                <div class="card-body d-flex flex-column p-3">
                    <h6 class="card-title fw-semibold mb-2 text-dark" style="font-size: 1.1rem; line-height: 1.3;">{{ $event->title }}</h6>
                    <p class="text-muted mb-2" style="font-size: 0.85rem;">
                        📅 {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}
                    </p>
                    <p class="flex-grow-1 mb-3" style="font-size: 0.8rem; line-height: 1.4; color: #6c757d;">
                        {{ \Illuminate\Support\Str::limit($event->description, 70) }}
                    </p>
                    <a href="{{ route('events.detail', $event->id) }}" 
                       class="btn btn-unique mt-auto w-100 rounded-pill fw-medium d-flex align-items-center justify-content-center gap-2 position-relative overflow-hidden" 
                       aria-label="Lihat detail event {{ $event->title }}">
                        <span>Detail Event</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="py-4">
        <p class="text-muted">Belum ada upcoming event tersedia saat ini.</p>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
#rotatingBanner {
  transition: opacity 1s ease, filter 1s ease, transform 1s ease;
  filter: blur(0px);
}

.banner-title, .banner-text, .banner-highlights {
  transition: opacity 1s ease, filter 1s ease, transform 1s ease;
}

.banner-fade-out {
  opacity: 0;
  filter: blur(10px);
  transform: scale(1.05);
}

.banner-fade-in {
  opacity: 1;
  filter: blur(0px);
  transform: scale(1);
}

/* Event Slider - NO SCROLLBAR */
.event-slider {
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 15px;
    scrollbar-width: none;
}

.event-slider::-webkit-scrollbar {
    display: none;
}

.event-card {
    scroll-snap-align: start;
}

.event-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.card-img-wrapper {
    overflow: hidden;
    border-radius: 12px 12px 0 0;
}

.card-img-top {
    transition: transform 0.3s ease;
}

.event-card:hover .card-img-top {
    transform: scale(1.05);
}

/* Button Styling */
.btn-unique {
    position: relative;
    background: linear-gradient(135deg, #4a90e2, #357ABD);
    color: #fff;
    font-weight: 600;
    font-size: 0.9rem;
    border: none;
    box-shadow: 0 4px 8px rgba(74, 144, 226, 0.4);
    transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
    z-index: 1;
    overflow: visible;
}

.btn-unique:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(74, 144, 226, 0.5);
}

/* GIF Banner Section */
.gif-banner-section {
    padding: 20px 0;
}

.banner-wrapper {
    width: 100%;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.banner-wrapper:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}

.banner-gif {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    max-height: 350px;
    transition: opacity 0.5s ease;
}

/* Banner Description */
.banner-description {
    padding: 0 20px;
}

.banner-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: #1f2937;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}

.banner-text {
    font-size: 1rem;
    line-height: 1.7;
    color: #6b7280;
    margin-bottom: 25px;
}

.banner-highlights {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 20px;
}

.highlight-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.highlight-icon {
    font-size: 1.5rem;
    flex-shrink: 0;
}

.highlight-text {
    font-size: 0.95rem;
    font-weight: 600;
    color: #374151;
}

.btn-banner {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
    padding: 14px 32px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
}

.btn-banner:hover {
    background: linear-gradient(135deg, #d97706, #b45309);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    color: white;
}

/* Dark Mode Support */
body.dark-mode .banner-wrapper {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
}

body.dark-mode .banner-wrapper:hover {
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.5);
}

body.dark-mode .banner-title {
    color: #f3f4f6;
}

body.dark-mode .banner-text {
    color: #d1d5db;
}

body.dark-mode .highlight-text {
    color: #e5e7eb;
}

/* Responsive */
@media (max-width: 768px) {
    .event-card {
        width: 260px;
        height: 340px;
    }
    
    .banner-gif {
        max-height: 250px;
    }
    
    .banner-description {
        padding: 20px 0;
    }
    
    .banner-title {
        font-size: 1.4rem;
    }
    
    .banner-text {
        font-size: 0.9rem;
    }
    
    .highlight-text {
        font-size: 0.85rem;
    }




    .event-section-title {
    font-size: 1.35rem; /* lebih kecil dari sebelumnya */
    font-weight: 700;
    color: #111827; /* light mode */
}

body.dark-mode .event-section-title {
    color: #f9fafb; /* dark mode */
}



}


</style>
@endpush

@push('scripts')
<script>
const bannerImages = [
    '{{ asset("images/peloid.gif") }}',
    '{{ asset("images/sembi.gif") }}',
    '{{ asset("images/bruno.gif") }}',
    '{{ asset("images/travis.gif") }}',
];

const bannerData = [
    {
        title: ".ᐟ David Gilmour: The Eternal Sound of Emotion",
        text: "A timeless legend. More than just a musician — David Gilmour is the soul of sound itself. His melodies transcend generations, blending emotion, precision, and peace into timeless beauty.",
        highlights: [
            { icon: "𓇼", text: "The iconic voice and guitar of Pink Floyd's golden era." },
            { icon: "𓇼", text: "A legacy of artistry that redefined progressive rock." },
            { icon: "𓇼", text: "Music that speaks beyond words — pure, eternal emotion." }
        ]
    },
    {
        title: ".ᐟ The 1975: Chaos, Romance, and Modern Poetry",
        text: "Blending indie rock, synth-pop, and lyrical honesty — The 1975 capture the pulse of youth and emotion in every beat. Stylish, nostalgic, and deeply human.",
        highlights: [
            { icon: "𓇼", text: "Soundtracks of love, confusion, and growing up." },
            { icon: "𓇼", text: "Hits like 'Somebody Else' and 'Love It If We Made It' define a generation." },
            { icon: "𓇼", text: "An aesthetic universe of colors, chaos, and connection." }
        ]
    },
    {
        title: ".ᐟ Bruno Mars: The Spirit of Groove and Gold",
        text: "A performer born for the stage. Bruno Mars combines funk, soul, and pop into pure gold — every song a hit, every performance unforgettable.",
        highlights: [
            { icon: "𓇼", text: "Multi-Grammy winner known for his unmatched live charisma." },
            { icon: "𓇼", text: "From 'Uptown Funk' to 'Versace on the Floor' — timeless energy." },
            { icon: "𓇼", text: "Retro charm meets modern rhythm — the true showman of our era." }
        ]
    },
    {
        title: ".ᐟ Travis Scott: The Energy of a New Generation",
        text: "A sonic visionary. Travis Scott fuses trap, psychedelia, and emotion into an unmatched live experience — raw, chaotic, and electrifying.",
        highlights: [
            { icon: "𓇼", text: "The mastermind behind 'ASTROWORLD' and the Cactus Jack movement." },
            { icon: "𓇼", text: "Live performances that feel like a rollercoaster of sound." },
            { icon: "𓇼", text: "Unpredictable. Unstoppable. Unforgettable energy." }
        ]
    }
];

let currentBannerIndex = 0;
const bannerElement = document.getElementById('rotatingBanner');
const titleEl = document.getElementById('bannerTitle');
const textEl = document.getElementById('bannerText');
const highlightsEl = document.getElementById('bannerHighlights');

function smoothTransitionOut() {
    bannerElement.classList.add('banner-fade-out');
    titleEl.classList.add('banner-fade-out');
    textEl.classList.add('banner-fade-out');
    highlightsEl.classList.add('banner-fade-out');
}

function smoothTransitionIn() {
    bannerElement.classList.remove('banner-fade-out');
    titleEl.classList.remove('banner-fade-out');
    textEl.classList.remove('banner-fade-out');
    highlightsEl.classList.remove('banner-fade-out');

    bannerElement.classList.add('banner-fade-in');
    titleEl.classList.add('banner-fade-in');
    textEl.classList.add('banner-fade-in');
    highlightsEl.classList.add('banner-fade-in');

    setTimeout(() => {
        bannerElement.classList.remove('banner-fade-in');
        titleEl.classList.remove('banner-fade-in');
        textEl.classList.remove('banner-fade-in');
        highlightsEl.classList.remove('banner-fade-in');
    }, 800);
}

function updateBannerText(index) {
    const data = bannerData[index];

    titleEl.innerHTML = data.title;
    textEl.innerHTML = data.text;

    highlightsEl.innerHTML = '';
    data.highlights.forEach(h => {
        const item = document.createElement('div');
        item.classList.add('highlight-item');
        item.innerHTML = `
            <span class="highlight-icon">${h.icon}</span>
            <span class="highlight-text">${h.text}</span>
        `;
        highlightsEl.appendChild(item);
    });
}

function rotateBanner() {
    smoothTransitionOut();
    setTimeout(() => {
        currentBannerIndex = (currentBannerIndex + 1) % bannerImages.length;
        bannerElement.src = bannerImages[currentBannerIndex];
        updateBannerText(currentBannerIndex);
        smoothTransitionIn();
    }, 600);
}

updateBannerText(currentBannerIndex);
setInterval(rotateBanner, 7000);
</script>
@endpush
