<style>
/* ── Reset only inside our elements ─────────────────────────── */
.phms-left-panel *, .phms-left-panel *::before, .phms-left-panel *::after { box-sizing: border-box; }
.phms-auth-bg *, .phms-auth-bg *::before, .phms-auth-bg *::after { box-sizing: border-box; }

/* Full-page dark background behind Filament's simple layout */
.phms-auth-bg {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
    z-index: 0;
}

/* Override Filament simple layout to be transparent so our bg shows */
.fi-simple-layout {
    position: relative;
    z-index: 1;
    background: transparent !important;
    min-height: 100vh;
    display: flex;
    align-items: stretch;
}

.fi-simple-main-ctn {
    background: transparent !important;
}

/* The card Filament renders — make it look great */
.fi-simple-main {
    background: #ffffff !important;
    border-radius: 20px !important;
    box-shadow: 0 25px 60px rgba(0,0,0,0.4) !important;
    padding: 2.5rem !important;
    max-width: 420px !important;
    width: 100% !important;
    position: relative;
    z-index: 2;
}

/* Logo area above the form */
.fi-logo { margin-bottom: 0 !important; }

/* Sign-in button — amber gradient */
.fi-simple-main .fi-btn-primary,
.fi-simple-main [type="submit"] {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    border: none !important;
    box-shadow: 0 4px 16px rgba(245,158,11,0.45) !important;
    font-weight: 700 !important;
    font-size: 1rem !important;
    letter-spacing: 0.01em;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}
.fi-simple-main .fi-btn-primary:hover,
.fi-simple-main [type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(245,158,11,0.55) !important;
}

/* Input focus rings */
.fi-simple-main input:focus {
    border-color: #f59e0b !important;
    box-shadow: 0 0 0 3px rgba(245,158,11,0.15) !important;
}

