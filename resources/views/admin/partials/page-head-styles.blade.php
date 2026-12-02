@once
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&display=swap">
<style>
    /* Header datar & pola kartu form terpadu untuk Area Admin */
    .a-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.1rem 2rem;
        padding: .15rem 0 1.35rem;
        border-bottom: 1px solid #DCE7E5;
    }
    .a-head--spaced { margin-bottom: 1.5rem; }
    .a-head-main { min-width: 0; flex: 1 1 24rem; }

    .a-eyebrow {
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
    .a-eyebrow i {
        display: inline-block;
        width: 16px;
        height: 3px;
        border-radius: 99px;
        background: linear-gradient(90deg, #0F5C59 0%, #E8BF52 100%);
    }
    .a-eyebrow-sep { color: #8AA3A2; font-weight: 600; }
    .a-eyebrow time {
        font-size: .8125rem;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
        color: #5C7776;
    }

    .a-head-title {
        margin: 0 !important;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif !important;
        font-size: clamp(1.55rem, 2.4vw, 2rem) !important;
        font-weight: 800 !important;
        line-height: 1.12 !important;
        letter-spacing: -.025em !important;
        color: #0B2624 !important;
    }
    .a-head-desc {
        margin: .4rem 0 0 !important;
        max-width: 62ch;
        font-size: .925rem !important;
        line-height: 1.55 !important;
        color: #5C7776 !important;
    }

    .a-head-acts {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .6rem;
        flex-shrink: 0;
    }
    .admin-content .a-hbtn {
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
        box-shadow: none;
        transition: transform .25s cubic-bezier(.22, 1, .36, 1), background-color .2s ease, border-color .2s ease, color .2s ease, box-shadow .25s ease;
    }
    .admin-content .a-hbtn svg { width: 1rem; height: 1rem; flex: none; transition: transform .35s cubic-bezier(.22, 1, .36, 1); }
    .admin-content .a-hbtn:hover {
        color: #0F5C59;
        background: #EEF7F6;
        border-color: #16827D;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px -10px rgba(15, 92, 89, .22);
    }
    .admin-content .a-hbtn--primary {
        border-color: transparent;
        background: linear-gradient(135deg, #16827D, #0F5C59);
        color: #fff;
        box-shadow: 0 10px 20px -12px rgba(15, 92, 89, .75);
    }
    .admin-content .a-hbtn--primary:hover {
        color: #fff;
        background: linear-gradient(135deg, #16827D, #0A4744);
        border-color: transparent;
        box-shadow: 0 14px 24px -12px rgba(15, 92, 89, .85);
    }
    .admin-content .a-hbtn--primary[data-add]:hover svg { transform: rotate(90deg); }
    .admin-content .a-hbtn:focus-visible {
        outline: 2px solid #16827D;
        outline-offset: 2px;
    }

    /* Kartu form standar Admin */
    .a-form-wrap {
        max-width: 48rem;
        margin-inline: auto;
        display: grid;
        gap: 1.5rem;
    }
    .a-form-card {
        background: #fff;
        border: 1px solid #DCE7E5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 1px 2px rgba(15, 92, 89, .05), 0 12px 30px -16px rgba(15, 92, 89, .20);
    }
    .a-form-card-head {
        padding: 1.25rem 1.6rem;
        border-bottom: 1px solid #E8F0EF;
        background: linear-gradient(180deg, #fff, #F8FBFA);
    }
    .a-form-card-head h2 {
        margin: 0;
        font-family: 'Bricolage Grotesque', 'Manrope', ui-sans-serif, system-ui, sans-serif;
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: -.015em;
        color: #0B2624;
    }
    .a-form-card-head p {
        margin: .2rem 0 0;
        font-size: .825rem;
        color: #5C7776;
    }
    .a-form-body {
        padding: 1.5rem 1.6rem;
        display: grid;
        gap: 1.2rem;
    }
    .a-label {
        display: block;
        margin-bottom: .45rem;
        font-size: .8125rem;
        font-weight: 700;
        color: #183B38;
    }
    .admin-content .a-ctl {
        display: block;
        width: 100%;
        min-height: 2.9rem;
        padding: .65rem .95rem;
        border: 1px solid #C7D8D6;
        border-radius: 12px;
        background: #fff;
        color: #0B2624;
        font-size: .9rem;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }
    .admin-content .a-ctl:hover:not(:focus) { border-color: #9EC4BF; }
    .admin-content .a-ctl:focus {
        border-color: #16827D;
        box-shadow: 0 0 0 4px rgba(22, 130, 125, .14);
    }
    .a-hint {
        margin-top: .35rem;
        font-size: .78rem;
        color: #5C7776;
    }
    .a-err {
        margin-top: .35rem;
        font-size: .78rem;
        font-weight: 600;
        color: #B42318;
    }
    .a-note {
        display: flex;
        align-items: flex-start;
        gap: .75rem;
        padding: .95rem 1.1rem;
        border-radius: 14px;
        border: 1px solid #EBD3A0;
        background: #FBEFD5;
        color: #7A4E08;
        font-size: .825rem;
        line-height: 1.55;
    }
    .a-note svg { width: 1.15rem; height: 1.15rem; flex: none; margin-top: .1rem; }
    .a-note--info {
        border-color: #B3D9D4;
        background: #EEF7F6;
        color: #0F5C59;
    }
    .a-form-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: .65rem;
        padding: 1rem 1.6rem;
        border-top: 1px solid #E8F0EF;
        background: #FBFDFC;
    }

    @media (max-width: 640px) {
        .a-head { padding-bottom: 1.1rem; }
        .a-head-acts { width: 100%; }
        .admin-content .a-hbtn { flex: 1 1 auto; }
        .a-form-card-head, .a-form-body, .a-form-foot { padding-left: 1.15rem; padding-right: 1.15rem; }
    }
    @media (prefers-reduced-motion: reduce) {
        .admin-content .a-hbtn, .admin-content .a-hbtn svg, .admin-content .a-ctl { transition: none !important; }
    }
</style>
@endonce
