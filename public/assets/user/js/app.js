/* Theme toggle is inline in __styles.blade.php (runs before CSS). */

/* ===== DASHBOARD PAGES ===== */
document.addEventListener('DOMContentLoaded',()=>{
  if(!document.getElementById('sideToggle'))return;
  const $=s=>document.querySelector(s);

  // Sidebar: mini mode on desktop, offcanvas below 992px
  $('#sideToggle').addEventListener('click',()=>{
    if(innerWidth>=992){document.body.classList.toggle('mini');setTimeout(()=>chart&&chart.resize(),250)}
    else bootstrap.Offcanvas.getOrCreateInstance('#sidebar').toggle();
  });
  $('#sidebar').addEventListener('click',e=>{if(e.target.closest('[data-bs-toggle=collapse]'))document.body.classList.remove('mini')});

  // DYNAMIC: replace labels/data with backend JSON
  const chart=$('#growth')&&new Chart($('#growth'),{type:'line',
    data:{labels:['Jul','Aug','Sep','Oct','Nov','Dec'],datasets:[{label:'Portfolio (USD)',data:[82000,89000,94500,103000,115000,128450],borderColor:'#C9A54C',backgroundColor:({chart:c})=>{const a=c.chartArea;if(!a)return 'transparent';const g=c.ctx.createLinearGradient(0,a.top,0,a.bottom);g.addColorStop(0,'rgba(201,165,76,.18)');g.addColorStop(1,'rgba(201,165,76,0)');return g},fill:true,tension:.35}]},
    options:{maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{},y:{}}}});
  const paint=()=>{const c=getComputedStyle(document.documentElement);
    Object.values(chart.options.scales).forEach(a=>{a.ticks={color:c.getPropertyValue('--v-muted')};a.grid={color:c.getPropertyValue('--v-line')}});chart.update()};
  if(chart){paint();document.addEventListener('themechange',paint)}

  // DYNAMIC: fetch each timeframe from the backend
  const ranges={'7D':['Thu,Fri,Sat,Sun,Mon,Tue,Wed',[126900,127100,126800,127400,127900,128100,128450]],'1M':['W1,W2,W3,W4',[121000,123500,126200,128450]],'6M':['Jul,Aug,Sep,Oct,Nov,Dec',[82000,89000,94500,103000,115000,128450]],'1Y':['Q1,Q2,Q3,Q4',[61000,76000,94500,128450]],ALL:['2023,2024,2025,2026',[18000,39000,61000,128450]]};
  document.querySelectorAll('[data-range]').forEach(b=>b.addEventListener('click',()=>{
    const [l,v]=ranges[b.dataset.range];chart.data.labels=l.split(',');chart.data.datasets[0].data=v;chart.update();
    document.querySelectorAll('[data-range]').forEach(x=>x.classList.toggle('active',x===b));
  }));
  addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();$('#quickSearch').focus()}});

  /* DYNAMIC: for server-side processing, empty the <tbody> and add:
     serverSide:true, processing:true, ajax:'/api/transactions',
     columns:[{data:'ref'},{data:'investor'},{data:'plan'},{data:'amount'},{data:'date'},{data:'status'},{data:'actions',orderable:false}]
     Escape user data on the server. Exports then cover only the loaded page. */
  const cols={columns:':not(:last-child)'};
  const table=new DataTable('#tx',{responsive:true,order:[[4,'desc']],columnDefs:[{targets:-1,orderable:false}],
    layout:{topStart:['pageLength',{buttons:['csv','excel','print'].map(x=>({extend:x,exportOptions:cols,className:'btn btn-sm btn-soft'}))}],topEnd:'search'}});
  $('#quickSearch').addEventListener('input',e=>table.search(e.target.value).draw());

  const toast=(title,icon='success')=>Swal.fire({toast:true,position:'top-end',icon,title,showConfirmButton:false,timer:2500,timerProgressBar:true});
  document.addEventListener('click',e=>{
    const b=e.target.closest('[data-action]');if(!b)return;
    const act=b.dataset.action;
    if(act==='toast')return toast('Changes saved');
    if(act==='load'){const h=b.innerHTML;b.disabled=true;b.innerHTML='<span class="spinner-border spinner-border-sm"></span> Processing';
      return setTimeout(()=>{b.disabled=false;b.innerHTML=h},1800)}
    let tr=b.closest('tr');if(tr.classList.contains('child'))tr=tr.previousElementSibling;
    const row=table.row(tr),ref=tr.cells[0].textContent.trim();
    if(act==='view')return Swal.fire({title:ref,text:tr.cells[1].textContent.trim()+', '+tr.cells[3].textContent.trim()});
    if(act==='edit')return Swal.fire({title:'Edit name',input:'text',inputValue:tr.cells[1].textContent.trim(),showCancelButton:true,inputValidator:v=>v.trim()?undefined:'Enter a name'}).then(r=>{
      if(!r.isConfirmed)return;const c=tr.cells[1].cloneNode(true);c.lastChild.textContent=r.value.trim();
      table.cell(row.index(),1).data(c.innerHTML).draw(false);toast('Name updated'); // DYNAMIC: save to backend first
    });
    if(act==='suspend')return Swal.fire({title:'Suspend '+ref+'?',icon:'warning',showCancelButton:true,confirmButtonText:'Suspend',customClass:{popup:'danger'}}).then(r=>{
      if(!r.isConfirmed)return;table.cell(row.index(),5).data('<span class="st st-danger">Suspended</span>').draw(false);toast(ref+' suspended');
    });
    const del=act==='delete';
    Swal.fire({title:(del?'Delete ':'Approve ')+ref+'?',text:del?'This removes the record.':'This marks the record as active.',icon:del?'warning':'question',showCancelButton:true,confirmButtonText:del?'Delete':'Approve',customClass:{popup:del?'danger':''},confirmButtonColor:del?'#dc3545':'#C9A54C'}).then(r=>{
      if(!r.isConfirmed)return;
      // DYNAMIC: send the request with a CSRF token; update the table only on success
      if(del)row.remove().draw(false);
      else{table.cell(row.index(),5).data('<span class="st st-success">Active</span>');table.draw(false)}
      toast(ref+(del?' deleted':' approved'));
    });
  });

  // Transactions page filters (client side; send these as query parameters when server side)
  const bar=$('#filters');
  if(bar){
    table.search.fixed('filters',(str,d)=>{const f=Object.fromEntries(new FormData(bar));
      return (!f.type||d[2].trim()===f.type)&&(!f.status||d[5].replace(/<[^>]*>/g,'').trim()===f.status)&&(!f.from||d[4].trim()>=f.from)&&(!f.to||d[4].trim()<=f.to)});
    bar.addEventListener('input',()=>table.draw());
    bar.addEventListener('reset',()=>setTimeout(()=>table.draw()));
  }
});

