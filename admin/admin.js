'use strict';
const adminLoginUrl = document.currentScript?.dataset.loginUrl || '../pages/login.php?next=admin';
const $=s=>document.querySelector(s), esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const money=c=>new Intl.NumberFormat('pt-BR',{style:'currency',currency:'BRL'}).format(Number(c)/100);
const options=(o,selected='')=>Object.entries(o).map(([v,t])=>`<option value="${esc(v)}" ${v===selected?'selected':''}>${esc(t)}</option>`).join('');
let state=null,latest=null,view='dashboard',selectedId=null,loading=false,manualKey='',requestSeq=0;
function message(text,error=false){const p=document.createElement('p');p.className='notice'+(error?' error':'');p.textContent=text;$('#alerts').prepend(p);while($('#alerts').children.length>5)$('#alerts').lastElementChild.remove();}
function setView(next){view=next;$('#dashboard').hidden=next!=='dashboard';$('#order-section').hidden=!['dashboard','orders'].includes(next);$('#manual').hidden=next!=='new';$('#settings').hidden=next!=='settings';$('#title').textContent={dashboard:'Visão geral',orders:'Pedidos',new:'Novo pedido',settings:'Configurações'}[next];document.querySelectorAll('nav button').forEach(b=>b.setAttribute('aria-current',b.dataset.view===next?'page':'false'));}
document.querySelectorAll('[data-view]').forEach(b=>b.addEventListener('click',()=>{if(b.dataset.view==='new')resetManual();setView(b.dataset.view);}));
async function api(data){const r=await fetch('api.php',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({...data,token:state.token})});const result=await r.json();if(!r.ok||!result.ok)throw Error(result.message||'Não foi possível salvar.');return result;}
async function refresh(){const seq=++requestSeq;try{const params=new URLSearchParams(new FormData($('#filters')));if(latest!==null)params.set('since',latest);if(selectedId)params.set('id',selectedId);const r=await fetch('api.php?'+params,{cache:'no-store',credentials:'same-origin'});const data=await r.json();if(seq!==requestSeq)return;if(r.status===403){state=null;$('#orders').replaceChildren();$('#metrics').replaceChildren();$('#detail').close();location.replace(adminLoginUrl);return;}if(!r.ok||!data.ok)throw Error(data.message||'Não foi possível carregar.');
 const first=!state;state=data;if(latest!==null)for(const n of data.new){const text=`Novo pedido recebido! ${n.code} · ${n.name} · ${money(n.total)} · ${n.origin==='site'?'Site':'WhatsApp'}`;message(text);if('Notification'in window&&Notification.permission==='granted'&&navigator.serviceWorker?.controller){try{const reg=await navigator.serviceWorker.ready;await reg.showNotification('Novo pedido recebido!',{body:text,tag:'order-'+n.id,icon:'icon-192.png'});}catch{message('Aviso recebido no painel; notificação do dispositivo indisponível.');}}}latest=Number(data.latest);
 if(first){$('#status-filter').insertAdjacentHTML('beforeend',options(data.statuses));$('#manual-status').innerHTML=options(data.statuses);$('#manual-status option[value=cancelled]').remove();$('#manual-payment').innerHTML=options(data.payments);resetManual();}
 render();$('#connection').textContent='● Conectado · atualizado às '+new Date().toLocaleTimeString('pt-BR')+' · consulta a cada 10s';if(selectedId&&$('#detail').open)renderDetail();
 }catch(e){$('#connection').textContent='Sem atualização · '+e.message+' Nova tentativa automática em 10s.';}}
