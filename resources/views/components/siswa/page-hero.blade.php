@props(['eyebrow' => 'PORTAL SISWA', 'title', 'subtitle', 'backUrl' => route('siswa.dashboard'), 'backLabel' => 'Kembali ke Dashboard'])
@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
<style>
    .s-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.1rem 2rem;
        padding: .15rem 0 1.35rem;
        border-bottom: 1px solid #DCE7E5;
    }
    .s-head-main { min-width: 0; flex: 1 1 22rem; }
    .s-eyebrow {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .45rem;
        margin-bottom: .45rem;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #0F5C59;
    }
    .s-eyebrow i {
        display: inline-block;
        width: 16px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, #0F5C59 0%, #E8BF52 100%);
    }
    .s-eyebrow-sep { color: #8AA3A2; font-weight: 600; }
    .s-eyebrow time {
        font-size: .8125rem;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
        color: #5C7776;
    }
    .s-head-title {
        margin: 0 !important;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif !important;
        font-size: clamp(1.55rem, 2.5vw, 2.05rem) !important;
        font-weight: 800 !important;
        line-height: 1.12 !important;
        letter-spacing: -.025em !important;
        color: #0B2624 !important;
    }
    .s-head-desc {
        margin: .4rem 0 0 !important;
        max-width: 60ch;
        font-size: .925rem !important;
        line-height: 1.55 !important;
        color: #5C7776 !important;
    }
    .s-head-side {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-shrink: 0;
    }
    .s-head-summary {
        display: flex;
        flex-wrap: wrap;
        gap: .6rem;
        flex-shrink: 0;
    }
    .s-hbtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        min-height: 2.65rem;
        padding: 0 1.1rem;
        border: 1px solid #C7D8D6;
        border-radius: 11px;
        background: #fff;
        color: #364F4E;
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform .25s cubic-bezier(.22, 1, .36, 1), background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .25s ease;
    }
    .s-hbtn svg { width: 1rem; height: 1rem; flex: none; }
    .s-hbtn:hover {
        color: #0F5C59;
        background: #EEF7F6;
        border-color: #16827D;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px -10px rgba(15, 92, 89, .22);
    }
    .s-hbtn:focus-visible {
        outline: 2px solid #16827D;
        outline-offset: 2px;
    }
    .student-portal-list [data-reveal] {
        animation: student-portal-rise .55s cubic-bezier(.22, 1, .36, 1) both;
        animation-delay: calc(var(--i, 0) * 70ms);
    }
    @keyframes student-portal-rise {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: none; }
    }
    @media (max-width: 639px) {
        .s-head { padding-bottom: 1.1rem; }
        .s-head-side, .s-head-summary { width: 100%; justify-content: flex-start; }
        .s-hbtn { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) {
        .student-portal-list [data-reveal], .s-hbtn { animation: none !important; transition: none !important; }
    }
</style>
@endonce

<header class="s-head" data-reveal>
    <div class="s-head-main">
        <span class="s-eyebrow"><i></i> {{ $eyebrow }} <span class="s-eyebrow-sep">&bull;</span> <time>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</time></span>
        <h2 class="s-head-title">{{ $title }}</h2>
        <p class="s-head-desc">{{ $subtitle }}</p>
    </div>
    <div class="s-head-side">
        @if(isset($summary))
            <div class="s-head-summary">{{ $summary }}</div>
        @endif
        @if($backUrl)
            <a href="{{ $backUrl }}" class="s-hbtn">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                {{ $backLabel }}
            </a>
        @endif
    </div>
</header>
