/*!
 * Dessins au trait « slow » (convoyeur), « drawer » (meuble à tiroirs),
 * « basket » (panier) et « query » (point d'interrogation).
 * Extrait de @lucasmarkes/hairline 0.5.1, https://github.com/lucasmarkes/hairline
 * Seuls le socle et ces quatre figures sont repris.
 *
 * MIT License
 *
 * Copyright (c) 2026 Lucas Marques
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 */
// src/core/styles.ts
var LIGHT = { plate: "#ffffff", hi: "#232327", edge: "#a4a4ac", mid: "#c3c3c9", lo: "#e0e0e4" };
var DARK = { plate: "#08090a", hi: "#d0d6e0", edge: "#5b5d64", mid: "#3e3e44", lo: "#29292d" };
var KEYS = ["plate", "hi", "edge", "mid", "lo"];
var vars = (p) => KEYS.map((k) => `--hl-${k}:var(--hairline-${k},${p[k]});`).join("");
var EASE = "cubic-bezier(0.5,0,0.1,1)";
var SVG = ":where([data-hairline]>svg)";
function css(lightDark) {
  const both = Object.fromEntries(KEYS.map((k) => [k, `light-dark(${LIGHT[k]},${DARK[k]})`]));
  return [
    // the box, and the palette: light unless something below says otherwise
    `:where([data-hairline]){display:block;position:relative;aspect-ratio:5/4;touch-action:pan-y;user-select:none;-webkit-user-select:none;--hl-sw:var(--hairline-stroke,0.9);${vars(LIGHT)}}`,
    // the page's color-scheme
    lightDark ? `:where([data-hairline]){${vars(both)}}` : "",
    // an ancestor that says dark
    `:where(.dark,[data-theme="dark"]) :where([data-hairline]){${vars(DARK)}}`,
    // the figure's own theme option
    `:where([data-hairline][data-hairline-theme="light"]){${vars(LIGHT)}}`,
    `:where([data-hairline][data-hairline-theme="dark"]){${vars(DARK)}}`,
    `:where([data-hairline]:focus-visible){outline:1.5px solid var(--hl-hi);outline-offset:2px}`,
    `${SVG}{position:absolute;inset:0;width:100%;height:100%;display:block}`,
    // Riffle's live region: read, not seen
    `:where([data-hairline]>[data-hairline-live]){position:absolute;width:1px;height:1px;margin:-1px;padding:0;border:0;overflow:hidden;clip-path:inset(50%);white-space:nowrap}`,
    // the drawing: plates are filled with the plate colour and painted back to front
    `${SVG} :where(path,polygon,ellipse,line){fill:var(--hl-plate);stroke:var(--hl-mid);stroke-width:var(--hl-sw);vector-effect:non-scaling-stroke;stroke-linejoin:round;stroke-linecap:round;transition:stroke 260ms ${EASE}}`,
    `${SVG} :where(.nf){fill:none}`,
    `${SVG} :where(.fo){stroke:none}`,
    `${SVG} :where(.sil){stroke:var(--hl-edge)}`,
    `${SVG} :where(.hi){stroke:var(--hl-hi)}`,
    `${SVG} :where(.lo){stroke:var(--hl-lo)}`,
    `${SVG} :where(.dash){stroke-dasharray:1 3}`,
    `${SVG} :where(.dot){stroke:none;fill:var(--hl-hi);transition:fill 260ms ${EASE}}`,
    `${SVG} :where(.dot.m){fill:var(--hl-edge)}`,
    `${SVG} :where(.dot.off){fill:var(--hl-lo)}`,
    `${SVG} :where(.ghost path){fill:none;stroke:var(--hl-mid)}`
  ].join("");
}
var done = /* @__PURE__ */ new WeakSet();
function inject(root) {
  if (done.has(root)) return;
  done.add(root);
  const doc = root.nodeType === 9 ? root : root.ownerDocument;
  const win = doc.defaultView;
  const text = css(!!win?.CSS?.supports?.("color", "light-dark(#000,#fff)"));
  if (win && "adoptedStyleSheets" in root) {
    try {
      const sheet = new win.CSSStyleSheet();
      sheet.replaceSync(text);
      root.adoptedStyleSheets = [...root.adoptedStyleSheets, sheet];
      return;
    } catch {
    }
  }
  const style = doc.createElement("style");
  style.setAttribute("data-hairline-style", "");
  style.textContent = text;
  (root.nodeType === 9 ? doc.head ?? doc.documentElement : root).appendChild(style);
}

