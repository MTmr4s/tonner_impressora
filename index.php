
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard de Tonner</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        
        body {background-color: rgba(224, 224, 224, 1); font-family: Arial, sans-serif; margin: 20px; }
        h2 { text-align: center; }
        #charts { display: flex; flex-wrap: wrap; justify-content: center; gap: 30px; }
        .chart-box { width: 200px; text-align: center; }
        canvas { width: 100% !important; height: auto !important; }
    </style>
</head>
<body backgroud-collor=grey;>
    <h2>Nível de Tonner das Impressoras</h2>
    <div id="charts"></div>

    <script>
        async function atualizarDashboard() {
            const response = await fetch('nivelTonner.php');
            const data = await response.json();

            const chartsContainer = document.getElementById('charts');
            chartsContainer.innerHTML = ""; // limpa antes de recriar

            data.forEach(item => {
                // cria o container do gráfico
                const div = document.createElement("div");
                div.className = "chart-box";
              div.innerHTML = `<h4>${item.nome} (${item.ip})</h4><canvas></canvas>`;
                chartsContainer.appendChild(div);

                const ctx = div.querySelector("canvas").getContext("2d");

                // define cor baseada na % de toner
                let color;
                if (item.toner > 50) color = 'rgba(0, 252, 38, 0.7)';   // verde
                else if (item.toner > 20) color = 'rgba(243, 227, 0, 0.7)'; // amarelo
                else color = 'rgba(245, 2, 2, 0.7)'; // vermelho

                // cria gráfico tipo doughnut
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Tonner usado', 'Restante'],
                        datasets: [{
                            data: [item.toner, 100 - item.toner],
                            backgroundColor: [color, 'rgba(3, 3, 3, 0.3)'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: false },
                            title: {
                                display: true,
                                text: item.toner !== null ? item.toner + "%" : "Erro",
                                font: { size: 16 }
                            }
                        },
                        cutout: '70%'
                    }
                });
            });
        }

        atualizarDashboard();
        setInterval(atualizarDashboard, 30000); // atualiza a cada 30s
    </script>
</body>
</html>