function exportarPDF() {
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF();

  let y = 10;

  // Título
  pdf.setFontSize(14);
  pdf.text("Relatório Financeiro", 10, y);
  y += 10;

  // Gráfico
  const canvas = document.getElementById("grafico");
  if (canvas) {
    const imgData = canvas.toDataURL("image/png", 1.0);

    const pageWidth = pdf.internal.pageSize.getWidth();
    const imgWidth = 160;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    const x = (pageWidth - imgWidth) / 2;

    pdf.addImage(imgData, "PNG", x, y, imgWidth, imgHeight);
    y += imgHeight + 10;
  }

  // Chart.js → imagem
  // HTML table → autoTable

  // Tabela
  pdf.autoTable({
    html: "#tabela",
    startY: y,
    pageBreak: "auto",
    rowPageBreak: "avoid",
    theme: "striped",
    styles: {
      fontSize: 9,
      cellPadding: 4,
    },
    headStyles: {
      fillColor: [22, 160, 133],
      textColor: 255,
    },
    alternateRowStyles: {
      fillColor: [245, 245, 245],
    },
  });

  pdf.save("relatorio.pdf");
}

// Excel não deve saber nada sobre gráfico
// Ele só exporta dados estruturado

async function exportarExcel() {
  const wb = new ExcelJS.Workbook();
  const ws = wb.addWorksheet("Relatório");

  const registros = dadosGlobais.registros;

  if (!registros || !registros.length) {
    alert("Sem dados para exportar");
    return;
  }

  // 🔹 Descobre colunas dinamicamente
  const colunas = Object.keys(registros[0]);

  // 🔹 Cabeçalho
  ws.addRow(colunas.map(formatarTitulo));

  // 🔹 Dados
  registros.forEach((item) => {
    ws.addRow(colunas.map((col) => item[col]));
  });

  // 🔹 Estilo básico
  ws.getRow(1).font = { bold: true };

  ws.columns.forEach((col) => {
    col.width = 20;
  });

  const buffer = await wb.xlsx.writeBuffer();
  const blob = new Blob([buffer]);
  const link = document.createElement("a");

  link.href = URL.createObjectURL(blob);
  link.download = `${dadosGlobais.titulo || "relatorio"}.xlsx`;
  link.click();
}

function formatarTitulo(texto) {
  return texto.replace(/_/g, " ").replace(/\b\w/g, (l) => l.toUpperCase());
}