// src/core/iso.ts
var clamp = (v, a, b) => Math.max(a, Math.min(b, v));
var lerp = (a, b, t) => a + (b - a) * t;
var rad = (d) => d * Math.PI / 180;
var r2 = (n) => Math.round(n * 100) / 100;
var poly = (pts) => "M" + pts.map((p) => r2(p[0]) + " " + r2(p[1])).join("L") + "Z";
var seg = (a, b) => `M${r2(a[0])} ${r2(a[1])}L${r2(b[0])} ${r2(b[1])}`;
var open = (pts) => pts.length < 2 ? "" : "M" + pts.map((p) => r2(p[0]) + " " + r2(p[1])).join("L");
var Cam = (azDeg, k, S9) => ({ az: rad(azDeg), k, S: S9, ox: 0, oy: 0 });
function proj(C) {
  const c = Math.cos(C.az), s = Math.sin(C.az), zf = Math.sqrt(1 - C.k * C.k);
  return (x, y, z) => {
    const X = x * c - y * s, Y = x * s + y * c;
    return [C.ox + C.S * X, C.oy + C.S * (Y * C.k - z * zf)];
  };
}
function unproj(C, sx, sy, z) {
  const c = Math.cos(C.az), s = Math.sin(C.az), zf = Math.sqrt(1 - C.k * C.k);
  const X = (sx - C.ox) / C.S, Y = ((sy - C.oy) / C.S + z * zf) / C.k;
  return [X * c + Y * s, -X * s + Y * c];
}
function fit(C, pts, cx, cy) {
  C.ox = 0;
  C.oy = 0;
  const P = proj(C);
  let a = 1e9, b = -1e9, c = 1e9, d = -1e9;
  for (const p of pts) {
    const q = P(p[0], p[1], p[2]);
    a = Math.min(a, q[0]);
    b = Math.max(b, q[0]);
    c = Math.min(c, q[1]);
    d = Math.max(d, q[1]);
  }
  C.ox = cx - (a + b) / 2;
  C.oy = cy - (c + d) / 2;
}
function rrect(u0, v0, u1, v1, r, n = 4) {
  r = Math.max(0, Math.min(r, (u1 - u0) / 2, (v1 - v0) / 2));
  const out = [];
  for (const [cu, cv, a0] of [[u1 - r, v1 - r, 0], [u0 + r, v1 - r, 90], [u0 + r, v0 + r, 180], [u1 - r, v0 + r, 270]])
    for (let k = 0; k <= n; k++) {
      const a = rad(a0 + 90 * k / n), ca = Math.cos(a), sa = Math.sin(a);
      out.push({ u: cu + r * ca, v: cv + r * sa, nu: ca, nv: sa });
    }
  return out;
}
function circ(R9, n = 96) {
  const out = [];
  for (let k = 0; k < n; k++) {
    const a = k / n * Math.PI * 2, ca = Math.cos(a), sa = Math.sin(a);
    out.push({ u: R9 * ca, v: R9 * sa, nu: ca, nv: sa });
  }
  return out;
}
function hull(input) {
  const pts = input.slice().sort((a, b) => a[0] - b[0] || a[1] - b[1]);
  const x = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);
  const lo = [], up = [];
  for (const p of pts) {
    while (lo.length > 1 && x(lo[lo.length - 2], lo[lo.length - 1], p) <= 0) lo.pop();
    lo.push(p);
  }
  for (let i = pts.length - 1; i >= 0; i--) {
    const p = pts[i];
    while (up.length > 1 && x(up[up.length - 2], up[up.length - 1], p) <= 0) up.pop();
    up.push(p);
  }
  lo.pop();
  up.pop();
  return lo.concat(up);
}
var ringAt = (P, ring, z) => ring.map((q) => P(q.u, q.v, z));
var facing = (C) => {
  const s = Math.sin(C.az), c = Math.cos(C.az);
  return (q) => q.nu * s + q.nv * c >= -1e-6;
};
function run(ring, keep) {
  const n = ring.length;
  let s = -1;
  for (let i = 0; i < n; i++) if (keep(ring[i]) && !keep(ring[(i + n - 1) % n])) {
    s = i;
    break;
  }
  if (s < 0) return keep(ring[0]) ? ring.slice() : [];
  const out = [];
  for (let k = 0; k < n && keep(ring[(s + k) % n]); k++) out.push(ring[(s + k) % n]);
  return out;
}
function prism(P, front2, ring, inner3, z0, z1) {
  return {
    sil: poly(hull(ringAt(P, ring, z1).concat(ringAt(P, ring, z0)))),
    crease: inner3 ? open(ringAt(P, run(inner3, front2), z1)) : ""
  };
}
var rings = (x0, y0, x1, y1, r, b) => [
  rrect(x0, y0, x1, y1, r),
  rrect(x0 + b, y0 + b, x1 - b, y1 - b, Math.max(0.3, r - b))
];
function extremes(P, ring) {
  const pr = ring.map((q) => P(q.u, q.v, 0));
  let a = 0, b = 0, c = 0;
  pr.forEach((p, k) => {
    if (p[0] < pr[a][0]) a = k;
    if (p[0] > pr[b][0]) b = k;
    if (p[1] > pr[c][1]) c = k;
  });
  return [ring[a], ring[b], ring[c]];
}
function fillet(pts, rs, n = 4) {
  const m = pts.length, out = [];
  for (let i = 0; i < m; i++) {
    const a = pts[(i + m - 1) % m], p = pts[i], b = pts[(i + 1) % m];
    const la = Math.hypot(a[0] - p[0], a[1] - p[1]), lb = Math.hypot(b[0] - p[0], b[1] - p[1]);
    const t = Math.min(rs[i], la / 2, lb / 2);
    const p1 = [p[0] + (a[0] - p[0]) / la * t, p[1] + (a[1] - p[1]) / la * t];
    const p2 = [p[0] + (b[0] - p[0]) / lb * t, p[1] + (b[1] - p[1]) / lb * t];
    for (let k = 0; k <= n; k++) {
      const s = k / n, w = 1 - s;
      out.push([w * w * p1[0] + 2 * w * s * p[0] + s * s * p2[0], w * w * p1[1] + 2 * w * s * p[1] + s * s * p2[1]]);
    }
  }
  return out;
}
function ghost(P, front2, ring, z0, depth2) {
  const f = run(ring, front2), lowP = ringAt(P, f, z0 - depth2);
  return {
    d: open(lowP) + [f[0], f[f.length - 1]].map((q) => seg(P(q.u, q.v, z0), P(q.u, q.v, z0 - depth2))).join(""),
    y0: Math.min(...ringAt(P, f, z0).map((p) => p[1])),
    y1: Math.max(...lowP.map((p) => p[1])) + 2
  };
}

// src/core/motion.ts
var reduced = false;
var setReducedMotion = (on) => {
  reduced = on;
};
var reducedMotion = () => reduced;
function spring(x, o = {}) {
  return { x, v: 0, t: x, k: o.k ?? 100, c: o.c ?? 18, m: o.m ?? 1, eps: o.eps ?? 0.01 };
}
function stepS(sp, dt) {
  if (reduced) {
    sp.x = sp.t;
    sp.v = 0;
    return false;
  }
  const n = Math.max(1, Math.ceil(dt * 240)), h = dt / n;
  for (let i = 0; i < n; i++) {
    const a = (-sp.k * (sp.x - sp.t) - sp.c * sp.v) / sp.m;
    sp.v += a * h;
    sp.x += sp.v * h;
  }
  if (Math.abs(sp.x - sp.t) < sp.eps && Math.abs(sp.v) < sp.eps * 10) {
    sp.x = sp.t;
    sp.v = 0;
    return false;
  }
  return true;
}
function bezier(x1, y1, x2, y2) {
  const cx = 3 * x1, bx = 3 * (x2 - x1) - cx, ax2 = 1 - cx - bx;
  const cy = 3 * y1, by = 3 * (y2 - y1) - cy, ay = 1 - cy - by;
  const X = (u) => ((ax2 * u + bx) * u + cx) * u;
  const Y = (u) => ((ay * u + by) * u + cy) * u;
  const dX = (u) => (3 * ax2 * u + 2 * bx) * u + cx;
  return (t) => {
    if (t <= 0) return 0;
    if (t >= 1) return 1;
    let u = t;
    for (let i = 0; i < 8; i++) {
      const e = X(u) - t;
      if (Math.abs(e) < 1e-5) break;
      const d = dX(u);
      if (Math.abs(d) < 1e-6) break;
      u -= e / d;
    }
    if (!(u >= 0 && u <= 1) || Math.abs(X(u) - t) > 1e-4) {
      let lo = 0, hi = 1;
      u = t;
      for (let i = 0; i < 24; i++) {
        if (X(u) < t) lo = u;
        else hi = u;
        u = (lo + hi) / 2;
      }
    }
    return Y(u);
  };
}
var EASE_LIFT = bezier(0.32, 0.72, 0, 1);
var tween = (v, dur = 700) => ({ from: v, to: v, t0: -1e9, dur });
var tval = (tw, now) => {
  const p = clamp((now - tw.t0) / tw.dur, 0, 1);
  return tw.from + (tw.to - tw.from) * (reduced ? 1 : EASE_LIFT(p));
};
var tset = (tw, to, now, delay) => {
  if (tw.to === to) return;
  tw.from = tval(tw, now);
  tw.to = to;
  tw.t0 = now + delay;
};
var tdone = (tw, now) => reduced || now >= tw.t0 + tw.dur;

