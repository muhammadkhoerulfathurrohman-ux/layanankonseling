/* Kartu statistik bersama Dashboard dan Rekap */
.stat-card {
    display: block; padding: 1.4rem 1.4rem 1.25rem; overflow: hidden; isolation: isolate;
    transition: transform .45s var(--ease-out, cubic-bezier(.22, 1, .36, 1)), box-shadow .45s var(--ease-out, cubic-bezier(.22, 1, .36, 1)), border-color .3s ease;
}
.stat-card::before {
    content: ''; position: absolute; inset: 0; z-index: -1; pointer-events: none;
    background: radial-gradient(240px circle at var(--mx, 85%) var(--my, 0%), rgba(22,130,125,.13), transparent 70%);
    opacity: 0; transition: opacity .35s ease;
}
.stat-card::after {
    content: ''; position: absolute; left: 0; right: 0; top: 0; height: 3px; z-index: 1;
    background: linear-gradient(90deg, var(--teal-700, #16827D), var(--amber, #E8BF52));
    transform: scaleX(0); transform-origin: left; transition: transform .6s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
}
.stat-card:hover, .stat-card:focus-visible {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover, 0 2px 4px rgba(15,92,89,.06), 0 26px 44px -20px rgba(15,92,89,.38));
    border-color: var(--line-strong, #B3D9D4);
}
.stat-card:hover::before, .stat-card:focus-visible::before { opacity: 1; }
.stat-card:hover::after, .stat-card:focus-visible::after { transform: scaleX(1); }
.stat-card:focus-visible { outline: 3px solid #D99A2B; outline-offset: 3px; }
.stat-label { font-size: .875rem; font-weight: 600; color: var(--muted, #56706E); }
.stat-icon {
    display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center;
    border-radius: 12px; background: var(--teal-50, #EEF7F6); color: var(--teal-900, #0F5C59);
    transition: background-color .35s ease, color .35s ease, transform .5s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
}
.stat-card:hover .stat-icon { background: var(--teal-900, #0F5C59); color: #fff; transform: rotate(-8deg) scale(1.08); }
.stat-card .stat-icon--featured { background: linear-gradient(135deg, #0F5C59, #16827D); color: #fff; }
.stat-card:hover .stat-icon--featured { background: linear-gradient(135deg, #0F5C59, #16827D); }
.stat-value {
    margin-top: 1rem; font-size: 2.5rem; line-height: 1; font-weight: 800; color: var(--ink, #0E3B38);
    letter-spacing: -.04em; font-variant-numeric: tabular-nums;
}
.stat-caption { margin-top: .4rem; font-size: .875rem; color: var(--muted, #56706E); }
.stat-mark {
    position: absolute; right: -14px; bottom: -18px; z-index: -1; color: var(--teal-700, #16827D); opacity: .05;
    transition: transform .7s var(--ease-out, cubic-bezier(.22, 1, .36, 1)), opacity .4s ease;
}
.stat-card:hover .stat-mark { transform: translate(-6px,-6px) rotate(-6deg) scale(1.06); opacity: .09; }
.stat-foot {
    margin-top: 1rem; padding-top: .85rem; border-top: 1px dashed var(--line, #DCE7E5);
    display: flex; align-items: center; justify-content: space-between; gap: .5rem;
}
.stat-card .chip { display: inline-flex; align-items: center; gap: .3rem; border-radius: 999px; padding: .2rem .6rem; font-size: .75rem; font-weight: 600; }
.stat-card .chip--up { background: #DFF2EF; color: #0F6B66; }
.stat-card .chip--down { background: #FBEFD5; color: var(--amber-ink, #94600D); }
.stat-card .chip--flat { background: #EEF2F1; color: #4A6665; }
.stat-go {
    display: inline-flex; align-items: center; gap: .2rem; font-size: .75rem; font-weight: 600; color: var(--teal-700, #16827D);
    opacity: 0; transform: translateX(-6px); transition: opacity .3s ease, transform .4s var(--ease-out, cubic-bezier(.22, 1, .36, 1));
}
.stat-card:hover .stat-go, .stat-card:focus-visible .stat-go { opacity: 1; transform: none; }
@media (prefers-reduced-motion: reduce) {
    .stat-card, .stat-card::before, .stat-card::after, .stat-card .stat-icon, .stat-card .stat-mark, .stat-card .stat-go { animation: none !important; transition-duration: .01ms !important; }
}
