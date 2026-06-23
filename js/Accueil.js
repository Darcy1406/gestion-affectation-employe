image = document.querySelector('img');
body = document.querySelector('body');

btn_recherche_aff = document.querySelector('.btn_recherche_aff');
btn_non_affecter = document.querySelector('.btn_non_affecter');
btn_histo_emp = document.querySelector('.btn_histo_emp');

const text = document.querySelector('.title');
const strText = text.textContent;
const splitText = strText.split("");

text.textContent = "";

for (let i = 0; i < splitText.length; i++){
    text.innerHTML += "<span>" + splitText[i] + "</span>";

}

let char = 0;
let timer = setInterval(onTick, 50);

function onTick(){
    const span = text.querySelectorAll('span')[char];
    span.classList.add('span');
    span.classList.add('fade');
    
    char++
    if( char === splitText.length ){
        complete();
        return;
    }
}

function complete(){
    clearInterval(timer);
    timer = null;
}

// function diapo(){
//     var ressources =["dubai.jpg", "image_2.jpg", "image_3.jpg","gestion.jpg"];
//     var i = image.id;
//     if( i < 4 ){
//         image.src = "../ressources/" + ressources[i];
//         i = (image.id*1) + 1;
//         image.id = i;
//     }
//     else{
//         image.id = 0;
//     }
// }

// body.addEventListener('load', setInterval(diapo, 3000));
btn_recherche_aff.addEventListener('click', function(){
    window.open('../controller/RechercheHistoController.php', '_parent');
});
btn_non_affecter.addEventListener('click', function(){
    window.open('../controller/NonAffecterController.php', '_parent');
});
btn_histo_emp.addEventListener('click', function(){
    window.open('../controller/HistoEmpController.php', '_parent');
});