// src/core/stage.ts
var NS = "http://www.w3.org/2000/svg";
function mk(tag, attrs, parent) {
  const e = document.createElementNS(NS, tag);
  if (attrs) for (const k in attrs) e.setAttribute(k, String(attrs[k]));
  if (parent) parent.appendChild(e);
  return e;
}
function solid(parent) {
  const g = mk("g", {}, parent);
  return { g, sil: mk("path", { class: "sil" }, g), cr: mk("path", { class: "nf lo" }, g) };
}
var put = (el, s) => {
  el.sil.setAttribute("d", s.sil);
  el.cr.setAttribute("d", s.crease);
};
var flatDot = (parent, C, r, cls) => mk("ellipse", { rx: r2(r * C.S), ry: r2(r * C.S * C.k), class: cls }, parent);
var place = (el, q) => {
  el.setAttribute("cx", String(r2(q[0])));
  el.setAttribute("cy", String(r2(q[1])));
};
var fid = 0;
function fade(svg, y0, y1, a0 = 0.7) {
  const id = "hl-fd" + ++fid, defs = mk("defs", {}, svg);
  const lg = mk("linearGradient", { id: id + "g", gradientUnits: "userSpaceOnUse", x1: 0, y1: r2(y0), x2: 0, y2: r2(y1) }, defs);
  mk("stop", { offset: 0, "stop-color": "#fff", "stop-opacity": a0 }, lg);
  mk("stop", { offset: 1, "stop-color": "#fff", "stop-opacity": 0 }, lg);
  const m = mk("mask", { id, maskUnits: "userSpaceOnUse", x: 0, y: 0, width: 400, height: 320 }, defs);
  mk("rect", { x: 0, y: 0, width: 400, height: 320, fill: `url(#${id}g)` }, m);
  return `url(#${id})`;
}
function reflect(svg, parent, P, front2, ring, z0, depth2) {
  const r = ghost(P, front2, ring, z0, depth2);
  const gh = mk("g", { class: "ghost", mask: fade(svg, r.y0, r.y1) }, parent);
  mk("path", { d: r.d }, gh);
}
var boards = [];
var byStage = /* @__PURE__ */ new Map();
var raf = 0;
var last = 0;
var io = null;
var rm = null;
function frame() {
  const now = performance.now();
  const dt = Math.min(0.05, Math.max(0, (now - last) / 1e3));
  last = now;
  let any = false;
  for (const b of boards.slice()) if (b.vis && b.awake) {
    try {
      b.awake = !!b.tick(dt, now);
    } catch (err) {
      b.awake = false;
      setTimeout(() => {
        throw err;
      });
    }
    any = any || b.awake;
  }
  raf = any ? requestAnimationFrame(frame) : 0;
}
function wake(b) {
  b.awake = true;
  if (!raf) {
    last = performance.now();
    raf = requestAnimationFrame(frame);
  }
}
var onMotion = () => {
  setReducedMotion(!!rm?.matches);
  boards.forEach(wake);
};
function start() {
  if (io) return;
  io = new IntersectionObserver((es) => {
    for (const e of es) {
      const set = byStage.get(e.target);
      if (!set) continue;
      for (const b of set) {
        b.vis = e.isIntersecting;
        if (b.vis) wake(b);
      }
    }
  }, { rootMargin: "80px" });
  rm = matchMedia("(prefers-reduced-motion: reduce)");
  setReducedMotion(rm.matches);
  rm.addEventListener("change", onMotion);
}
function stop() {
  if (raf) cancelAnimationFrame(raf);
  raf = 0;
  io?.disconnect();
  io = null;
  rm?.removeEventListener("change", onMotion);
  rm = null;
}
function register(stage, tick) {
  start();
  const b = { stage, tick, vis: false, awake: true };
  boards.push(b);
  const peers = byStage.get(stage);
  if (peers) {
    for (const p of peers) b.vis = p.vis;
    peers.add(b);
    if (b.vis) wake(b);
  } else {
    byStage.set(stage, /* @__PURE__ */ new Set([b]));
    io.observe(stage);
  }
  tick(0, performance.now());
  let gone = false;
  return {
    wake: () => {
      if (!gone) wake(b);
    },
    unregister: () => {
      if (gone) return;
      gone = true;
      boards = boards.filter((x) => x !== b);
      const set = byStage.get(stage);
      if (set) {
        set.delete(b);
        if (!set.size) {
          byStage.delete(stage);
          io?.unobserve(stage);
        }
      }
      if (!boards.length) stop();
    }
  };
}
var handlers = /* @__PURE__ */ new WeakMap();
var touring = /* @__PURE__ */ new WeakMap();
function pointer(stage, on) {
  handlers.set(stage, on);
  let tm = 0;
  const pt = (e) => {
    const r = stage.getBoundingClientRect();
    return [(e.clientX - r.left) / r.width * 400, (e.clientY - r.top) / r.height * 320];
  };
  const move = (e) => {
    clearTimeout(tm);
    touring.get(stage)?.hold();
    on.move(pt(e), e);
  };
  const down = (e) => {
    clearTimeout(tm);
    touring.get(stage)?.hold();
    if (e.pointerType !== "mouse") stage.releasePointerCapture?.(e.pointerId);
    if (on.down) on.down(pt(e), e);
    else on.move(pt(e), e);
  };
  const leave = (e) => {
    clearTimeout(tm);
    tm = window.setTimeout(() => {
      on.leave(e);
      touring.get(stage)?.release();
    }, e.pointerType === "mouse" ? 0 : 1400);
  };
  stage.addEventListener("pointermove", move);
  stage.addEventListener("pointerdown", down);
  stage.addEventListener("pointerleave", leave);
  return () => {
    clearTimeout(tm);
    if (handlers.get(stage) === on) handlers.delete(stage);
    stage.removeEventListener("pointermove", move);
    stage.removeEventListener("pointerdown", down);
    stage.removeEventListener("pointerleave", leave);
  };
}
var LAP = [[128, 150], [200, 118], [272, 150], [200, 206], null];
var TRAVEL = 900;
var DWELL = 1200;
var REST = 1800;
var RESUME = 1200;
var STAGGER = 450;
var GHOST = { pointerType: "ghost" };
var started = 0;
function entry([x, y]) {
  const dx = x - 200, dy = y - 160;
  if (!dx && !dy) return [200, 320];
  const k = Math.min(dx ? (dx > 0 ? 200 : -200) / dx : Infinity, dy ? (dy > 0 ? 160 : -160) / dy : Infinity);
  return [200 + dx * k, 160 + dy * k];
}
function tour(stage, stops, onStop) {
  let i = 0;
  let wait = RESUME + STAGGER * (started++ % 4);
  let t = -1;
  let at2 = null;
  let origin = [200, 320];
  let hand = false, keys2 = stage.contains(stage.ownerDocument.activeElement);
  let gone = false;
  const leave = () => {
    at2 = null;
    t = -1;
    handlers.get(stage)?.leave(GHOST);
  };
  const tick = (dt) => {
    if (hand || keys2 || !stops.length) return false;
    if (reducedMotion()) {
      if (at2) leave();
      return false;
    }
    if (wait > 0) {
      wait -= dt * 1e3;
      return true;
    }
    const stop2 = stops[i];
    if (stop2 === null) {
      if (at2) leave();
      onStop?.(i);
      i = (i + 1) % stops.length;
      wait = REST;
      return true;
    }
    const h = handlers.get(stage);
    if (!h) return true;
    if (t < 0) {
      origin = at2 ?? entry(stop2);
      t = 0;
    }
    t = Math.min(TRAVEL, t + dt * 1e3);
    const k = EASE_LIFT(t / TRAVEL);
    at2 = [origin[0] + (stop2[0] - origin[0]) * k, origin[1] + (stop2[1] - origin[1]) * k];
    h.move(at2, GHOST);
    if (t < TRAVEL) return true;
    onStop?.(i);
    i = (i + 1) % stops.length;
    t = -1;
    wait = DWELL;
    return true;
  };
  const take = () => {
    at2 = null;
    t = -1;
  };
  const give = () => {
    if (hand || keys2) return;
    i = 0;
    t = -1;
    wait = RESUME;
    board.wake();
  };
  const me = {
    hold: () => {
      hand = true;
      take();
    },
    release: () => {
      if (!hand) return;
      hand = false;
      give();
    }
  };
  const focusIn = () => {
    keys2 = true;
    take();
  };
  const focusOut = (e) => {
    if (keys2 && !stage.contains(e.relatedTarget)) {
      keys2 = false;
      give();
    }
  };
  stage.addEventListener("focusin", focusIn);
  stage.addEventListener("focusout", focusOut);
  touring.set(stage, me);
  const board = register(stage, tick);
  return {
    stop: () => {
      if (gone) return;
      gone = true;
      board.unregister();
      stage.removeEventListener("focusin", focusIn);
      stage.removeEventListener("focusout", focusOut);
      if (touring.get(stage) === me) touring.delete(stage);
      if (at2) leave();
    }
  };
}
function disposer() {
  let fns = [];
  return {
    add: (fn) => {
      fns.push(fn);
    },
    on: (target, type, fn, opts) => {
      const h = fn;
      target.addEventListener(type, h, opts);
      fns.push(() => target.removeEventListener(type, h, opts));
    },
    dispose: () => {
      const run2 = fns;
      fns = [];
      for (let i = run2.length - 1; i >= 0; i--) run2[i]();
    }
  };
}

