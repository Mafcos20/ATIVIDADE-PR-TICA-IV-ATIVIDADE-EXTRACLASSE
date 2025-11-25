<?php
$qtdPendentes = isset($tarefasPendentes) ? count($tarefasPendentes) : 0;
$qtdConcluidas = isset($tarefasConcluidas) ? count($tarefasConcluidas) : 0;
$qtdTotal = $qtdPendentes + $qtdConcluidas;

if ($qtdTotal === 0) {
    echo '<div class="grafico-card" style="text-align:center; padding: 30px; color: #666;">
            <p>Nenhum dado para exibir no gráfico.</p>
          </div>';
} else {
?>

<div class="grafico-card">
    <h3 class="grafico-titulo">Desempenho</h3>
    <div style="position: relative; width: 100%; height: 300px;">
        <div id="donutchart" style="width: 100%; height: 100%;"></div>
        
        <div class="chart-center-text">
            <span class="chart-number"><?php echo $qtdTotal; ?></span>
            <span class="chart-label">Tarefas</span>
        </div>
    </div>
</div>

<script type="text/javascript">
  google.charts.load("current", {packages:["corechart"]});
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {
    var data = google.visualization.arrayToDataTable([
      ['Status', 'Quantidade'],
      ['Pendentes',  <?php echo $qtdPendentes; ?>],
      ['Concluídas', <?php echo $qtdConcluidas; ?>]
    ]);

    var options = {
      pieHole: 0.6,
      backgroundColor: 'transparent', 
      legend: {
          position: 'bottom', 
          textStyle: {color: '#002A5C', fontSize: 12, fontName: 'Roboto Mono'}
      },
      slices: {
        0: { color: '#BDC3C7' },
        1: { color: '#00448E' }
      },
      pieSliceBorderColor: 'transparent',
      chartArea: {
          width: '90%', 
          height: '80%',
          top: 20
      },
      tooltip: {
          textStyle: { fontName: 'Roboto Mono', color: '#00448E' },
          showColorCode: true
      }
    };

    var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
    chart.draw(data, options);
  }
</script>

<style>
    .grafico-card {
        background-color: #FFFFFF;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border-left: 6px solid #00448E;
        position: relative;
    }

    .grafico-titulo {
        color: #00448E;
        margin-bottom: 10px;
        font-size: 1.2rem;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }
    
    .chart-center-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        pointer-events: none;
    }
    
    .chart-number {
        display: block;
        font-size: 42px;
        font-weight: 700;
        color: #00448E;
        line-height: 1;
    }
    
    .chart-label {
        display: block;
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 5px;
        font-family: 'Roboto Mono', monospace;
    }
</style>

<?php 
} 
?>