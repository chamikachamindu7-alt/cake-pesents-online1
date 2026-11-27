const cartKey='cakePresentsCart';
let cart=JSON.parse(localStorage.getItem(cartKey)||'[]');
const money=n=>'Rs. '+Number(n).toLocaleString('en-LK',{minimumFractionDigits:2,maximumFractionDigits:2});
const save=()=>{localStorage.setItem(cartKey,JSON.stringify(cart));renderCart();};
function renderCart(){
 const count=cart.reduce((s,i)=>s+i.quantity,0);
 document.getElementById('cart-count').textContent=count;
 document.getElementById('cart-items').innerHTML=cart.length?cart.map(i=>`<div class="cart-item"><img src="${safe(i.image)}" alt=""><div><b>${safe(i.name)}</b><small>${money(i.price)} × ${i.quantity}</small><div class="qty"><button data-action="minus" data-id="${i.id}">−</button><span>${i.quantity}</span><button data-action="plus" data-id="${i.id}">+</button><button data-action="remove" data-id="${i.id}" class="remove">Remove</button></div></div></div>`).join(''):'<p class="empty">Your basket is waiting for something sweet.</p>';
 document.getElementById('cart-total').textContent=money(cart.reduce((s,i)=>s+i.price*i.quantity,0));
}
function safe(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
document.querySelectorAll('.add-btn').forEach(b=>b.addEventListener('click',()=>{const id=Number(b.dataset.id);let item=cart.find(x=>x.id===id);if(item)item.quantity++;else cart.push({id,name:b.dataset.name,price:Number(b.dataset.price),image:b.dataset.image,quantity:1});save();b.textContent='Added ✓';setTimeout(()=>b.textContent='Add +',1000);}));
const drawer=document.getElementById('cart-drawer'),overlay=document.getElementById('cart-overlay');
function openCart(){drawer.classList.add('open');overlay.classList.add('show');}
function closeCart(){drawer.classList.remove('open');overlay.classList.remove('show');}
document.getElementById('open-cart').onclick=openCart;document.getElementById('close-cart').onclick=closeCart;overlay.onclick=closeCart;
document.getElementById('cart-items').addEventListener('click',e=>{const b=e.target.closest('button[data-action]');if(!b)return;const item=cart.find(x=>x.id===Number(b.dataset.id));if(!item)return;if(b.dataset.action==='plus')item.quantity++;if(b.dataset.action==='minus')item.quantity--;if(b.dataset.action==='remove')item.quantity=0;cart=cart.filter(x=>x.quantity>0);save();});
const search=document.getElementById('search'),category=document.getElementById('category'),sort=document.getElementById('sort'),grid=document.getElementById('product-grid');
function filterProducts(){const cards=[...grid.children];cards.forEach(c=>c.hidden=!(c.dataset.name.includes(search.value.toLowerCase())&&(!category.value||c.dataset.category===category.value)));const visible=cards.filter(c=>!c.hidden);visible.sort((a,b)=>sort.value==='low'?+a.dataset.price- +b.dataset.price:sort.value==='high'?+b.dataset.price- +a.dataset.price:0);visible.forEach(c=>grid.appendChild(c));}
[search,category,sort].forEach(el=>el.addEventListener('input',filterProducts));
document.querySelector('.menu-toggle').onclick=()=>document.getElementById('main-nav').classList.toggle('nav-open');
const modal=document.getElementById('checkout-modal');
document.getElementById('checkout').onclick=()=>{if(!cart.length){alert('Please add a cake first.');return;}document.getElementById('checkout-summary').textContent='Order total: '+money(cart.reduce((s,i)=>s+i.price*i.quantity,0));closeCart();modal.classList.add('show');};
document.getElementById('close-checkout').onclick=()=>modal.classList.remove('show');
document.querySelector('[name=delivery_date]').min=new Date().toISOString().slice(0,10);
document.getElementById('order-form').addEventListener('submit',async e=>{e.preventDefault();const form=e.currentTarget,msg=document.getElementById('form-message'),data=Object.fromEntries(new FormData(form).entries());data.items=cart.map(({id,quantity})=>({id,quantity}));const submit=form.querySelector('button[type=submit]');submit.disabled=true;msg.textContent='Sending your order...';try{const res=await fetch('api/place-order.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)});const result=await res.json();if(!res.ok)throw new Error(result.error||'Could not place order.');cart=[];save();form.reset();msg.textContent=`Thank you! Your order #${result.order_id} has been received. Total: ${money(result.total)}. We will contact you to confirm.`;}catch(err){msg.textContent=err.message;}finally{submit.disabled=false;}});
renderCart();