<style>
    .profile-page { --sp-line:#D3E0DF; --sp-ink:#0B2624; --sp-muted:#56706E; --sp-teal:#0F5C59; --sp-teal-bright:#16827D; --sp-focus:0 0 0 4px rgba(22,130,125,.12); max-width:1100px; margin-inline:auto; }
    .profile-page [data-reveal] { animation:profile-rise .55s cubic-bezier(.22,1,.36,1) both; animation-delay:calc(var(--i,0) * 80ms); }
    @keyframes profile-rise { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
    .sp-hero { position:relative; isolation:isolate; overflow:hidden; border:1px solid rgba(255,255,255,.12); border-radius:20px; padding:1.5rem; color:#fff; background:linear-gradient(135deg,#052F2D 0%,#0A4744 55%,#0F5C59 100%); box-shadow:0 18px 40px -22px rgba(5,47,45,.55); }
    .sp-hero::before { content:''; position:absolute; z-index:-1; inset:0; pointer-events:none; background:linear-gradient(90deg,transparent,rgba(232,191,82,.6),transparent) top/100% 1px no-repeat,radial-gradient(60% 120% at 100% 0%,rgba(232,191,82,.2),transparent 60%),radial-gradient(50% 100% at 0% 100%,rgba(22,130,125,.45),transparent 65%); }
    .sp-hero::after { content:''; position:absolute; z-index:-1; inset:0; pointer-events:none; opacity:.07; background-image:linear-gradient(rgba(255,255,255,.8) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.8) 1px,transparent 1px); background-size:48px 48px; -webkit-mask-image:linear-gradient(100deg,transparent 20%,#000 100%); mask-image:linear-gradient(100deg,transparent 20%,#000 100%); }
    .sp-avatar { position:relative; display:flex; width:6.25rem; height:6.25rem; flex:none; align-items:center; justify-content:center; overflow:hidden; border:3px solid #fff; border-radius:50%; color:#fff; background:linear-gradient(135deg,#16827D,#0B4744); box-shadow:0 0 0 3px rgba(243,215,117,.75),0 8px 22px rgba(0,0,0,.2); font-size:2rem; font-weight:800; }
    .sp-avatar img { width:100%; height:100%; object-fit:cover; }
    .sp-camera { position:absolute; right:-.15rem; bottom:-.1rem; display:flex; width:2.1rem; height:2.1rem; align-items:center; justify-content:center; border:2px solid #fff; border-radius:50%; color:#052F2D; background:#F3D775; cursor:pointer; }
    .sp-chip { display:inline-flex; min-height:29px; align-items:center; border:1px solid rgba(255,255,255,.25); border-radius:999px; padding:.25rem .7rem; color:#fff; background:rgba(255,255,255,.1); font-size:.75rem; font-weight:750; }
    .sp-chip-gold { border-color:rgba(232,191,82,.4); color:#F3D775; background:rgba(232,191,82,.16); }
    .sp-card { overflow:hidden; border:1px solid var(--sp-line); border-radius:20px; background:#fff; box-shadow:0 1px 2px rgba(15,92,89,.04),0 12px 30px -18px rgba(15,92,89,.22); }
    .sp-card-head { border-bottom:1px solid #E8F0EF; padding:1.25rem 1.4rem; }
    .sp-card-body { padding:1.25rem 1.4rem; }
    .sp-input { width:100%; min-height:46px; border:1px solid var(--sp-line); border-radius:12px; padding:.7rem .85rem; color:var(--sp-ink); background:#fff; }
    .sp-input:focus { border-color:#16827D; outline:none; box-shadow:var(--sp-focus); }
    .sp-input[readonly] { color:#526967; background:#F3F7F7; }
    .sp-invalid { border-color:#DC6B6B !important; }
    .sp-error-summary { border:1px solid #F1DCA6; border-radius:12px; padding:.8rem 1rem; color:#744B0B; background:#FFF8E8; font-size:.85rem; }
    .sp-meter { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:.35rem; }
    .sp-meter span { height:6px; border-radius:999px; background:#DCE7E5; transition:background-color .18s ease; }
    .sp-requirement { color:#687D7B; }
    .sp-requirement.is-met { color:#08766E; }
    .sp-requirement.is-met::before { content:'✓ '; font-weight:900; }
    .sp-toggle { display:flex; min-width:42px; align-items:center; justify-content:center; border-radius:9px; color:#55706D; }
    .sp-toggle:focus-visible,.sp-camera:focus-visible,.sp-button:focus-visible,.sp-picker:focus-visible { outline:3px solid #16827D; outline-offset:3px; box-shadow:var(--sp-focus); }
    @media(max-width:639px) { .sp-hero { padding:1.15rem; } .sp-card-head,.sp-card-body { padding:1rem; } .sp-button { width:100%; } }
    @media(prefers-reduced-motion:reduce) { .profile-page [data-reveal],.sp-meter span { animation:none !important; transition:none !important; } }
</style>
