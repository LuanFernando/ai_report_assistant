let chart;
let dadosGlobais;
let id = document.getElementById("id").value;

fetch(`data.php?id=${id}`)
  .then((res) => res.json())
  .then((data) => {
    dadosGlobais = data;
    // document.getElementById("titulo").innerText = data.titulo;
  });

function setPrompt(el) {
  document.getElementById("entrada").value = el.innerText;
  document.getElementById("entrada").focus();
}