// src/intensity.ts
var TABLE = {
  riffle: [0, 40, 90],
  // stagger, ms
  terrain: [1.5, 3, 5],
  // radius, cells
  exploded: [12, 28, 40],
  // gap, viewBox units
  phosphor: [150, 520, 1500],
  // afterglow, ms
  slow: [0.6, 0.2, 0.05],
  // rate, × normal speed
  turntable: [200, 650, 1500],
  // coast, ms
  keyboard: [1, 2, 3.5],
  // radius, keys
  elevator: [40, 100, 220],
  // stiffness, spring units
  phone: [16, 28, 40],
  // gap, viewBox units
  laptop: [100, 125, 150],
  // lid, degrees
  terminal: [1, 2, 3.5],
  // spread, lines
  cabinet: [1.5, 3, 5],
  // reach, blades
  branches: [1, 3, 6],
  // reach, commits
  vault: [250, 600, 1500],
  // coast, ms
  lockers: [55, 90, 120],
  // opening, degrees
  padlock: [45, 90, 100],
  // swing, degrees
  patch: [1, 2.5, 5],
  // radius, ports
  dish: [30, 50, 70],
  // reach, degrees
  router: [0.5, 1.5, 3],
  // spread, antennas
  loupe: [1.3, 1.8, 2.6],
  // magnification, ×
  sieve: [6, 14, 24],
  // gap, viewBox units
  rail: [1, 2, 3.5],
  // radius, hangers
  plug: [0.35, 0.6, 0.9],
  // pull, fraction of the way to the socket
  query: [20, 40, 55],
  // turn, degrees; past 55 the hook folds over itself and stops reading as one
  drawer: [12, 22, 34],
  // pull, viewBox units
  basket: [8, 16, 28],
  // tilt, degrees
  plot: [3, 6, 12],
  // lift, viewBox units
  hub: [10, 16, 24],
  // rise, viewBox units
  relay: [40, 120, 220],
  // delay, ms per hop
  settle: [90, 120, 150],
  // reach, viewBox units from the hub
  format: [9, 12, 14],
  // disorder, degrees of the worst skew
  rebuild: [8, 14, 20],
  // rise, viewBox units
  stack: [22, 34, 46]
  // lift, viewBox units
};
var DEFAULT = 0.5;
function intensity(value) {
  const n = typeof value === "string" && value.trim() !== "" ? Number(value) : value;
  if (typeof n !== "number" || !Number.isFinite(n)) return DEFAULT;
  return Math.min(1, Math.max(0, n));
}
function parameter(figure, value) {
  const [lo, mid, hi] = TABLE[figure];
  const i = intensity(value);
  const v = i <= 0.5 ? lo + i / 0.5 * (mid - lo) : mid + (i - 0.5) / 0.5 * (hi - mid);
  return Math.round(v * 1e3) / 1e3;
}

// src/mount.ts
var NS2 = "http://www.w3.org/2000/svg";
var mounted = /* @__PURE__ */ new WeakMap();
var report = (err) => {
  if (typeof reportError === "function") reportError(err);
  else setTimeout(() => {
    throw err;
  });
};
function create(spec, el, options) {
  if (typeof document === "undefined") {
    throw new Error(`hairline: ${spec.id}() needs a DOM. Call it in the browser, once the element exists: in an effect, in onMount, or in a script after the element.`);
  }
  if (!el || el.nodeType !== 1) {
    throw new TypeError(`hairline: ${spec.id}() takes an element as its first argument, and got ${el === null ? "null" : typeof el}.`);
  }
  mounted.get(el)?.();
  const opts = { ...options };
  const doc = el.ownerDocument;
  const root = el.getRootNode();
  inject(root.nodeType === 9 || "host" in root ? root : doc);
  const owned = /* @__PURE__ */ new Set();
  const attr = (name, value2) => {
    if (!owned.has(name) && el.hasAttribute(name)) return;
    if (value2 === null) {
      el.removeAttribute(name);
      owned.delete(name);
    } else {
      el.setAttribute(name, value2);
      owned.add(name);
    }
  };
  const dress = () => {
    attr("data-hairline-theme", opts.theme === "light" || opts.theme === "dark" ? opts.theme : null);
    attr("aria-label", el.hasAttribute("aria-labelledby") ? null : typeof opts.label === "string" ? opts.label : spec.label);
  };
  attr("data-hairline", spec.id);
  attr("role", spec.focusable ? "group" : "img");
  if (spec.focusable) attr("tabindex", "0");
  dress();
  const svg = doc.createElementNS(NS2, "svg");
  svg.setAttribute("viewBox", "0 0 400 320");
  svg.setAttribute("aria-hidden", "true");
  el.appendChild(svg);
  let live = null;
  if (spec.focusable) {
    live = doc.createElement("span");
    live.setAttribute("data-hairline-live", "");
    live.setAttribute("aria-live", "polite");
    el.appendChild(live);
  }
  let text = null;
  let playing = null;
  const read = {
    get textContent() {
      return text;
    },
    set textContent(value2) {
      const next = value2 ?? "";
      if (next === text) return;
      text = next;
      if (live && live.textContent !== next && (!playing || next === spec.rest || el.matches(":hover, :focus-within"))) live.textContent = next;
      const fn = opts.onRead;
      if (typeof fn === "function") try {
        fn(next);
      } catch (err) {
        report(err);
      }
    }
  };
  let value = parameter(spec.id, opts.intensity);
  playing = opts.play === true ? tour(el, spec.tour ?? LAP) : null;
  let engine;
  try {
    engine = spec.engine({ stage: el, svg, read }, value);
  } catch (err) {
    playing?.stop();
    throw err;
  }
  if (text === null) read.textContent = spec.rest;
  let dead = false;
  const destroy = () => {
    if (dead) return;
    dead = true;
    if (mounted.get(el) === destroy) mounted.delete(el);
    playing?.stop();
    playing = null;
    engine.destroy();
    svg.remove();
    live?.remove();
    for (const name of owned) el.removeAttribute(name);
    owned.clear();
  };
  mounted.set(el, destroy);
  return {
    update(next) {
      if (dead || !next) return;
      const own = opts, given = next;
      for (const k in given) {
        if (given[k] === void 0) delete own[k];
        else own[k] = given[k];
      }
      const v = parameter(spec.id, opts.intensity);
      if (v !== value) {
        value = v;
        engine.set(v);
      }
      const play = opts.play === true;
      if (play !== !!playing) {
        playing?.stop();
        playing = play ? tour(el, spec.tour ?? LAP) : null;
      }
      dress();
    },
    destroy
  };
}

