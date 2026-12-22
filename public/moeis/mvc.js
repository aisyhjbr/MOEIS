document.querySelector('[data-sidebar-toggle]')?.addEventListener('click',()=>document.querySelector('.sidebar')?.classList.toggle('collapsed'));
document.querySelectorAll('form[data-confirm]').forEach(form=>form.addEventListener('submit',event=>{if(!confirm(form.dataset.confirm))event.preventDefault()}));
