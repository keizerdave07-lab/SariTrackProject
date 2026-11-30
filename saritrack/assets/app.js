document.addEventListener('submit',e=>{const m=e.target.dataset.confirm;if(m&&!confirm(m))e.preventDefault()});
const pt=document.getElementById('pt');
if(pt)pt.addEventListener('change',()=>document.getElementById('ub').hidden=pt.value!=='utang');
