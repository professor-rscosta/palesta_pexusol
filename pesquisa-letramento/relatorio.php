<?php
// relatorio.php
require_once 'config.php';

// Proteção simples (substitua por autenticação adequada)
$senha_correta = 'pesquisa2025';
if (!isset($_GET['senha']) || $_GET['senha'] !== $senha_correta) {
    die('Acesso restrito. Forneça a senha via ?senha=...');
}

// Consultas
$total = $pdo->query("SELECT COUNT(*) FROM participantes")->fetchColumn();

// Distribuição de respostas por questão (MC, TF)
$distribuicao = [];
$questoesMC = ['q1','q2','q3','q4','q5','q6','q7','q8','q9','q10','q16','q17','q19','q20'];
foreach ($questoesMC as $qid) {
    $stmt = $pdo->prepare("SELECT resposta, COUNT(*) as total FROM respostas WHERE pergunta_id = ? GROUP BY resposta");
    $stmt->execute([$qid]);
    $distribuicao[$qid] = $stmt->fetchAll();
}

// Likert/auto médias
$likertMédias = [];
$questoesLikert = ['q11','q12','q13','q14','q15','q18'];
foreach ($questoesLikert as $qid) {
    $stmt = $pdo->prepare("SELECT AVG(resposta) as media, COUNT(*) as n FROM respostas WHERE pergunta_id = ?");
    $stmt->execute([$qid]);
    $likertMédias[$qid] = $stmt->fetch();
}

// Perfil
$idade = $pdo->query("SELECT idade, COUNT(*) as total FROM participantes GROUP BY idade")->fetchAll();
$esc = $pdo->query("SELECT escolaridade, COUNT(*) as total FROM participantes GROUP BY escolaridade")->fetchAll();
$prof = $pdo->query("SELECT profissao, COUNT(*) as total FROM participantes GROUP BY profissao")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório da Pesquisa</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background:#f4f6f9; margin:20px; color:#1B3A5C; }
        .container { max-width:1200px; margin:auto; }
        .card { background:white; border-radius:10px; padding:20px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h2 { border-left:5px solid #C9A94E; padding-left:10px; }
        canvas { max-height:400px; }
        .btn-excel { background:#C9A94E; color:#1B3A5C; padding:10px 20px; border:none; border-radius:5px; text-decoration:none; font-weight:bold; display:inline-block; margin:10px 0; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #ddd; padding:8px; text-align:left; }
        th { background:#1B3A5C; color:white; }
    </style>
</head>
<body>
<div class="container">
    <h1>📊 Painel de Análise – Letramento Digital e IA</h1>
    <div class="card">
        <p><strong>Total de participantes:</strong> <?= $total ?></p>
        <a href="exportar.php?senha=<?= $senha_correta ?>" class="btn-excel">📥 Exportar Excel (.xlsx)</a>
    </div>

    <!-- Gráficos de perfil -->
    <div class="card"><h2>Distribuição por Idade</h2><canvas id="chartIdade"></canvas></div>
    <div class="card"><h2>Escolaridade</h2><canvas id="chartEscolaridade"></canvas></div>
    <div class="card"><h2>Situação Profissional</h2><canvas id="chartProfissao"></canvas></div>

    <!-- Questões Likert -->
    <div class="card">
        <h2>Médias das Escalas (1-5)</h2>
        <canvas id="chartLikert"></canvas>
    </div>

    <!-- Exemplo de distribuição de uma questão MC -->
    <div class="card">
        <h2>Exemplo: Questão 1 – Letramento Digital</h2>
        <canvas id="chartQ1"></canvas>
    </div>

    <!-- Análise qualitativa e sugestões -->
    <div class="card">
        <h2>🧠 Análise Qualitativa e Categorias para Artigo</h2>
        <p><strong>Título sugerido:</strong> “Letramento Digital e Inteligência Artificial no Mundo do Trabalho: Uma Análise das Competências, Percepções e Desafios na Perspectiva da Inclusão Digital e do Empreendedorismo”</p>
        <p><strong>Categorias de análise:</strong></p>
        <ul>
            <li>Competência digital</li>
            <li>Uso da IA</li>
            <li>Impacto no trabalho</li>
            <li>Inclusão digital</li>
            <li>Empreendedorismo</li>
        </ul>
        <p><em>Padrão observado (simulação):</em> A maioria dos participantes associa letramento digital ao uso estratégico de ferramentas, e percebe a IA como facilitadora de novos negócios. Desafios de inclusão ainda estão fortemente ligados à qualidade da conexão e à capacitação.</p>
    </div>
</div>

<script>
// Dados do PHP para JavaScript
const idadeData = <?= json_encode($idade) ?>;
const escData = <?= json_encode($esc) ?>;
const profData = <?= json_encode($prof) ?>;
const likertMedias = <?= json_encode($likertMédias) ?>;
const distQ1 = <?= json_encode($distribuicao['q1'] ?? []) ?>;

// Gráfico Idade
new Chart(document.getElementById('chartIdade'), {
    type: 'pie', data: {
        labels: idadeData.map(i=>i.idade),
        datasets: [{data: idadeData.map(i=>i.total), backgroundColor: ['#1B3A5C','#C9A94E','#4a6c8f','#d4b76a','#2c5282','#b89b3c']}]
    }
});
new Chart(document.getElementById('chartEscolaridade'), {
    type: 'bar', data: {
        labels: escData.map(e=>e.escolaridade),
        datasets: [{label:'Participantes',data:escData.map(e=>e.total),backgroundColor:'#1B3A5C'}]
    }
});
new Chart(document.getElementById('chartProfissao'), {
    type: 'bar', data: {
        labels: profData.map(p=>p.profissao),
        datasets: [{label:'Participantes',data:profData.map(p=>p.total),backgroundColor:'#C9A94E'}]
    }
});
// Likert
const likertLabels = Object.keys(likertMedias);
new Chart(document.getElementById('chartLikert'), {
    type: 'bar', data: {
        labels: likertLabels.map(id=>'Q'+id.substring(1)),
        datasets: [{
            label: 'Média (1-5)', data: likertLabels.map(id=>parseFloat(likertMedias[id].media)),
            backgroundColor: '#1B3A5C'
        }]
    },
    options: { scales: { y: { beginAtZero: true, max:5 } } }
});
// Q1
if(distQ1.length){
    new Chart(document.getElementById('chartQ1'), {
        type: 'doughnut', data: {
            labels: distQ1.map(d=>d.resposta),
            datasets: [{data: distQ1.map(d=>d.total), backgroundColor: ['#1B3A5C','#C9A94E','#4a6c8f','#d4b76a']}]
        }
    });
}
</script>
</body>
</html>