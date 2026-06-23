btn_open_modal = document.querySelector('.btn_open_modal');
btn_close_modal = document.querySelector('#sup');
modal_window = document.querySelector('#content');

btn_open_modal.addEventListener('click', function(){
    modal_window.classList.toggle('is-active');
});

btn_close_modal.addEventListener('click', function(){
    modal_window.classList.toggle('is-active');
});