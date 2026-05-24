/* TaskFlow — Arabic RTL app.js */
document.addEventListener('DOMContentLoaded', () => {

  // شريط جانبي (موبايل)
  const sidebar    = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menuToggle');
  const sideOverlay= document.getElementById('sideOverlay');
  menuToggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    sideOverlay?.classList.toggle('open');
  });
  sideOverlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    sideOverlay?.classList.remove('open');
  });

  // القوائم المنسدلة
  document.querySelectorAll('[data-dropdown]').forEach(t => {
    t.addEventListener('click', e => {
      e.stopPropagation();
      const m = document.getElementById(t.dataset.dropdown);
      document.querySelectorAll('.dropdown-menu.open').forEach(x => { if(x!==m) x.classList.remove('open'); });
      m?.classList.toggle('open');
    });
  });
  document.addEventListener('click', () => document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open')));

  // النوافذ المنبثقة
  document.querySelectorAll('[data-modal-open]').forEach(b => b.addEventListener('click', () => document.getElementById(b.dataset.modalOpen)?.classList.add('open')));
  document.querySelectorAll('.modal-overlay').forEach(el => el.addEventListener('click', e => { if(e.target===el) el.classList.remove('open'); }));

  // إغلاق تلقائي لرسائل النجاح
  document.querySelectorAll('.flash-message').forEach(el => {
    setTimeout(() => { el.style.transition='opacity .4s,transform .4s'; el.style.opacity='0'; el.style.transform='translateX(-20px)'; setTimeout(()=>el.remove(),400); }, 4000);
  });

  // تأكيد الحذف
  document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('click', e => { if(!confirm(el.dataset.confirm)) e.preventDefault(); }));

  // شريط التقدم التفاعلي
  document.querySelectorAll('.progress-range').forEach(input => {
    const display = document.getElementById(input.dataset.display);
    const bar     = document.getElementById(input.dataset.bar);
    const update  = () => {
      const v = input.value;
      if(display) display.textContent = v + '%';
      if(bar) { bar.style.width = v+'%'; bar.className='progress-bar-fill '+(v>=100?'green':v>=60?'':'amber'); }
    };
    input.addEventListener('input', update); update();
  });

  // التمرير التلقائي للرسائل
  const mc = document.getElementById('messagesContainer');
  if(mc) mc.scrollTop = mc.scrollHeight;

  // عداد الأحرف
  document.querySelectorAll('textarea[data-max]').forEach(ta => {
    const max = parseInt(ta.dataset.max);
    const counter = document.createElement('span');
    counter.className='text-xs text-muted'; counter.style.marginTop='4px'; counter.style.display='block';
    ta.parentNode.appendChild(counter);
    const update = () => { counter.textContent=ta.value.length+' / '+max; counter.style.color=ta.value.length>max*.9?'var(--amber)':''; };
    ta.addEventListener('input', update); update();
  });

  // الدوائر الصغيرة للتقدم
  document.querySelectorAll('[data-donut]').forEach(el => {
    const val  = parseInt(el.dataset.donut)||0;
    const size = 40; const r=15; const circ=2*Math.PI*r; const dash=(val/100)*circ;
    const color= val>=100?'#10b981':val>=60?'#6366f1':val>=30?'#f59e0b':'#ef4444';
    el.innerHTML=`<svg width="${size}" height="${size}" viewBox="0 0 ${size} ${size}">
      <circle cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="rgba(99,120,160,0.15)" stroke-width="4"/>
      <circle cx="${size/2}" cy="${size/2}" r="${r}" fill="none" stroke="${color}" stroke-width="4"
        stroke-dasharray="${dash} ${circ}" stroke-linecap="round" transform="rotate(-90 ${size/2} ${size/2})"/>
      <text x="${size/2}" y="${size/2+4}" text-anchor="middle" font-size="9" font-weight="700" fill="${color}" font-family="Tajawal">${val}%</text>
    </svg>`;
  });

  // فلترة جهات الاتصال
  window.filterContacts = q => document.querySelectorAll('#contactList .contact-item').forEach(el => {
    el.style.display = el.dataset.name.includes(q.toLowerCase()) ? '' : 'none';
  });

});
