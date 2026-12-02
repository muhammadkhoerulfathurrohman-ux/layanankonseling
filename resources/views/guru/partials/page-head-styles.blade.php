@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
<style>
    /* Header datar terpadu untuk halaman kerja Guru BK (Perencanaan, Jurnal, Rekap, Laporan) */
    .g-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.1rem 2rem;
        padding: .25rem 0 1.35rem;
        border-bottom: 1px solid #DCE7E5;
    }
    .g-head--spaced { margin-bottom: 1.5rem; }
    .g-head-main { min-width: 0; flex: 1 1 24rem; }

    .g-eyebrow {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .45rem;
        margin-bottom: .5rem;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #0F5C59;
    }
    .g-eyebrow i {
        display: inline-block;
        width: 16px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, #0F5C59 0%, #E8BF52 100%);
    }
    .g-eyebrow-sep {
        color: #8AA3A2;
        font-weight: 600;
    }
    .g-eyebrow time {
        font-size: .8125rem;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
        color: #5C7776;
    }

    .g-head-title {
        margin: 0 !important;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif !important;
        font-size: clamp(1.6rem, 2.5vw, 2.05rem) !important;
        font-weight: 800 !important;
        line-height: 1.12 !important;
        letter-spacing: -.025em !important;
        color: #0B2624 !important;
    }
    .g-head-desc {
        margin: .45rem 0 0 !important;
        max-width: 60ch;
        font-size: .925rem !important;
        line-height: 1.55 !important;
        color: #5C7776 !important;
    }

    .g-chips {
        display: flex;
        flex-wrap: wrap;
        gap: .45rem;
        margin-top: .9rem;
    }
    .g-chip {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .3rem .8rem;
        border: 1px solid #DCE7E5;
        border-radius: 999px;
        background: #fff;
        color: #5C7776;
        font-size: .8rem;
        line-height: 1.3;
    }
    .g-chip b {
        color: #0B2624;
        font-weight: 700;
    }

    .g-head-acts {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .6rem;
        flex-shrink: 0;
    }
    .g-hbtn {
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
        cursor: pointer;
        transition: transform .25s cubic-bezier(.22, 1, .36, 1), background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .25s ease;
    }
    .g-hbtn svg { width: 1rem; height: 1rem; flex: none; }
    .g-hbtn:hover {
        color: #0F5C59;
        background: #EEF7F6;
        border-color: #16827D;
        transform: translateY(-1px);
    }
    .g-hbtn--primary {
        border-color: transparent;
        background: linear-gradient(135deg, #16827D, #0F5C59);
        color: #fff;
        box-shadow: 0 10px 20px -12px rgba(15, 92, 89, .75);
    }
    .g-hbtn--primary:hover {
        color: #fff;
        background: linear-gradient(135deg, #16827D, #0A4744);
        border-color: transparent;
        box-shadow: 0 14px 24px -12px rgba(15, 92, 89, .85);
    }
    .g-hbtn:focus-visible {
        outline: 2px solid #16827D;
        outline-offset: 2px;
    }

    @media (max-width: 640px) {
        .g-head { padding-bottom: 1.1rem; }
        .g-head-acts { width: 100%; }
        .g-hbtn { flex: 1 1 auto; }
    }
    @media (prefers-reduced-motion: reduce) {
        .g-hbtn { transition: none !important; }
    }
    @media print {
        .g-head { border-bottom-color: #999; }
        .g-chip { border-color: #999; }
    }
</style>
@endonce