function render(){const m=state.metrics;$('#metrics').innerHTML=[['Faturamento pago',money(m.revenue)],['Vendas pagas / hoje',money(m.today)],['Vendas pagas / mês',money(m.month)],['Total de pedidos',m.total],['Pendentes',m.pending],['Em preparação',m.preparing],['Entregues',m.delivered],['Cancelados',m.cancelled],['Pedidos / Site',m.site],['Pedidos / WhatsApp',m.whatsapp]].map(([l,v])=>`<article><span>${l}</span><strong>${esc(v)}</strong></article>`).join('');$('#orders').innerHTML=state.orders.length?state.orders.map(o=>`<button class="order-card" data-id="${o.id}"><span class="order-customer"><strong>${esc(o.code)}</strong><small>${esc(o.customer.name)}</small><small>${esc(o.created_at)}</small></span><span class="order-channel">${o.origin==='site'?'Site':'WhatsApp'}<small>Pagamento: ${esc(state.payments[o.payment_status])}</small></span><span class="order-status"><span class="badge ${esc(o.status)}">${esc(state.statuses[o.status]||o.status)}</span></span><strong class="order-total">${money(o.total_cents)}</strong></button>`).join(''):'<div class="empty">Nenhum pedido encontrado. As compras da loja aparecerão aqui.</div>';$('#orders').querySelectorAll('[data-id]').forEach(b=>b.onclick=async()=>{selectedId=Number(b.dataset.id);$('#detail-content').dataset.revision='';$('#detail').showModal();$('#detail-content').textContent='Carregando detalhes…';await refresh();});}
const fields={name:'Nome completo',phone:'Telefone / WhatsApp',email:'E-mail (opcional)',address:'Endereço',number:'Número',complement:'Complemento (opcional)',neighborhood:'Bairro (opcional)',zip:'CEP',city:'Cidade',state:'UF',payment:'Forma de pagamento'};
$('#customer-fields').innerHTML=Object.entries(fields).map(([key,label])=>`<label>${label}<input name="${key}" maxlength="${key==='state'?2:250}" ${['email','complement','neighborhood','number'].includes(key)?'':'required'} ${key==='email'?'type="email"':''}></label>`).join('');
function resetManual(){
 if(!state)return;
 const form=$('#manual-form');
 form.reset();
 form.elements.id.value='';
 form.elements.revision.value='';
 $('#manual-title').textContent='Pedido do WhatsApp';
 $('#items').replaceChildren();
 const randomBytes=crypto.getRandomValues(new Uint8Array(16));
 manualKey=Array.from(randomBytes,byte=>byte.toString(16).padStart(2,'0')).join('');
 addItem();
}
function productImage(src){if(!src)return '';try{const u=new URL(src,location.href);if(u.origin===location.origin||u.protocol==='https:')return u.href;}catch{}return '';}
function addItem(item=null){const row=document.createElement('div');row.className='item-row';row.innerHTML=`<div class="grid"><label>Produto<select class="product" required><option value="">Selecione</option>${state.products.map(p=>`<option value="${p.id}">${esc(p.name)}</option>`).join('')}</select></label><label>Tamanho<select class="size" required></select></label><label>Cor<select class="color" required></select></label><label>Quantidade<input class="quantity" type="number" min="1" max="1000" value="1" required></label><label>Unitário (R$)<input class="price" type="number" min="0" max="9999999" step="0.01" required></label></div><div class="item-info"></div><button type="button" class="remove">Remover item</button>`;const select=row.querySelector('.product');const update=()=>{const p=state.products.find(p=>p.id===Number(select.value));row.querySelector('.size').innerHTML=p?options(Object.fromEntries(p.sizes.map(v=>[v,v]))):'';row.querySelector('.color').innerHTML=p?options(Object.fromEntries(p.colors.map(v=>[v,v]))):'';row.querySelector('.price').value=p?p.price:'';row.querySelector('.item-info').innerHTML=p?`<img src="${esc(productImage(p.images[0]))}" alt="${esc(p.name)}"><p>${esc(p.description)}<br>Estoque: ${p.stock}</p>`:'';total();};select.onchange=update;row.querySelector('.remove').onclick=()=>{row.remove();total();};row.addEventListener('input',total);$('#items').append(row);if(item){select.value=item.id;update();row.querySelector('.size').value=item.size;row.querySelector('.color').value=item.color;row.querySelector('.quantity').value=item.quantity;row.querySelector('.price').value=(item.priceCents/100).toFixed(2);}total();}
function total(){let sum=0;$('#items').querySelectorAll('.item-row').forEach(r=>sum+=Math.round(Number(r.querySelector('.price').value)*100)*Number(r.querySelector('.quantity').value));const f=$('#manual-form');$('#manual-total').textContent='Total: '+money(sum-Math.round(Number(f.elements.discount.value)*100)+Math.round(Number(f.elements.shipping.value)*100));}
$('#add-item').onclick=()=>addItem();$('#manual-form').addEventListener('input',total);
$('#manual-form').onsubmit=async e=>{e.preventDefault();if(loading||!state)return;loading=true;const form=e.currentTarget,button=form.querySelector('[type=submit]');button.disabled=true;try{const f=new FormData(form),customer={};Object.keys(fields).forEach(k=>customer[k]=f.get(k));customer.notes=f.get('notes');const items=[...$('#items').children].map(r=>({id:Number(r.querySelector('.product').value),size:r.querySelector('.size').value,color:r.querySelector('.color').value,quantity:Number(r.querySelector('.quantity').value),price:r.querySelector('.price').value}));await api({action:'manual',requestKey:manualKey,id:Number(f.get('id')),revision:Number(f.get('revision')),customer,items,discount:f.get('discount'),shipping:f.get('shipping'),status:f.get('status'),payment_status:f.get('payment_status')});message('Pedido salvo.');resetManual();setView('orders');await refresh();}catch(e){message(e.message,true);}finally{loading=false;button.disabled=false;}};
function renderDetail(){const o=state.orders.find(o=>Number(o.id)===selectedId);if(!o){$('#detail-content').textContent='Pedido fora dos filtros atuais. Feche e limpe os filtros para encontrá-lo.';return;}const revision=o.id+':'+o.revision;if($('#detail-content').dataset.revision===revision)return;$('#detail-content').dataset.revision=revision;const c=o.customer;const phone=c.phone.replace(/\D/g,'');const whatsapp=phone.length<=11?'55'+phone:phone;$('#detail-content').innerHTML=`<span class="eyebrow">${o.origin==='site'?'SITE':'WHATSAPP'} / ${esc(o.created_at)}</span><div class="detail-heading"><h2 id="detail-title">${esc(o.code)}</h2><button type="button" class="danger" id="delete-order">Excluir pedido</button></div><p id="detail-action-error" class="notice error" role="alert" hidden></p><h3>${esc(c.name)}</h3><p>${esc(c.phone)} · ${esc(c.email)}<br>${esc(c.address)}, ${esc(c.number)} ${esc(c.complement)}<br>${esc(c.neighborhood)} · ${esc(c.city)} / ${esc(c.state||'')} · CEP ${esc(c.zip)}</p><div class="detail-actions"><a href="https://wa.me/${whatsapp}" target="_blank" rel="noopener">Conversar no WhatsApp ↗</a><button id="copy">Copiar informações</button>${o.origin==='whatsapp'&&!['shipped','delivered','cancelled'].includes(o.status)?'<button id="edit">Editar pedido manual</button>':''}</div>${o.items.map(i=>`<div class="product-line">${i.image?`<img src="${esc(productImage(i.image))}" alt="${esc(i.name)}">`:''}<div><strong>${esc(i.name)}</strong><small> ${esc(i.size)} / ${esc(i.color)}</small><p>${esc(i.description||'')}</p><span>${i.quantity} × ${money(i.priceCents)} = ${money(i.priceCents*i.quantity)}</span></div></div>`).join('')}<p>Subtotal: ${money(o.subtotal_cents)}<br>Desconto: ${money(o.discount_cents)}<br>Frete: ${money(o.shipping_cents)}${o.origin==='site'?' (a combinar na loja)':''}</p><p class="total">Total: ${money(o.total_cents)}</p><p>Pagamento: ${esc(c.payment)} · ${esc(state.payments[o.payment_status])}</p><p class="order-notes">Observações: ${esc(c.notes)}</p><form id="update-status"><div class="grid"><label>Pedido<select name="status">${options(Object.fromEntries(Object.entries(state.statuses).filter(([status])=>status===o.status||(state.statusTransitions[o.status]||[]).includes(status))),o.status)}</select></label><label>Pagamento<select name="payment_status">${options(state.payments,o.payment_status)}</select></label></div><p class="muted">Pagamento pago exige conferência do recebimento. Cancelar devolve estoque e não realiza reembolso.</p><button class="primary">Salvar status</button></form><h3>Histórico</h3><ul class="history">${state.history.map(h=>`<li>${esc(h.message)}<small>${esc(h.created_at)} · ${esc(h.admin_name||'Checkout / sistema')}</small></li>`).join('')||'<li>Pedido anterior ao histórico detalhado.</li>'}</ul>`;
 $('#delete-order').onclick = async event => {
     const button = event.currentTarget;
     const error = $('#detail-action-error');
     let prompt = `Excluir o pedido ${o.code}? Ele sairá da lista e dos relatórios.`;
     if (['pending', 'confirmed', 'preparing', 'ready'].includes(o.status)) {
         prompt += ' Os itens reservados voltarão ao estoque.';
     }
     if (o.payment_status === 'paid') prompt += ' A exclusão não faz reembolso.';
     if (!window.confirm(prompt)) return;

     button.disabled = true;
     error.hidden = true;
     try {
         await api({action: 'delete', id: o.id, revision: o.revision, confirm_delete: true});
         $('#detail').close();
         selectedId = null;
         message(`Pedido ${o.code} excluído.`);
         await refresh();
     } catch (failure) {
         error.textContent = failure.message;
         error.hidden = false;
         button.disabled = false;
     }
 };
 $('#copy').onclick=async()=>{try{await navigator.clipboard.writeText($('#detail-content').innerText);message('Informações copiadas.');}catch{message('Não foi possível copiar. Selecione o texto manualmente.',true);}};
 if($('#edit'))$('#edit').onclick=()=>{resetManual();const f=$('#manual-form');f.elements.id.value=o.id;f.elements.revision.value=o.revision;Object.keys(fields).forEach(k=>f.elements[k].value=c[k]||'');f.elements.notes.value=c.notes||'';f.elements.discount.value=(o.discount_cents/100).toFixed(2);f.elements.shipping.value=(o.shipping_cents/100).toFixed(2);f.elements.status.value=o.status;f.elements.payment_status.value=o.payment_status;$('#items').replaceChildren();o.items.forEach(addItem);$('#manual-title').textContent='Editar '+o.code;$('#detail').close();setView('new');total();};
 $('#update-status').onsubmit=async e=>{e.preventDefault();const f=new FormData(e.currentTarget),status=f.get('status');const cancel=status==='cancelled'&&o.status!=='cancelled';if(cancel&&!confirm('Cancelar este pedido e devolver os itens ao estoque?'))return;const b=e.currentTarget.querySelector('button');b.disabled=true;try{await api({action:'status',id:o.id,revision:o.revision,status,payment_status:f.get('payment_status'),confirm_cancel:cancel});await refresh();message('Status atualizado.');}catch(e){const error=$('#detail-action-error');error.textContent=e.message;error.hidden=false;}finally{b.disabled=false;}};
}
$('#close-detail').onclick=()=>$('#detail').close();$('#detail').addEventListener('close',()=>selectedId=null);
let debounce;$('#filters').addEventListener('input',()=>{clearTimeout(debounce);debounce=setTimeout(refresh,300);});$('#filters').onsubmit=e=>{e.preventDefault();refresh();};
$('#export').onclick=()=>{if(!state)return;const safe=v=>{v=String(v??'');if(/^[=+@\-\t\r]/.test(v))v="'"+v;return '"'+v.replaceAll('"','""')+'"';};const rows=[['Pedido','Cliente','Telefone','Origem','Status','Pagamento','Total','Data'],...state.orders.map(o=>[o.code,o.customer.name,o.customer.phone,o.origin,state.statuses[o.status],state.payments[o.payment_status],(o.total_cents/100).toFixed(2),o.created_at])];const url=URL.createObjectURL(new Blob(['\ufeff'+rows.map(r=>r.map(safe).join(';')).join('\r\n')],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='solid-pedidos-filtrados.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);};
const installButtons = document.querySelectorAll('[data-install-app]');
const installHelp = $('#install-help');
let installPrompt = null;

function showInstalledApp() {
    installPrompt = null;
    installButtons.forEach(button => { button.hidden = true; });
    if (installHelp.open) installHelp.close();
    $('#install-status').textContent = 'SØLID Admin instalado.';
}

function showInstallHelp() {
    if (!installButtons[0].hidden && !installHelp.open) installHelp.showModal();
}

$('#install-https').hidden = window.isSecureContext;
if (window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true) {
    showInstalledApp();
} else {
    window.addEventListener('beforeinstallprompt', event => {
        event.preventDefault();
        installPrompt = event;
    });
    window.addEventListener('appinstalled', showInstalledApp);
}

installButtons.forEach(button => button.addEventListener('click', async () => {
    if (!installPrompt) {
        showInstallHelp();
        return;
    }

    const prompt = installPrompt;
    installPrompt = null;
    installButtons.forEach(button => { button.disabled = true; });
    try {
        await prompt.prompt();
        const choice = await prompt.userChoice;
        if (choice?.outcome !== 'accepted') showInstallHelp();
    } catch {
        showInstallHelp();
    } finally {
        installButtons.forEach(button => { button.disabled = false; });
    }
}));
$('#notify').onclick=async()=>{if(!('Notification'in window)||!('serviceWorker'in navigator)){message('Este navegador não oferece alertas compatíveis. Use os avisos dentro do painel.');return;}try{const result=await Notification.requestPermission();message(result==='granted'?'Alertas autorizados com o painel aberto.':'Permissão não concedida. Os avisos continuam dentro do painel.');}catch{message('O navegador não permitiu ativar os alertas.',true);}};
if('serviceWorker'in navigator)navigator.serviceWorker.register('sw.js',{scope:'./'}).catch(()=>message('O serviço do aplicativo não iniciou. Confira a conexão e abra o painel por HTTPS.',true));
setView('dashboard');refresh();setInterval(()=>{if(!document.hidden)refresh();},10000);document.addEventListener('visibilitychange',()=>{if(!document.hidden)refresh();});