// src/figures/basket.ts
var A = 40;
var B = 25;
var RR = 8;
var RT = 1.5;
var H = 30;
var F = 0.8;
var FT = 3;
var FB = 1.4;
var N = 44;
var BANDS = [0.45];
var HH = 30;
var HR = 8;
var HT = 1.3;
var GRIP = 9;
var GT = 2.6;
var REST_H = -46;
var LIFT = 0.6;
var REACH = 70;
var S = 3;
function aim(dx, dy, m) {
  const a = Math.min(0, (dx + dy) * Math.SQRT1_2) / 2;
  return [m * (dx - a * Math.SQRT1_2), m * (dy - a * Math.SQRT1_2)];
}
function tilter(tx, ty) {
  const m = Math.hypot(tx, ty), kx = m ? -ty / m : 0, ky = m ? tx / m : 0, c = Math.cos(rad(m)), s = Math.sin(rad(m));
  return (x, y, z) => {
    const d = (kx * x + ky * y) * (1 - c);
    return [x * c + ky * z * s + kx * d, y * c - kx * z * s + ky * d, z * c + (kx * y - ky * x) * s];
  };
}
function stations(ring, n) {
  const L7 = [0];
  for (let i = 1; i <= ring.length; i++) {
    const p = ring[i - 1], q = ring[i % ring.length];
    L7.push(L7[i - 1] + Math.hypot(q.u - p.u, q.v - p.v));
  }
  return Array.from({ length: n }, (_, k) => {
    const s = k / n * L7[ring.length];
    let i = 0;
    while (L7[i + 1] < s) i++;
    const p = ring[i], q = ring[(i + 1) % ring.length], f = (s - L7[i]) / (L7[i + 1] - L7[i] || 1);
    return { u: p.u + (q.u - p.u) * f, v: p.v + (q.v - p.v) * f, nu: p.nu, nv: p.nv };
  });
}
function tube(Q, rho, closed = false) {
  const n = Q.length, L7 = [], R9 = [], T18 = [];
  for (let i = 0; i < n; i++) {
    const a = Q[closed ? (i + n - 1) % n : Math.max(i - 1, 0)], b = Q[closed ? (i + 1) % n : Math.min(i + 1, n - 1)];
    const l = Math.hypot(b[0] - a[0], b[1] - a[1]) || 1, tx = (b[0] - a[0]) / l, ty = (b[1] - a[1]) / l;
    T18.push([tx, ty]);
    L7.push([Q[i][0] - ty * rho, Q[i][1] + tx * rho]);
    R9.push([Q[i][0] + ty * rho, Q[i][1] - tx * rho]);
  }
  if (closed) return poly(L7) + poly(R9.reverse());
  const cap = (c, t, d) => Array.from({ length: 7 }, (_, k) => {
    const th = Math.PI * (k + 1) / 8, co = Math.cos(th) * d, si = Math.sin(th) * d;
    return [c[0] + rho * (-t[1] * co + t[0] * si), c[1] + rho * (t[0] * co + t[1] * si)];
  });
  return poly([...L7, ...cap(Q[n - 1], T18[n - 1], 1), ...R9.reverse(), ...cap(Q[0], T18[0], -1)]);
}
var ARM = /* @__PURE__ */ (() => [
  [-B, 0],
  ...Array.from({ length: 9 }, (_, k) => {
    const t = Math.PI - Math.PI / 2 * (k / 8);
    return [-B + HR + HR * Math.cos(t), HH - HR + HR * Math.sin(t)];
  }),
  ...Array.from({ length: 9 }, (_, k) => {
    const t = Math.PI / 2 * (1 - k / 8);
    return [B - HR + HR * Math.cos(t), HH - HR + HR * Math.sin(t)];
  }),
  [B, 0]
])();
var GRIPS = [[-GRIP, HH], [GRIP, HH]];
var swing = (phi) => {
  const c = Math.cos(rad(phi)), s = Math.sin(rad(phi));
  return (p) => [p[1] * s, p[0], H + p[1] * c];
};
var mount = ({ stage, svg, read }, value) => {
  const bag = disposer();
  const C = Cam(45, 0.5, S);
  const MAXT = TABLE.basket[2];
  const HMAX2 = REST_H + LIFT * MAXT;
  const rim = rrect(-A, -B, A, B, RR, 14), wires = stations(rim, N);
  const floor = rim.map((q) => ({ ...q, u: q.u * F, v: q.v * F }));
  const lid2 = rrect(-A * F + FB, -B * F + FB, A * F - FB, B * F - FB, RR * F - FB, 14);
  const ext = [];
  for (let k = -1; k < 8; k++) {
    const R10 = tilter(...aim(Math.cos(k * Math.PI / 4), Math.sin(k * Math.PI / 4), k < 0 ? 0 : MAXT));
    for (const q of rim) ext.push(R10(q.u, q.v, H + RT), R10(q.u * F, q.v * F, 0));
    for (const phi of [REST_H, HMAX2]) for (const p of ARM) ext.push(R10(...swing(phi)(p)));
  }
  fit(C, ext, 200, 166);
  const P0 = proj(C), sw = Math.sqrt(1 - C.k * C.k), cam = [Math.sin(C.az) * sw, Math.cos(C.az) * sw, C.k];
  const g = mk("g", {}, svg);
  const far = mk("path", { class: "nf lo" }, g);
  const base = solid(g);
  const near = mk("path", { class: "nf lo" }, g);
  const ring = mk("path", { class: "sil" }, g);
  const bar2 = mk("path", { class: "sil" }, g);
  const grip = mk("path", { class: "sil" }, g);
  const tx = spring(0), ty = spring(0), hp = spring(REST_H, { k: 60, c: 6, eps: 0.02 });
  let dX = NaN, dY = NaN, dH = NaN, R9 = tilter(0, 0);
  const at2 = (p) => P0(...R9(...p));
  const facing2 = (q) => {
    const n = R9(q.nu, q.nv, 0);
    return n[0] * cam[0] + n[1] * cam[1] + n[2] * cam[2] >= 0;
  };
  function draw() {
    const moved = tx.x !== dX || ty.x !== dY;
    if (moved) {
      dX = tx.x;
      dY = ty.x;
      R9 = tilter(dX, dY);
      put(base, {
        sil: poly(hull(floor.map((q) => at2([q.u, q.v, 0])).concat(floor.map((q) => at2([q.u, q.v, FT]))))),
        crease: open(run(lid2, facing2).map((q) => at2([q.u, q.v, FT])))
      });
      const d = ["", ""];
      for (const q of wires) d[+facing2(q)] += seg(at2([q.u * F - q.nu, q.v * F - q.nv, FT]), at2([q.u, q.v, H]));
      for (const b of BANDS) {
        const z = FT + (H - FT) * b, k = F + (1 - F) * b;
        rim.forEach((q, i) => {
          const r = rim[(i + 1) % rim.length];
          d[+facing2(q)] += seg(at2([q.u * k, q.v * k, z]), at2([r.u * k, r.v * k, z]));
        });
      }
      far.setAttribute("d", d[0]);
      near.setAttribute("d", d[1]);
      ring.setAttribute("d", tube(rim.map((q) => at2([q.u, q.v, H])), RT * S, true));
    }
    if (moved || hp.x !== dH) {
      dH = hp.x;
      const s = swing(dH);
      bar2.setAttribute("d", tube(ARM.map((p) => at2(s(p))), HT * S));
      grip.setAttribute("d", tube(GRIPS.map((p) => at2(s(p))), GT * S));
    }
  }
  const loop = register(stage, (dt) => {
    const a = stepS(tx, dt), b = stepS(ty, dt);
    hp.t = Math.min(REST_H + LIFT * Math.hypot(tx.x, ty.x), HMAX2);
    const c = stepS(hp, dt);
    draw();
    return a || b || c;
  });
  bag.add(loop.unregister);
  let tmax = value, over = false, gx = 0, gy = 0;
  function retarget() {
    const r = Math.hypot(gx, gy), m = over && r ? clamp(tmax, 0, MAXT) * clamp(r / REACH, 0, 1) : 0;
    [tx.t, ty.t] = m ? aim(gx / r, gy / r, m) : [0, 0];
    read.textContent = over ? `tilt ${Math.round(Math.hypot(tx.t, ty.t))}\xB0 \xB7 0` : "rest";
    ring.classList.toggle("hi", !over);
    base.sil.classList.toggle("hi", over);
    loop.wake();
  }
  retarget();
  bag.add(pointer(stage, {
    // the pointer on a plane through the basket's middle, which never moves
    move: (p) => {
      over = true;
      [gx, gy] = unproj(C, p[0], p[1], H / 2);
      retarget();
    },
    leave: () => {
      over = false;
      retarget();
    }
  }));
  bag.add(() => svg.replaceChildren());
  return { set: (v) => {
    tmax = v;
    retarget();
  }, destroy: bag.dispose };
};

