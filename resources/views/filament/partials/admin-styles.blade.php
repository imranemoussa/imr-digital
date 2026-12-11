@once
<style>
    .imr-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; }
    .imr-kpi { position: relative; display: flex; flex-direction: column; gap: 4px; padding: 20px; border-radius: 12px; background: #fff; box-shadow: 0 1px 2px rgba(15,23,41,.06); outline: 1px solid rgba(15,23,41,.06); }
    .dark .imr-kpi { background: rgb(255 255 255 / .04); outline-color: rgb(255 255 255 / .08); }
    .imr-kpi__label { font-size: 13px; font-weight: 500; color: rgb(107 118 137); }
    .imr-kpi__value { font-size: 28px; font-weight: 700; letter-spacing: -.02em; line-height: 1.2; }
    .imr-kpi__hint { font-size: 12.5px; color: rgb(107 118 137); }
    .imr-progress { display: block; height: 6px; margin-top: 8px; border-radius: 6px; background: rgb(15 23 41 / .07); overflow: hidden; }
    .imr-progress i { display: block; height: 100%; border-radius: inherit; background: #2a9d6f; }
    .is-ok { color: #1f8a5e; } .is-warn { color: #c2770c; } .is-danger { color: #d1344b; }

    .imr-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
    .imr-grid--3 { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
    @media (max-width: 1100px) { .imr-kpis, .imr-grid, .imr-grid--3 { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 720px) { .imr-kpis, .imr-grid, .imr-grid--3 { grid-template-columns: 1fr; } }

    .imr-list { display: grid; }
    .imr-list li { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-top: 1px solid rgb(15 23 41 / .06); font-size: 14px; }
    .dark .imr-list li { border-top-color: rgb(255 255 255 / .06); }
    .imr-list li:first-child { border-top: 0; padding-top: 0; }
    .imr-list--compact li { padding: 7px 0; font-size: 13px; }
    .imr-list__label { display: inline-flex; align-items: center; gap: 8px; font-weight: 500; }
    .imr-list__value { margin-left: auto; text-align: right; color: rgb(107 118 137); }
    .imr-dot { width: 9px; height: 9px; border-radius: 50%; flex-shrink: 0; }
    .imr-dot.is-ok { background: #2a9d6f; box-shadow: 0 0 0 3px rgb(42 157 111 / .18); }
    .imr-dot.is-warn { background: #f59e0b; box-shadow: 0 0 0 3px rgb(245 158 11 / .2); }
    .imr-swatch { display: inline-block; width: 10px; height: 10px; border-radius: 3px; }
    .imr-mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .92em; }
    .imr-muted { color: rgb(107 118 137); font-size: 14px; }
    .imr-small { font-size: 12.5px; margin-top: 8px; }
    .imr-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }

    .imr-card { padding: 18px; border-radius: 12px; outline: 1px solid rgb(15 23 41 / .08); display: flex; flex-direction: column; gap: 10px; }
    .dark .imr-card { outline-color: rgb(255 255 255 / .08); }
    .imr-card__head { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .imr-card .imr-actions { margin-top: auto; padding-top: 6px; }
    .imr-mono-list { font-family: ui-monospace, monospace; font-size: 12px; display: grid; gap: 4px; color: #c2770c; }

    .imr-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    .imr-table th { text-align: left; font-weight: 600; font-size: 12.5px; color: rgb(107 118 137); padding: 0 12px 10px 0; }
    .imr-table td { padding: 10px 12px 10px 0; border-top: 1px solid rgb(15 23 41 / .06); }
    .dark .imr-table td { border-top-color: rgb(255 255 255 / .06); }
    .imr-table__actions { text-align: right; white-space: nowrap; }
    .imr-table__actions > * { display: inline-flex; }

    .imr-log { max-height: 420px; overflow: auto; padding: 16px; border-radius: 10px; background: #0f1729; color: #c9d4e5; font-size: 12px; line-height: 1.55; white-space: pre-wrap; word-break: break-all; }

    .imr-banner { display: flex; align-items: center; gap: 14px; padding: 14px 18px; border-radius: 12px; font-size: 14px; }
    .imr-banner > div { flex: 1; }
    .imr-banner--warning { background: rgb(254 243 199); color: rgb(120 53 15); }
    .imr-banner__icon { width: 24px; height: 24px; flex-shrink: 0; }

    .imr-welcome { position: relative; overflow: hidden; display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 26px 28px; border-radius: 16px; background: #0f1729; color: #fff; }
    .imr-welcome::after { content: ""; position: absolute; right: -80px; top: -120px; width: 320px; height: 320px; border-radius: 50%; background: radial-gradient(circle, rgb(61 190 134 / .35), transparent 70%); }
    .imr-welcome h2 { font-size: 20px; font-weight: 600; letter-spacing: -.01em; }
    .imr-welcome p { margin-top: 4px; color: rgb(201 212 229); font-size: 14px; }
    .imr-welcome__links { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 8px; }
    .imr-welcome__links a { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 999px; background: rgb(255 255 255 / .08); color: #fff; font-size: 13px; font-weight: 500; transition: background .2s; }
    .imr-welcome__links a:hover { background: rgb(255 255 255 / .16); }
    .imr-welcome__links svg { width: 16px; height: 16px; }
    .imr-welcome__links b { padding: 1px 7px; border-radius: 999px; background: #f59e0b; color: #0f1729; font-size: 11px; }
</style>
@endonce
