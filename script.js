const eventos=[

{nombre:"Corrida Solidaria",fecha:"15/08/2026"},

{nombre:"Campaña de Invierno",fecha:"30/08/2026"},

{nombre:"Cena Benéfica",fecha:"15/09/2026"}

];

function mostrarEventos(lista){

const contenedor=document.getElementById("results-container");

contenedor.innerHTML="";

lista.forEach(function(evento){

contenedor.innerHTML+=`

<div class="card">

<h3>${evento.nombre}</h3>

<p>${evento.fecha}</p>

</div>

`;

});

}

function buscarEvento(){

const texto=document.getElementById("events").value.toLowerCase();

const filtrados=eventos.filter(function(evento){

return evento.nombre.toLowerCase().includes(texto);

});

mostrarEventos(filtrados);
}

document.getElementById("btnBuscar").addEventListener("click",buscarEvento);

window.onload=function(){

mostrarEventos(eventos);

}