// src/figures/query.ts
var PR3 = 27;
var PH4 = 6;
var B5 = 1.6;
var T11 = 4.3;
var R6 = 16;
var ZC2 = 66;
var A0 = 200;
var A1 = -35;
var ZK = 38;
var ZS = 29;
var BR2 = 6;
var SWAY = 0.2;
var TRAVEL3 = 4;
var FACE2 = -45;
var REST11 = 36;
var REACH2 = 150;
var S6 = 2.6;
var LIGHT2 = [-Math.SQRT1_2, -Math.SQRT1_2];
var GLEAM = 0.4;
var LINE = /* @__PURE__ */ (() => {
  const pts = [];
  for (let i = 0; i <= 30; i++) {
    const a2 = rad(A0 + (A1 - A0) * i / 30);
    pts.push([R6 * Math.cos(a2), ZC2 + R6 * Math.sin(a2)]);
  }
  const e = pts[pts.length - 1], a = rad(A1), t = [Math.sin(a), -Math.cos(a)];
  const c1 = [e[0] + t[0] * 10, e[1] + t[1] * 10], c2 = [0, ZK + 10];
  for (let i = 1; i <= 20; i++) {
    const u = i / 20, w = 1 - u;
    pts.push([w * w * w * e[0] + 3 * w * w * u * c1[0] + 3 * w * u * u * c2[0], w * w * w * e[1] + 3 * w * w * u * c1[1] + 3 * w * u * u * c2[1] + u * u * u * ZK]);
  }
  pts.push([0, ZS]);
  return pts;
})();
var ARC2 = [2, 28];
function lean(Q, i, d) {
  const a = Q[Math.max(i - 1, 0)], b = Q[Math.min(i + 1, Q.length - 1)], l = Math.hypot(b[0] - a[0], b[1] - a[1]) || 1;
  const nx = -(b[1] - a[1]) / l, ny = (b[0] - a[0]) / l, k = d * (nx * LIGHT2[0] + ny * LIGHT2[1]);
  return [Q[i][0] + nx * k, Q[i][1] + ny * k];
}
function cross2(p, q, r, s) {
  const e0 = q[0] - p[0], e1 = q[1] - p[1], f0 = s[0] - r[0], f1 = s[1] - r[1], g0 = r[0] - p[0], g1 = r[1] - p[1];
  const d = e0 * f1 - e1 * f0;
  if (!d) return null;
  const t = (g0 * f1 - g1 * f0) / d, u = (g0 * e1 - g1 * e0) / d;
  return t > 0 && t < 1 && u > 0 && u < 1 ? [p[0] + t * e0, p[1] + t * e1] : null;
}
function untangle3(L7) {
  for (let i = 0; i < L7.length - 3; i++) for (let j = L7.length - 2; j > i + 1; j--) {
    const x = cross2(L7[i], L7[i + 1], L7[j], L7[j + 1]);
    if (x) {
      L7.splice(i + 1, j - i, x);
      break;
    }
  }
  return L7;
}
function tube5(Q, rho) {
  const n = Q.length, A2 = [], Bk = [], tan = [];
  for (let i = 0; i < n; i++) {
    const a = Q[Math.max(i - 1, 0)], c = Q[i], b = Q[Math.min(i + 1, n - 1)];
    const l0 = Math.hypot(c[0] - a[0], c[1] - a[1]) || 1, l1 = Math.hypot(b[0] - c[0], b[1] - c[1]) || 1;
    let tx = (c[0] - a[0]) / l0 + (b[0] - c[0]) / l1, ty = (c[1] - a[1]) / l0 + (b[1] - c[1]) / l1;
    const l = Math.hypot(tx, ty) || 1;
    tx /= l;
    ty /= l;
    tan.push([tx, ty]);
    A2.push([c[0] - ty * rho, c[1] + tx * rho]);
    Bk.push([c[0] + ty * rho, c[1] - tx * rho]);
  }
  const dome = (c, t) => Array.from({ length: 9 }, (_, k) => {
    const a = Math.PI * (k + 1) / 10, cs = -Math.cos(a), sn = -Math.sin(a);
    return [c[0] + rho * (-t[1] * cs + t[0] * sn), c[1] + rho * (t[0] * cs + t[1] * sn)];
  });
  const cut2 = (c) => Array.from({ length: 7 }, (_, k) => {
    const a = Math.PI * (7 - k) / 8;
    return [c[0] + rho * Math.cos(a), c[1] + rho * 0.5 * Math.sin(a)];
  });
  return poly([...untangle3(A2), ...cut2(Q[n - 1]), ...untangle3(Bk).reverse(), ...dome(Q[0], tan[0])]);
}
var mount20 = ({ stage, svg, read }, value) => {
  const bag = disposer();
  const TMAX2 = TABLE.query[2];
  let max = value, over = false;
  const at2 = (th) => {
    const a = rad(FACE2 - th), c = Math.cos(a), n = Math.sin(a);
    return (s, z) => [s * c, s * n, z];
  };
  const ball = (lag, th) => at2(th)(clamp(lag * SWAY, -TRAVEL3, TRAVEL3), PH4 + BR2);
  const C = Cam(45, 0.5, S6);
  const ext = [[-PR3, 0, 0], [PR3, 0, 0], [0, -PR3, 0], [0, PR3, 0]];
  for (const th of [-TMAX2, -TMAX2 / 2, 0, TMAX2 / 2, TMAX2]) for (const p of LINE) {
    const q = at2(th)(p[0], p[1]);
    ext.push([q[0], q[1], q[2] + T11], [q[0], q[1], q[2] - T11]);
  }
  fit(C, ext, 200, 166);
  C.ox += 200 - proj(C)(0, 0, 0)[0];
  const P = proj(C), front2 = facing(C), rho = T11 * S6;
  const g = mk("g", {}, svg);
  put(solid(g), prism(P, front2, circ(PR3, 72), circ(PR3 - B5, 72), 0, PH4));
  const dot = solid(g);
  const disc2 = circ(BR2 * S6, 40), shine = circ(BR2 * S6 * 0.62, 40).slice(23, 31);
  const bar2 = mk("path", { class: "sil" }, g);
  const gleam = mk("path", { class: "nf lo" }, g);
  const rest = () => -Math.min(REST11, 0.9 * max);
  const sp = spring(rest()), roll = spring(rest(), { k: 36, c: 7 });
  let dH = NaN, dB = NaN;
  function draw() {
    if (sp.x !== dH) {
      dH = sp.x;
      const w = at2(sp.x);
      const Q = LINE.map((p) => P(...w(p[0], p[1])));
      bar2.setAttribute("d", tube5(Q, rho));
      gleam.setAttribute("d", open(Q.slice(ARC2[0], ARC2[1]).map((c, i) => lean(Q, ARC2[0] + i, GLEAM * rho))));
    }
    const lag = sp.x - roll.x;
    if (lag !== dB) {
      dB = lag;
      const c = P(...ball(lag, roll.x));
      put(dot, { sil: poly(disc2.map((q) => [c[0] + q.u, c[1] + q.v])), crease: open(shine.map((q) => [c[0] + q.u, c[1] + q.v])) });
    }
  }
  const loop = register(stage, (dt) => {
    roll.t = sp.x;
    const a = stepS(sp, dt), b = stepS(roll, dt);
    draw();
    return a || b;
  });
  bag.add(loop.unregister);
  const cx = P(0, 0, 0)[0];
  let px = cx;
  function retarget() {
    sp.t = over ? max * clamp((px - cx) / REACH2, -1, 1) : rest();
    read.textContent = over ? `turn ${Math.abs(Math.round(sp.t))}\xB0 \xB7 0` : "rest";
    dot.sil.classList.toggle("hi", !over);
    bar2.classList.toggle("hi", over);
    loop.wake();
  }
  retarget();
  bag.add(pointer(stage, {
    move: (p) => {
      over = true;
      px = p[0];
      retarget();
    },
    leave: () => {
      over = false;
      retarget();
    }
  }));
  bag.add(() => svg.replaceChildren());
  return { set: (v) => {
    max = v;
    retarget();
  }, destroy: bag.dispose };
};

