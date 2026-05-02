<?php
// exportar.php
require_once 'config.php';

$senha = $_GET['senha'] ?? '';
// Validação simples (correspondente ao relatorio.php)
if ($senha !== 'pesquisa2025') { die('Acesso não autorizado.'); }

// Consulta todos os participantes com suas respostas
$stmt = $pdo->query("
    SELECT p.id, p.idade, p.escolaridade, p.area, p.profissao, p.frequencia_digital, p.acesso_internet,
           p.data_resposta, r.pergunta_id, r.resposta
    FROM participantes p
    LEFT JOIN respostas r ON r.participante_id = p.id
    ORDER BY p.id, r.pergunta_id
");

$participantes = [];
while ($row = $stmt->fetch()) {
    $pid = $row['id'];
    if (!isset($participantes[$pid])) {
        $participantes[$pid] = [
            'perfil' => [
                'Idade' => $row['idade'],
                'Escolaridade' => $row['escolaridade'],
                'Área' => $row['area'],
                'Profissão' => $row['profissao'],
                'Freq. Digital' => $row['frequencia_digital'],
                'Acesso Internet' => $row['acesso_internet'],
                'Data' => $row['data_resposta']
            ],
            'respostas' => []
        ];
    }
    if ($row['pergunta_id']) {
        $participantes[$pid]['respostas'][$row['pergunta_id']] = $row['resposta'];
    }
}

// Ordenar questões
$questoesIds = ['q1','q2','q3','q4','q5','q6','q7','q8','q9','q10','q11','q12','q13','q14','q15','q16','q17','q18','q19','q20'];

// Função para criar XLSX básico com ZipArchive
function gerarXLSX($participantes, $questoesIds) {
    $zip = new ZipArchive();
    $filename = tempnam(sys_get_temp_dir(), 'xlsx');
    if ($zip->open($filename, ZipArchive::OVERWRITE) !== true) die('Erro ao criar ZIP.');

    // XML de planilha
    $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <sheetData>';

    // Cabeçalho
    $sheet .= '<row>';
    $cabecalhos = ['ID','Idade','Escolaridade','Área','Profissão','Freq. Digital','Acesso Internet','Data'];
    foreach ($questoesIds as $q) $cabecalhos[] = strtoupper($q);
    foreach ($cabecalhos as $c) {
        $sheet .= '<c t="inlineStr"><is><t>' . htmlspecialchars($c) . '</t></is></c>';
    }
    $sheet .= '</row>';

    foreach ($participantes as $pid => $dados) {
        $sheet .= '<row>';
        $perfil = $dados['perfil'];
        $vals = [$pid, $perfil['Idade'], $perfil['Escolaridade'], $perfil['Área'], $perfil['Profissão'],
                 $perfil['Freq. Digital'], $perfil['Acesso Internet'], $perfil['Data']];
        foreach ($questoesIds as $q) {
            $vals[] = $dados['respostas'][$q] ?? '';
        }
        foreach ($vals as $v) {
            $sheet .= '<c t="inlineStr"><is><t>' . htmlspecialchars($v) . '</t></is></c>';
        }
        $sheet .= '</row>';
    }

    $sheet .= '</sheetData></worksheet>';
    $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);

    // Estilos (simples, cabeçalho em negrito)
    $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts><font><b/></font><font/></fonts>
    <fills><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>
    <borders><border><left/><right/><top/><bottom/><diagonal/></border></borders>
    <cellStyleXfs count="1"><xf fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
    <cellXfs count="2">
        <xf fontId="0" fillId="0" borderId="0" xfId="0"/>
        <xf fontId="0" fillId="1" borderId="0" xfId="0" applyFont="1"/>
    </cellXfs>
    </styleSheet>';
    $zip->addFromString('xl/styles.xml', $styles);

    // Relacionamentos e outros arquivos obrigatórios
    $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
    </Relationships>');

    $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
    </Relationships>');

    $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
    xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets><sheet name="Dados" sheetId="1" r:id="rId1"/></sheets></workbook>');

    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
    <Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
    </Types>');

    $zip->close();

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="dados_pesquisa_letramento.xlsx"');
    header('Content-Length: ' . filesize($filename));
    readfile($filename);
    unlink($filename);
    exit;
}

gerarXLSX($participantes, $questoesIds);