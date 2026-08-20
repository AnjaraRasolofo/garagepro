document.querySelectorAll('[data-nav-toggle]').forEach(
    button=>button.addEventListener('click',()=>document.querySelector('nav')?.classList.toggle('open')
));

    document.querySelectorAll('[data-confirm]').forEach(
        element=>element.addEventListener('click', event=>{
                if(!confirm(element.dataset.confirm||'Confirmer cette action ?')
                )event.preventDefault()
        }
    ));