// src/figures/drawer.ts
var N3 = 3;
var W3 = 54;
var D3 = 60;
var Z02 = 5;
var M = 3;
var PITCH = 26;
var G = 1.6;
var FT3 = 2.4;
var T2 = 1.3;
var IN = 3.2;
var LOW = 2.2;
var HIGH = 3.6;
var DIV = 2.6;
var S2 = 2.1;
var ZB3 = Z02 + M;
var H3 = ZB3 + N3 * PITCH + M;
var REST4 = 0.7;
var inner2 = (q) => 0.375 * q.nu + 0.307 * q.nv > 0;
function slab2(P, ring, inset2, y0, y1) {
  const at2 = (r, y) => r.map((q) => P(q.u, y, q.v));
  return { sil: poly(hull(at2(ring, y0).concat(at2(ring, y1)))), crease: open(at2(run(inset2, inner2), y1)) };
}
var mount5 = ({ stage, svg, read }, value) => {
  const bag = disposer();
  const MAX2 = TABLE.drawer[2];
  const C = Cam(45, 0.5, S2);
  const out = D3 + MAX2 + FT3, ext = [[0, 0, 0], [W3, 0, 0], [0, 0, H3], [W3, 0, H3], [W3, D3, 0], [0, out, ZB3], [0, out, H3 - M], [W3, out, ZB3]];
  fit(C, ext.concat(ext.map(([x, y, z]) => [W3 - x, D3 - y, H3 - z])), 200, 166);
  const P = proj(C), front2 = facing(C);
  const g = mk("g", {}, svg);
  const [pr, pi] = rings(3, 3, W3 - 3, D3 - 3, 2.4, 1);
  put(solid(g), prism(P, front2, pr, pi, 0, Z02));
  const [cr, ci] = rings(0, 0, W3, D3, 3, 1.4);
  put(solid(g), prism(P, front2, cr, ci, Z02, H3));
  const x0 = M + IN, x1 = W3 - M - IN, xs = [x0 + (x1 - x0) / 3, x0 + 2 * (x1 - x0) / 3];
  const onFace = (r, y) => poly(r.map((q) => P(q.u, y, q.v)));
  mk("path", { class: "nf lo", d: Array.from({ length: N3 }, (_, k) => {
    const z = ZB3 + k * PITCH + G / 2;
    return onFace(rrect(x0 - 0.8, z + LOW - 0.8, x1 + 0.8, z + PITCH - G - HIGH + 1.4, 0.8, 2), D3);
  }).join("") }, g);
  const drawers = Array.from({ length: N3 }, (_, k) => {
    const z0 = ZB3 + k * PITCH + G / 2, z1 = z0 + PITCH - G, dg = mk("g", {}, g);
    const parts = [0, 1, 2, 3].map(() => mk("path", { class: "lo" }, dg));
    parts.push(mk("path", { class: "nf sil" }, dg));
    return { z0, z1, parts, front: solid(dg), pull: solid(dg), drawn: NaN };
  });
  const face = (d) => rrect(M, d.z0, W3 - M, d.z1, 1.6, 4), faceIn = (d) => rrect(M + 1, d.z0 + 1, W3 - M - 1, d.z1 - 1, 1, 4);
  const box = (a, b, y0, y1, z0, z1, r) => y1 - y0 < 0.05 ? "" : prism(P, front2, rrect(a, y0, b, y1, r, 3), null, z0, z1).sil;
  function draw(d, o) {
    if (o === d.drawn) return;
    d.drawn = o;
    const zb = d.z0 + LOW, zt = d.z1 - HIGH, yb = D3 + o, yf = yb + FT3;
    const [floor, left, divs, right, outline] = d.parts;
    floor.setAttribute("d", box(x0, x1, D3, yb, zb, zb + T2, 0.6));
    left.setAttribute("d", box(x0, x0 + T2, D3, yb, zb + T2, zt, 0.5));
    divs.setAttribute("d", xs.map((x) => box(x - 0.5, x + 0.5, D3, yb, zb + T2, zt - DIV, 0.4)).join(""));
    right.setAttribute("d", box(x1 - T2, x1, D3, yb, zb + T2, zt, 0.5));
    outline.setAttribute("d", box(x0, x1, D3, yb, zb, zt, 0.8));
    put(d.front, slab2(P, face(d), faceIn(d), yb, yf));
    const zp = (d.z0 + d.z1) / 2, xm = W3 / 2;
    const [br, bi] = rings(xm - 9, yf, xm + 9, yf + 2.6, 1.3, 0.6);
    put(d.pull, prism(P, front2, br, bi, zp - 1.3, zp + 1.3));
  }
  const tw = drawers.map(() => tween(0));
  const B6 = register(stage, (_dt, now) => {
    let m = false;
    drawers.forEach((d, k) => {
      draw(d, tval(tw[k], now));
      if (!tdone(tw[k], now)) m = true;
    });
    return m;
  });
  bag.add(B6.unregister);
  let pull = value, picked = -2;
  function choose(f, now) {
    if (f === picked) return;
    picked = f;
    const a = f < 0 ? 1 : f;
    tw.forEach((t, k) => tset(t, k === a ? f < 0 ? pull * REST4 : pull : 0, now, 0));
    drawers.forEach((d, k) => d.front.sil.classList.toggle("hi", k === a));
    read.textContent = f < 0 ? "rest" : `drawer ${N3 - f} \xB7 0`;
    B6.wake();
  }
  tw[1] = tween(pull * REST4);
  choose(-1, -1e9);
  drawers.forEach((d, k) => draw(d, tval(tw[k], 0)));
  const c = Math.cos(C.az), s = Math.sin(C.az), zf = Math.sqrt(1 - C.k * C.k);
  const onFront = (p, yf) => {
    const x = (p[0] - C.ox) / (C.S * c) + yf * s / c;
    return [x, ((x * s + yf * c) * C.k - (p[1] - C.oy) / C.S) / zf];
  };
  function pick(p) {
    for (let k = N3 - 1; k >= 0; k--) {
      const [x, z2] = onFront(p, D3 + FT3 + (k === 1 ? pull * REST4 : 0)), d = drawers[k];
      if (x >= M && x <= W3 - M && z2 >= d.z0 && z2 <= d.z1) return k;
    }
    const z = onFront(p, D3 + FT3)[1];
    return drawers.reduce((best, d, k) => Math.abs(z - (d.z0 + d.z1) / 2) < Math.abs(z - (drawers[best].z0 + drawers[best].z1) / 2) ? k : best, 0);
  }
  bag.add(pointer(stage, { move: (p) => choose(pick(p), performance.now()), leave: () => choose(-1, performance.now()) }));
  bag.add(() => svg.replaceChildren());
  return {
    set: (v) => {
      pull = v;
      const f = picked;
      picked = -2;
      choose(f, performance.now());
    },
    destroy: bag.dispose
  };
};

