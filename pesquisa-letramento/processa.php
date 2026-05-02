<?php
// processa.php
header('Content-Type: application/json');
require_once 'config.php';

// Apenas aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido.']);
    exit;
}

// Lê o JSON enviado
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validações básicas
if (!$data || !isset($data['tcle_aceito']) || $data['tcle_aceito'] !== true) {
    echo json_encode(['success' => false, 'message' => 'TCLE não aceito.']);
    exit;
}

$perfil = $data['perfil'] ?? [];
$respostas = $data['respostas'] ?? [];

// Verifica campos obrigatórios do perfil
$campos = ['idade','escolaridade','area','profissao','frequencia_digital','acesso_internet'];
foreach ($campos as $campo) {
    if (empty($perfil[$campo])) {
        echo json_encode(['success' => false, 'message' => "Campo obrigatório do perfil faltando: $campo"]);
        exit;
    }
}

// Sanitização
$idade = htmlspecialchars(trim($perfil['idade']));
$escolaridade = htmlspecialchars(trim($perfil['escolaridade']));
$area = htmlspecialchars(trim($perfil['area']));
$profissao = htmlspecialchars(trim($perfil['profissao']));
$freq = htmlspecialchars(trim($perfil['frequencia_digital']));
$acesso = htmlspecialchars(trim($perfil['acesso_internet']));

// Gera código anônimo único
$codigo_anonimo = bin2hex(random_bytes(16));

try {
    $pdo->beginTransaction();

    // Insere participante
    $stmt = $pdo->prepare("INSERT INTO participantes 
        (idade, escolaridade, area, profissao, frequencia_digital, acesso_internet, aceitou_tcle, codigo_anonimo, data_resposta) 
        VALUES (?, ?, ?, ?, ?, ?, 1, ?, NOW())");
    $stmt->execute([$idade, $escolaridade, $area, $profissao, $freq, $acesso, $codigo_anonimo]);
    $participante_id = $pdo->lastInsertId();

    // Insere respostas (cada questão tem seu id, resposta, tipo e eixo)
    // Aqui precisamos recuperar os metadados das questões. Poderíamos ler do mesmo array usado no front, mas para independência,
    // incorporamos um mapa fixo das 20 questões.
    $questoesMeta = [
        'q1' => ['tipo'=>'MC', 'eixo'=>'Letramento Digital'],
        'q2' => ['tipo'=>'MC', 'eixo'=>'Inteligência Artificial'],
        'q3' => ['tipo'=>'MC', 'eixo'=>'Inclusão Digital'],
        'q4' => ['tipo'=>'MC', 'eixo'=>'Mundo do Trabalho'],
        'q5' => ['tipo'=>'MC', 'eixo'=>'Letramento Digital'],
        'q6' => ['tipo'=>'MC', 'eixo'=>'Empreendedorismo'],
        'q7' => ['tipo'=>'MC', 'eixo'=>'Inteligência Artificial'],
        'q8' => ['tipo'=>'MC', 'eixo'=>'Mundo do Trabalho'],
        'q9' => ['tipo'=>'MC', 'eixo'=>'Inclusão Digital'],
        'q10'=> ['tipo'=>'MC', 'eixo'=>'Mundo do Trabalho'],
        'q11'=> ['tipo'=>'likert', 'eixo'=>'Letramento Digital'],
        'q12'=> ['tipo'=>'likert', 'eixo'=>'Inteligência Artificial'],
        'q13'=> ['tipo'=>'likert', 'eixo'=>'Inclusão Digital'],
        'q14'=> ['tipo'=>'likert', 'eixo'=>'Mundo do Trabalho'],
        'q15'=> ['tipo'=>'likert', 'eixo'=>'Letramento Digital'],
        'q16'=> ['tipo'=>'tf', 'eixo'=>'Letramento Digital'],
        'q17'=> ['tipo'=>'MC', 'eixo'=>'Empreendedorismo'],
        'q18'=> ['tipo'=>'auto', 'eixo'=>'Inteligência Artificial'],
        'q19'=> ['tipo'=>'MC', 'eixo'=>'Inclusão Digital'],
        'q20'=> ['tipo'=>'MC', 'eixo'=>'Letramento Digital']
    ];

    $stmtResp = $pdo->prepare("INSERT INTO respostas (participante_id, pergunta_id, resposta, tipo, eixo) VALUES (?, ?, ?, ?, ?)");
    foreach ($respostas as $pergunta_id => $resposta) {
        if (isset($questoesMeta[$pergunta_id])) {
            $meta = $questoesMeta[$pergunta_id];
            $tipo = $meta['tipo'];
            $eixo = $meta['eixo'];
            $stmtResp->execute([$participante_id, $pergunta_id, $resposta, $tipo, $eixo]);
        }
    }
    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Erro ao salvar dados: ' . $e->getMessage()]);
}