/* ===== FRONTEND PAGES ===== */
document.addEventListener('DOMContentLoaded',()=>{
  if(!document.getElementById('amount'))return;
  const $=id=>document.getElementById(id);
  const nav=$('nav'),glass=()=>nav.classList.toggle('scrolled',scrollY>10);
  addEventListener('scroll',glass,{passive:true});glass();
  document.querySelectorAll('#menu a[href^="#"]').forEach(a=>a.addEventListener('click',()=>bootstrap.Collapse.getInstance($('menu'))?.hide()));
  if(!matchMedia('(prefers-reduced-motion: reduce)').matches)new bootstrap.Carousel($('slider'),{interval:6000,pause:'hover'}).cycle();
  const money=n=>n.toLocaleString('en-US',{style:'currency',currency:'USD'});
  const calc=()=>{
    const p=Math.max(0,+$('amount').value||0),r=+$('plan').value/100,m=+$('months').value;
    const total=p*(1+r*m); // simple (non-compounding) illustration
    $('monthsOut').textContent=m;$('profit').textContent=money(total-p);$('total').textContent=money(total);
  };
  ['amount','plan','months'].forEach(i=>$(i).addEventListener('input',calc));calc();
});

/* ===== AUTH PAGES ===== */
document.addEventListener('DOMContentLoaded',()=>{
  if(!document.querySelector('.auth'))return;
  const form=document.querySelector('form'),inputs=[...form.querySelectorAll('input:not([type=hidden])')];
  document.querySelectorAll('[data-eye]').forEach(b=>b.addEventListener('click',()=>{
    const i=document.getElementById(b.dataset.eye),show=i.type==='password';
    i.type=show?'text':'password';b.setAttribute('aria-label',show?'Hide password':'Show password');
    b.firstElementChild.className='bi bi-eye'+(show?'-slash':'');
  }));
  const check=i=>{
    if(i.dataset.match)i.setCustomValidity(i.value===form.elements[i.dataset.match].value?'':'Mismatch');
    const ok=i.checkValidity(),mark=i.type!=='checkbox'&&(i.value||i.required);
    i.classList.toggle('is-invalid',!ok);i.classList.toggle('is-valid',ok&&!!mark);
  };
  form.addEventListener('input',e=>{
    if(form.classList.contains('checked'))inputs.forEach(check);
    const meter=document.getElementById('meter');
    if(meter&&e.target.name==='password'){const v=e.target.value;
      const n=[v.length>=8,v.length>=12,/[a-z]/.test(v)&&/[A-Z]/.test(v),/\d/.test(v)&&/[^A-Za-z0-9]/.test(v)].filter(Boolean).length;
      meter.style.width=n*25+'%';meter.className='progress-bar bg-'+(n<2?'danger':n<4?'warning':'success');
      document.getElementById('strength').textContent='Password strength: '+['very weak','weak','fair','good','strong'][n];}
  });
  form.addEventListener('submit',e=>{
    if(form.hasAttribute('data-backend-form'))return; // backend handles this form
    e.preventDefault();
    form.classList.add('checked');inputs.forEach(check);
    form.querySelector('.alert').classList.toggle('d-none',!form.checkValidity());
    // DEMO ONLY: moves to the next step without sending or verifying anything
    if(form.dataset.next&&form.checkValidity())setTimeout(()=>location.href=form.dataset.next,900);
  });
});