// src/figures/slow.ts
var L6 = 210;
var BW3 = 26;
var BT2 = 5;
var CUBE = 15;
var NC2 = 6;
var SPEED = 1 / 9;
var GATE = L6 * 0.62;
var GH = 38;
var size = (u) => {
  const a = clamp(Math.min(u, 1 - u) / 0.08, 0, 1);
  return a * a * (3 - 2 * a);
};
var RISE2 = L6 / NC2 / 2;
var FALL3 = RISE2 / 2;
var glow = (x) => {
  const d = x - GATE, w = d < 0 ? RISE2 : FALL3;
  return Math.abs(d) >= w ? 0 : Math.cos(Math.PI / 2 * (Math.abs(d) / w)) ** 2;
};
var mount28 = ({ stage, svg, read }, value) => {
  const bag = disposer();
  let slow2 = value, over = null, clock = 2.4;
  const rate = spring(1, { eps: 2e-3 });
  const C = Cam(45, 0.5, 1.8);
  fit(C, [[0, 0, 0], [L6, BW3, 0], [L6, 0, 0], [0, BW3, 0], [0, 0, GH], [GATE, -8, GH]], 200, 168);
  const P = proj(C), front2 = facing(C);
  const g = mk("g", {}, svg);
  const [bR, bI] = rings(0, 0, L6, BW3, 5, 1.3);
  put(solid(g), prism(P, front2, bR, bI, 0, BT2));
  const slats = mk("path", { class: "nf lo" }, g);
  const layer = mk("g", {}, g);
  const pool = [];
  for (let j = 0; j < NC2; j++) {
    const el = { ...solid(layer), dots: [] };
    for (let k = 0; k < 9; k++) el.dots.push(flatDot(el.g, C, 1, "dot off"));
    pool.push(el);
  }
  const gate = [[-8, -3, 0, GH - 4, GATE - 5.5], [BW3 + 3, BW3 + 8, 0, GH - 4, GATE + BW3 + 5.5], [-8, BW3 + 8, GH - 4, GH, GATE + BW3 + 8.5]].map(([y0, y1, z0, z1, key]) => {
    const el = solid(layer), [rg, ig] = rings(GATE - 1.6, y0, GATE + 1.6, y1, 1.4, 0.6);
    put(el, prism(P, front2, rg, ig, z0, z1));
    el.sil.style.transition = "none";
    return { el, key };
  });
  const lifts = Array.from({ length: NC2 }, () => spring(0, { eps: 0.03 }));
  let hot = -1, order2 = "", gatePct = 0;
  const B6 = register(stage, (dt) => {
    let m = stepS(rate, dt);
    const base = reducedMotion() ? 0 : 1;
    if (!over) rate.t = base;
    clock += dt * rate.x;
    const items = [];
    for (let j = 0; j < NC2; j++) {
      const q = j / NC2 + clock * SPEED, u = q - Math.floor(q), lap = Math.floor(q);
      items.push({ j, x: u * L6, s: size(u), serial: 141 + lap * NC2 + j });
    }
    let want = -1;
    if (over) {
      let best = 34;
      for (const it of items) if (it.s > 0.6 && Math.abs(it.x - over[0]) < best) {
        best = Math.abs(it.x - over[0]);
        want = it.j;
      }
    }
    hot = want;
    lifts.forEach((sp, j) => {
      sp.t = j === hot ? 11 : 0;
      if (stepS(sp, dt)) m = true;
    });
    items.sort((a, b) => a.x - b.x);
    let gateGlow = 0, hotSerial = 0;
    const draw = gate.map((p, i) => ({ id: "g" + i, key: p.key, g: p.el.g }));
    items.forEach((it, k) => {
      const el = pool[k], sz = CUBE * it.s, x0 = it.x - sz / 2, x1 = it.x + sz / 2, y0 = BW3 / 2 - sz / 2, y1 = BW3 / 2 + sz / 2;
      const z0 = BT2 + lifts[it.j].x, z1 = z0 + sz;
      draw.push({ id: k, key: it.x + BW3 / 2, g: el.g });
      if (sz < 0.3) {
        el.g.setAttribute("visibility", "hidden");
        return;
      }
      el.g.removeAttribute("visibility");
      const [rg, ig] = rings(x0, y0, x1, y1, 2.6 * it.s, 0.9 * it.s);
      put(el, prism(P, front2, rg, ig, z0, z1));
      const isHot = it.j === hot;
      el.sil.classList.toggle("hi", isHot);
      const pitch = sz * 0.2, rr = r2(0.55 * it.s * C.S);
      el.dots.forEach((d, b) => {
        place(d, P(it.x + (b % 3 - 1) * pitch, BW3 / 2 + (Math.floor(b / 3) - 1) * pitch, z1));
        d.setAttribute("rx", String(rr));
        d.setAttribute("ry", String(r2(rr * C.k)));
        d.setAttribute("class", it.serial >> b & 1 ? isHot ? "dot" : "dot m" : "dot off");
      });
      if (isHot) hotSerial = it.serial;
      gateGlow = Math.max(gateGlow, glow(it.x) * it.s);
    });
    draw.sort((a, b) => a.key - b.key);
    const sig = draw.map((d) => d.id).join();
    if (sig !== order2) {
      order2 = sig;
      draw.forEach((d) => layer.appendChild(d.g));
    }
    const pct = Math.round(gateGlow * 100);
    if (pct !== gatePct) {
      gatePct = pct;
      const stroke = pct ? `color-mix(in srgb, var(--hl-hi) ${pct}%, var(--hl-edge))` : "";
      gate.forEach((p) => {
        p.el.sil.style.stroke = stroke;
      });
    }
    const off = (clock * SPEED * L6 % 21 + 21) % 21, sl = [];
    for (let x = off; x < L6; x += 21) if (x > 5 && x < L6 - 5) sl.push(seg(P(x, 4, BT2), P(x, BW3 - 4, BT2)));
    slats.setAttribute("d", sl.join(""));
    read.textContent = `rate ${rate.x.toFixed(2)}\xD7` + (hot >= 0 ? ` \xB7 #${String(hotSerial).padStart(4, "0")}` : "");
    if (reducedMotion() && !over && rate.x === 0) return m;
    return true;
  });
  bag.add(B6.unregister);
  bag.add(pointer(stage, {
    move: (p) => {
      over = unproj(C, p[0], p[1], BT2);
      rate.t = slow2;
      B6.wake();
    },
    leave: () => {
      over = null;
      B6.wake();
    }
  }));
  bag.add(() => svg.replaceChildren());
  return { set: (v) => {
    slow2 = v;
    if (over) rate.t = v;
    B6.wake();
  }, destroy: bag.dispose };
};


export const slow = (el, options) => create({ id: "slow", label: "", rest: "", engine: mount28 }, el, options);
export const drawer = (el, options) => create({ id: "drawer", label: "", rest: "", engine: mount5 }, el, options);
export const basket = (el, options) => create({ id: "basket", label: "", rest: "", engine: mount }, el, options);
export const query = (el, options) => create({ id: "query", label: "", rest: "", engine: mount20 }, el, options);
