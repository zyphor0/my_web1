let stars=document.getElementById('stars')
let moon=document.getElementById('moon')
let mountains3=document.getElementById('mountains3')
let mountains4=document.getElementById('mountains4')
let river=document.getElementById('river')
let boat=document.getElementById('boat')
let Seas=document.querySelector('.Seas')
window.onscroll=function(){
    let value=scrollY;
    
    stars.style.left=value + 'px';
    moon.style.top=value *4+ 'px';
    mountains3.style.top=value *2+ 'px';
    mountains4.style.top=value *1.5+ 'px';
    river.style.top=value + 'px';
    boat.style.top=value + 'px';
    boat.style.left=value*3 + 'px';
    Seas.style.fontSize=value + 'px';
    if(scrollY>=67){
        Seas.style.fontSize=67+'px';
        Seas.style.position='fixed';
        if(scrollY>=478){
            Seas.style.display='none';
        }else{Seas.style.display='block';}
        if(scrollY>=101){
            document.querySelector('.main').style.background ='linear-gradient(#5aadc1,#10001f)'
        }else{ document.querySelector('.main').style.background ='linear-gradient(#200016,#10001f)'}
       
    }
    
}