/* ── Left branding panel ──────────────────────────────────────── */
.phms-left-panel {
    display: none;
    width: 50%;
    max-width: 640px;
    min-height: 100vh;
    position: fixed;
    left: 0; top: 0; bottom: 0;
    background: linear-gradient(145deg, #1e3a5f 0%, #0f172a 55%, #1a0a2e 100%);
    padding: 3rem;
    flex-direction: column;
    justify-content: space-between;
    align-items: flex-start;
    overflow: hidden;
    z-index: 1;
}
@media (min-width: 1024px) {
    .phms-left-panel { display: flex; }
    .fi-simple-main-ctn { margin-left: 50% !important; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
}

/* Grid dot bg */
.phms-left-panel::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
    background-size: 32px 32px;
    pointer-events: none;
}

/* Glowing orbs */
.phms-orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); opacity: 0.35; pointer-events: none;
}
.phms-orb-1 { width: 450px; height: 450px; top: -120px; left: -120px;
    background: radial-gradient(circle, #f59e0b, transparent 70%); }
.phms-orb-2 { width: 320px; height: 320px; bottom: 40px; right: -80px;
    background: radial-gradient(circle, #6366f1, transparent 70%); }
.phms-orb-3 { width: 200px; height: 200px; top: 40%; left: 50%;
    background: radial-gradient(circle, #10b981, transparent 70%); opacity: 0.2; }

/* Brand section */
.phms-brand { position: relative; z-index: 1; }
.phms-brand-logo { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 2.5rem; }
.phms-brand-icon {
    width: 54px; height: 54px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.75rem;
    box-shadow: 0 8px 24px rgba(245,158,11,0.5);
}
.phms-brand-name { font-size: 1.75rem; font-weight: 800; color: #fff; letter-spacing: -0.02em; font-family: ui-sans-serif, system-ui, sans-serif; }
.phms-brand-name span { color: #f59e0b; }
.phms-tagline {
    font-size: 2.75rem; font-weight: 800; line-height: 1.1;
    color: #fff; letter-spacing: -0.04em;
    margin-bottom: 1.25rem; max-width: 420px;
    font-family: ui-sans-serif, system-ui, sans-serif;
}
.phms-tagline em { color: #f59e0b; font-style: normal; }
.phms-desc {
    font-size: 1rem; color: rgba(255,255,255,0.65);
    line-height: 1.7; max-width: 380px;
    font-family: ui-sans-serif, system-ui, sans-serif;
}

/* Stats row */
.phms-stats { display: flex; gap: 1.5rem; margin-top: 2rem; position: relative; z-index: 1; }
.phms-stat {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 12px; padding: 0.9rem 1.1rem;
    backdrop-filter: blur(4px);
}
.phms-stat-num { font-size: 1.5rem; font-weight: 800; color: #f59e0b; font-family: ui-sans-serif, system-ui, sans-serif; }
.phms-stat-label { font-size: 0.75rem; color: rgba(255,255,255,0.6); margin-top: 0.1rem; font-family: ui-sans-serif, system-ui, sans-serif; }

/* Feature pills */
.phms-features { position: relative; z-index: 1; display: flex; flex-direction: column; gap: 0.6rem; }
.phms-pill {
    display: inline-flex; align-items: center; gap: 0.55rem;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    padding: 0.5rem 1rem; border-radius: 999px;
    color: rgba(255,255,255,0.85); font-size: 0.875rem; font-weight: 500;
    width: fit-content; backdrop-filter: blur(4px);
    font-family: ui-sans-serif, system-ui, sans-serif;
}
.phms-pill .dot { width: 7px; height: 7px; border-radius: 50%; background: #f59e0b; flex-shrink: 0; }

/* Mobile header - shown on small screens inside form area */
.phms-mobile-brand {
    display: flex; align-items: center; gap: 0.6rem;
    margin-bottom: 1.5rem;
    padding: 0 0 1.5rem 0;
    border-bottom: 1px solid #f1f5f9;
}
@media (min-width: 1024px) { .phms-mobile-brand { display: none !important; } }
.phms-mobile-icon {
    width: 42px; height: 42px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
}
.phms-mobile-name { font-size: 1.3rem; font-weight: 800; color: #0f172a; font-family: ui-sans-serif, system-ui, sans-serif; }
.phms-mobile-name span { color: #d97706; }

/* Credential card shown below the form */
.phms-cred-card {
    background: #fef9ec; border: 1px solid #fcd34d;
    border-radius: 12px; padding: 1.1rem 1.25rem;
    font-size: 0.82rem; color: #78350f; margin-top: 1.25rem;
    font-family: ui-sans-serif, system-ui, sans-serif;
}
.phms-cred-card strong {
    display: flex; align-items: center; gap: 0.4rem;
    margin-bottom: 0.65rem; color: #92400e; font-size: 0.84rem;
}
.phms-cred-card table { border-collapse: collapse; width: 100%; }
.phms-cred-card td { padding: 0.25rem 0.4rem 0.25rem 0; vertical-align: middle; }
.phms-cred-card td:first-child { font-weight: 600; color: #92400e; min-width: 115px; white-space: nowrap; }
.phms-cred-card code {
    background: rgba(217,119,6,0.14); padding: 0.1rem 0.4rem;
    border-radius: 4px; font-family: ui-monospace, monospace; font-size: 0.79rem;
}

/* Custom heading above the form card */
.phms-form-heading {
    text-align: center; margin-bottom: 1.5rem;
    font-family: ui-sans-serif, system-ui, sans-serif;
}
.phms-form-heading h2 { font-size: 1.5rem; font-weight: 800; color: #0f172a; margin: 0 0 0.3rem; }
.phms-form-heading p { font-size: 0.9rem; color: #64748b; margin: 0; }
</style>

{{-- Background gradient --}}
<div class="phms-auth-bg"></div>

{{-- Left decorative panel --}}
<div class="phms-left-panel">
    <div class="phms-orb phms-orb-1"></div>
    <div class="phms-orb phms-orb-2"></div>
    <div class="phms-orb phms-orb-3"></div>

    <div class="phms-brand">
        <div class="phms-brand-logo">
            <div class="phms-brand-icon">🖨️</div>
            <div class="phms-brand-name">PH<span>MS</span></div>
        </div>
        <div class="phms-tagline">Your entire press,<br><em>one platform.</em></div>
        <p class="phms-desc">
            Manage customers, quotations, design approvals, production workflows,
            inventory, wastage tracking and finance — all in one multi-tenant system
            purpose-built for printing businesses.
        </p>
        <div class="phms-stats">
            <div class="phms-stat">
                <div class="phms-stat-num">12+</div>
                <div class="phms-stat-label">User roles</div>
            </div>
            <div class="phms-stat">
                <div class="phms-stat-num">50+</div>
                <div class="phms-stat-label">Features</div>
            </div>
            <div class="phms-stat">
                <div class="phms-stat-num">∞</div>
                <div class="phms-stat-label">Presses</div>
            </div>
        </div>
    </div>

    <div class="phms-features">
        <div class="phms-pill"><span class="dot"></span> Dynamic service catalogue &amp; pricing engine</div>
        <div class="phms-pill"><span class="dot"></span> Design studio with artwork version control</div>
        <div class="phms-pill"><span class="dot"></span> Production tracking &amp; wastage reports</div>
        <div class="phms-pill"><span class="dot"></span> Real-time inventory ledger (stock / FIFO)</div>
        <div class="phms-pill"><span class="dot"></span> Multi-tenant, role-based access control</div>
    </div>
</div>

{{-- Mobile brand + form heading injected before the Filament card --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    var main = document.querySelector('.fi-simple-main');
    if (!main) return;

    // Mobile brand header
    var mobileBrand = document.createElement('div');
    mobileBrand.className = 'phms-mobile-brand';
    mobileBrand.innerHTML = '<div class="phms-mobile-icon">🖨️</div><div class="phms-mobile-name">PH<span>MS</span></div>';
    main.insertBefore(mobileBrand, main.firstChild);

    // Custom heading
    var heading = document.createElement('div');
    heading.className = 'phms-form-heading';
    heading.innerHTML = '<h2>Welcome back</h2><p>Sign in to your Printing House workspace</p>';
    main.insertBefore(heading, main.children[1]);

    // Credential card at the bottom
    var cred = document.createElement('div');
    cred.className = 'phms-cred-card';
    cred.innerHTML = '<strong>🔑 Demo credentials — password: <code>password</code></strong>'
        + '<table>'
        + '<tr><td>Super Admin</td><td><code>admin@phms.test</code></td></tr>'
        + '<tr><td>Press Owner</td><td><code>owner@addis.test</code></td></tr>'
        + '<tr><td>Designer</td><td><code>designer@addis.test</code></td></tr>'
        + '<tr><td>Production Mgr</td><td><code>production@addis.test</code></td></tr>'
        + '<tr><td>Storekeeper</td><td><code>store@addis.test</code></td></tr>'
        + '</table>';
    main.appendChild(cred);
});
</script>