/* ===== OTP PAGE ===== */
document.addEventListener('DOMContentLoaded',()=>{
  const wrap=document.querySelector('.otp');if(!wrap)return;
  const box=[...wrap.children],hidden=document.getElementById('otp');
  const sync=()=>hidden.value=box.map(b=>b.value).join('');
  const fill=(text,start)=>{
    const d=text.replace(/\D/g,'');if(d.length>=6)start=0;
    [...d].slice(0,6-start).forEach((c,k)=>box[start+k].value=c);
    if(d)box[Math.min(start+d.length,5)].focus();sync();
  };
  box.forEach((b,i)=>{
    b.addEventListener('focus',()=>b.select());
    b.addEventListener('input',()=>{const v=b.value;b.value='';fill(v,i);sync()});
    b.addEventListener('paste',e=>{e.preventDefault();fill(e.clipboardData.getData('text'),i);
      b.dispatchEvent(new Event('change',{bubbles:true}))});
    b.addEventListener('keydown',e=>{
      if(e.key==='Backspace'&&!b.value&&i){e.preventDefault();box[i-1].value='';box[i-1].focus();sync()}
      if(e.key==='ArrowLeft'&&i){e.preventDefault();box[i-1].focus()}
      if(e.key==='ArrowRight'&&i<5){e.preventDefault();box[i+1].focus()}
    });
  });
  box[0].focus();
  const btn=document.getElementById('resend');let left=60,timer;
  const tick=()=>{btn.textContent=left?'Resend code in '+left+'s':'Resend code';btn.disabled=left>0;if(!left)clearInterval(timer);else left--};
  const start=()=>{left=60;tick();timer=setInterval(tick,1000)};
  btn.addEventListener('click',start); // DYNAMIC: request a new code here
  start();
});

/* ===== THEME SWITCH STATE ===== */
document.addEventListener('DOMContentLoaded',()=>{
  const sync=()=>document.querySelectorAll('.theme-switch').forEach(b=>b.setAttribute('aria-checked',document.documentElement.getAttribute('data-bs-theme')==='dark'));
  sync();document.addEventListener('themechange',sync);
});