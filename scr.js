let index = 0;

const slider = document.getElementById("slider");
const totalSlides = slider.children.length;

function moveSlide(step){
    index += step;

    if(index >= totalSlides) index = 0;
    if(index < 0) index = totalSlides - 1;

    slider.style.transform = "translateX(-" + (index * 100) + "%)";
}

/* auto slide */
setInterval(function(){
    moveSlide(1);
}, 3000);
