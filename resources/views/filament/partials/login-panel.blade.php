<style>
html{overflow:hidden!important;height:100%!important}
body{overflow:hidden!important;height:100%!important;margin:0!important}
.fi-body{background:#eef2f7!important}
.fi-simple-layout{position:fixed!important;inset:0!important;display:flex!important;flex-direction:row!important;align-items:center!important;justify-content:center!important;overflow:hidden!important;padding:1.25rem!important;min-height:unset!important;background:transparent!important;gap:1.5rem!important}
.fi-simple-main-ctn{all:unset!important;flex-shrink:0!important;width:360px!important;display:flex!important;align-items:center!important;justify-content:center!important;overflow:hidden!important}
.fi-simple-main.fi-width-lg{max-width:360px!important;width:360px!important}
.fi-simple-main{background:#ffffff!important;border-radius:18px!important;box-shadow:0 2px 6px rgba(0,0,0,.06),0 10px 32px rgba(0,0,0,.09)!important;padding:0!important;overflow:hidden!important;position:relative!important;border:none!important;max-height:96vh!important}
.fi-simple-main::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#38bdf8,#0ea5e9,#38bdf8);background-size:200%;animation:phms-sh 3s linear infinite;z-index:1}
@keyframes phms-sh{0%{background-position:200% 0}100%{background-position:-200% 0}}
.fi-simple-main .fi-simple-page{padding:0!important}
.fi-simple-main .fi-simple-page-content{padding:1.6rem 1.75rem!important;overflow:hidden!important}
.fi-simple-main .fi-simple-header{display:none!important}
.fi-simple-main .fi-fo-field{margin-bottom:0.55rem!important}
.fi-simple-main .fi-fo-field-label{font-size:0.76rem!important;font-weight:600!important;color:#374151!important}
.fi-simple-main .fi-input{height:40px!important;font-size:0.86rem!important;color:#1e293b!important;border:1.5px solid #e2e8f0!important;border-radius:9px!important;background:#f8fafc!important;transition:border-color .18s,box-shadow .18s!important;padding:0 0.85rem!important}
.fi-simple-main .fi-input:focus{outline:none!important;border-color:#0ea5e9!important;box-shadow:0 0 0 3px rgba(14,165,233,.12)!important;background:#fff!important}
.fi-simple-main input[type=checkbox]{accent-color:#0ea5e9!important}
.fi-simple-main [type="submit"]{background:linear-gradient(135deg,#0ea5e9 0%,#0284c7 100%)!important;border:none!important;border-radius:9px!important;box-shadow:0 3px 12px rgba(14,165,233,.4)!important;font-weight:700!important;font-size:0.88rem!important;height:40px!important;min-height:40px!important;color:#ffffff!important;letter-spacing:0.03em!important;transition:transform .15s,box-shadow .15s!important}
.fi-simple-main [type="submit"]:hover{transform:translateY(-1px)!important;box-shadow:0 6px 20px rgba(14,165,233,.45)!important}
.fi-simple-main [type="submit"] span,.fi-simple-main [type="submit"] *{color:#ffffff!important}
.phms-hdr{margin-bottom:1rem;font-family:ui-sans-serif,system-ui,sans-serif}
.phms-hdr-row{display:flex;align-items:center;gap:0.5rem;margin-bottom:0.25rem}
.phms-hdr-icon{width:34px;height:34px;background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1rem;box-shadow:0 3px 10px rgba(14,165,233,.35);flex-shrink:0}
.phms-hdr-name{font-size:1rem;font-weight:800;color:#0f172a}
.phms-hdr-name em{color:#0ea5e9;font-style:normal}
.phms-hdr h2{font-size:1.3rem;font-weight:800;color:#0f172a;margin:0 0 0.2rem;letter-spacing:-.02em}
.phms-hdr p{font-size:0.76rem;color:#64748b;margin:0;line-height:1.5}
.phms-sep{display:flex;align-items:center;gap:0.6rem;margin:0.65rem 0 0;font-size:0.68rem;color:#94a3b8;font-family:ui-sans-serif,system-ui,sans-serif}
.phms-sep::before,.phms-sep::after{content:'';flex:1;height:1px;background:#e2e8f0}
.phms-cred{margin-top:0.5rem;background:#f0f9ff;border:1.5px solid #bae6fd;border-radius:9px;padding:0.55rem 0.8rem;font-family:ui-sans-serif,system-ui,sans-serif}
.phms-cred-title{font-size:0.69rem;font-weight:700;color:#0369a1;margin-bottom:0.35rem;display:flex;align-items:center;gap:0.3rem}
.phms-cred-grid{display:grid;grid-template-columns:1fr 1fr;gap:0.1rem 0.4rem}
.phms-cred-role{font-size:0.68rem;font-weight:600;color:#0369a1;align-self:center}
.phms-cred-email{font-family:ui-monospace,monospace;font-size:0.64rem;background:rgba(14,165,233,.1);padding:0.06rem 0.28rem;border-radius:3px;color:#0c4a6e;align-self:center}
#phms-illo{flex:1;height:calc(100vh - 2.5rem);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1.5rem 1.5rem 1.5rem 0.5rem;position:relative;overflow:hidden;background:transparent}
#phms-illo::before{content:'';position:absolute;width:380px;height:380px;border-radius:50%;background:radial-gradient(circle,#bfdbfe,transparent 70%);top:-80px;left:-60px;opacity:0.55;pointer-events:none}
#phms-illo::after{content:'';position:absolute;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,#a5f3fc,transparent 70%);bottom:-40px;right:20px;opacity:0.45;pointer-events:none}
.phms-brand{position:relative;z-index:1;display:flex;align-items:center;gap:0.6rem;margin-bottom:1.5rem;align-self:flex-start}
.phms-brand-icon{width:40px;height:40px;background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;box-shadow:0 4px 12px rgba(14,165,233,.4)}
.phms-brand-name{font-size:1.35rem;font-weight:800;color:#0f172a;letter-spacing:-.02em;font-family:ui-sans-serif,system-ui,sans-serif}
.phms-brand-name em{color:#0ea5e9;font-style:normal}
.phms-svg-wrap{position:relative;z-index:1;width:100%;max-width:440px}
.phms-caption{position:relative;z-index:1;text-align:center;margin-top:1rem;font-family:ui-sans-serif,system-ui,sans-serif}
.phms-caption h3{font-size:1rem;font-weight:700;color:#0f172a;margin:0 0 0.25rem}
.phms-caption p{font-size:0.76rem;color:#64748b;margin:0;max-width:320px;line-height:1.6}
@media(max-width:860px){#phms-illo{display:none!important}.fi-simple-main-ctn{width:100%!important}}
</style>

<div id="phms-illo">
    <div class="phms-brand"><div class="phms-brand-icon">🖨️</div><div class="phms-brand-name">PH<em>MS</em></div></div>
    <div class="phms-svg-wrap">
        <svg viewBox="0 0 480 320" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="240" cy="295" rx="210" ry="18" fill="#dbeafe" opacity="0.5"/>
            <circle cx="360" cy="72" r="52" fill="#bae6fd" opacity="0.3"/>
            <circle cx="85" cy="190" r="36" fill="#a5f3fc" opacity="0.25"/>
            <rect x="55" y="208" width="370" height="18" rx="8" fill="#38bdf8"/>
            <rect x="55" y="222" width="370" height="10" rx="4" fill="#0284c7"/>
            <rect x="85" y="232" width="14" height="40" rx="4" fill="#0284c7"/>
            <rect x="381" y="232" width="14" height="40" rx="4" fill="#0284c7"/>
            <rect x="184" y="150" width="112" height="60" rx="7" fill="#1e293b"/>
            <rect x="190" y="156" width="100" height="47" rx="5" fill="#38bdf8" opacity="0.88"/>
            <rect x="198" y="163" width="55" height="4" rx="2" fill="white" opacity="0.7"/>
            <rect x="198" y="171" width="42" height="3" rx="2" fill="white" opacity="0.5"/>
            <rect x="198" y="178" width="48" height="3" rx="2" fill="white" opacity="0.5"/>
            <rect x="236" y="210" width="10" height="8" rx="2" fill="#1e293b"/>
            <rect x="226" y="217" width="30" height="4" rx="2" fill="#1e293b"/>
            <rect x="322" y="174" width="84" height="36" rx="7" fill="#f1f5f9"/>
            <rect x="338" y="165" width="52" height="11" rx="3" fill="white"/>
            <circle cx="124" cy="150" r="18" fill="#fde68a"/>
            <ellipse cx="124" cy="134" rx="18" ry="7" fill="#1e293b"/>
            <ellipse cx="124" cy="186" rx="18" ry="26" fill="#fbbf24"/>
            <rect x="114" y="210" width="12" height="48" rx="6" fill="#1e293b"/>
            <rect x="131" y="210" width="12" height="48" rx="6" fill="#1e293b"/>
            <ellipse cx="120" cy="258" rx="11" ry="5" fill="#0f172a"/>
            <ellipse cx="137" cy="258" rx="11" ry="5" fill="#0f172a"/>
            <circle cx="244" cy="162" r="18" fill="#fde68a"/>
            <ellipse cx="244" cy="147" rx="19" ry="9" fill="#1e293b"/>
            <ellipse cx="244" cy="192" rx="20" ry="18" fill="#f9a8d4"/>
            <rect x="377" y="192" width="18" height="18" rx="4" fill="#f97316"/>
            <rect x="385" y="173" width="4" height="20" rx="2" fill="#16a34a"/>
            <ellipse cx="377" cy="171" rx="11" ry="7" fill="#22c55e" transform="rotate(-18 377 171)"/>
            <ellipse cx="396" cy="167" rx="10" ry="6" fill="#16a34a" transform="rotate(18 396 167)"/>
            <rect x="58" y="128" width="26" height="33" rx="4" fill="white" stroke="#bae6fd" stroke-width="1.5" opacity="0.8"/>
            <circle cx="58" cy="88" r="3.5" fill="#38bdf8" opacity="0.5"/>
            <circle cx="428" cy="145" r="3.5" fill="#0ea5e9" opacity="0.5"/>
            <circle cx="298" cy="48" r="3.5" fill="#38bdf8" opacity="0.4"/>
        </svg>
    </div>
    <div class="phms-caption">
        <h3>Manage your printing business smarter</h3>
        <p>Quotations · Production · Design · Inventory · Finance · Payroll</p>
    </div>
</div>

<script>
(function(){
    var C=[['Super Admin','admin@phms.test'],['Press Owner','owner@addis.test'],
           ['Designer','designer@addis.test'],['Production Mgr','production@addis.test'],
           ['Storekeeper','store@addis.test']];
    function inject(){
        var main=document.querySelector('.fi-simple-main');
        if(!main)return;
        var content=main.querySelector('.fi-simple-page-content');
        if(!content)return;
        if(!content.querySelector('.phms-hdr')){
            var hdr=document.createElement('div');hdr.className='phms-hdr';
            hdr.innerHTML='<div class="phms-hdr-row"><div class="phms-hdr-icon">🖨️</div><div class="phms-hdr-name">PH<em>MS</em></div></div><h2>Welcome Back</h2><p>Sign in to your Printing House workspace</p>';
            content.insertBefore(hdr,content.firstChild);
        }
        if(!content.querySelector('.phms-cred')){
            var sep=document.createElement('div');sep.className='phms-sep';sep.textContent='Demo credentials';
            var rows=C.map(function(c){return '<div class="phms-cred-role">'+c[0]+'</div><div class="phms-cred-email">'+c[1]+'</div>';}).join('');
            var card=document.createElement('div');card.className='phms-cred';
            card.innerHTML='<div class="phms-cred-title">🔑 Password for all: <code style="font-family:monospace;background:rgba(14,165,233,.12);padding:0 .3rem;border-radius:3px;color:#0369a1;">password</code></div><div class="phms-cred-grid">'+rows+'</div>';
            content.appendChild(sep);content.appendChild(card);
        }
    }
    if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',inject);}else{inject();}
})();
</script>
