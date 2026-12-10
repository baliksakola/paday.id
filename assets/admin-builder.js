(()=>{
 const list=document.getElementById('builderList'),form=document.getElementById('homepageForm'),hidden=document.getElementById('sectionOrder');
 if(!list||!form||!hidden)return;
 let dragged=null;
 const sync=()=>hidden.value=JSON.stringify([...list.querySelectorAll('[data-section]')].map(el=>el.dataset.section));
 list.addEventListener('click',e=>{const row=e.target.closest('[data-section]');if(!row)return;if(e.target.closest('.move-up')&&row.previousElementSibling)list.insertBefore(row,row.previousElementSibling);if(e.target.closest('.move-down')&&row.nextElementSibling)list.insertBefore(row.nextElementSibling,row);sync();});
 list.addEventListener('dragstart',e=>{const row=e.target.closest('[data-section]');if(!row)return;dragged=row;row.classList.add('is-dragging');e.dataTransfer.effectAllowed='move';});
 list.addEventListener('dragend',()=>{if(dragged)dragged.classList.remove('is-dragging');dragged=null;sync();});
 list.addEventListener('dragover',e=>{e.preventDefault();const target=e.target.closest('[data-section]');if(!dragged||!target||target===dragged)return;const r=target.getBoundingClientRect();list.insertBefore(dragged,e.clientY<r.top+r.height/2?target:target.nextElementSibling);});
 form.addEventListener('submit',sync);sync();
})();