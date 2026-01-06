function registrarMensagem(remetente, texto) {
  var type = "mensagem user";

  if (remetente == "Usuário") type = "mensagem ai";

  const box = document.getElementById("mensagens");
  box.innerHTML += `<p class='${type}'><strong>${remetente}:</strong> ${texto}</p>`;
  box.scrollTop = box.scrollHeight;
}

async function enviarMensagemButton() {
  const input = document.getElementById("entrada");
  const mensagem = input.value;
  input.value = "";

  registrarMensagem("Usuário", mensagem);

  const response = await fetch("chat.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      mensagem,
      dados: dadosGlobais,
    }),
  });

  // const acao = await response.json();
  const acao = await response.text();

  executarAcaoIA(acao);
}
async function enviarMensagem(e) {
  if (e.key !== "Enter") return;

  const input = e.target;
  const mensagem = input.value;
  input.value = "";

  registrarMensagem("Usuário", mensagem);

  const response = await fetch("chat.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      mensagem,
      dados: dadosGlobais,
    }),
  });

  // const acao = await response.json();
  const acao = await response.text();

  executarAcaoIA(acao);
}

function executarAcaoIA(html) {
  const sandbox = document.getElementById("sandbox");
  sandbox.innerHTML = html;

  inicializarGrafico();
  registrarMensagem("IA", "Pronto, se precisar de mais alguma coisa só pedir.");
  document.querySelector(".acoes").style.display = "flex";
}

function inicializarGrafico() {
  const dataScript = document.getElementById("grafico-data");
  if (!dataScript) return;

  const config = JSON.parse(dataScript.textContent);

  const ctx = document.getElementById("grafico").getContext("2d");

  new Chart(ctx, {
    type: config.type,
    data: {
      labels: config.labels,
      datasets: [
        {
          data: config.data,
          backgroundColor: [
            "LightSkyBlue",
            "PaleGreen",
            "LightCoral",
            "LightSalmon",
          ],
        },
      ],
    },
    options: {
      responsive: true,
      plugins: {
        title: {
          display: true,
          text: config.title,
        },
      },
    },
  });
}
