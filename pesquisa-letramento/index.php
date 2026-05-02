<?php
// index.php
require_once 'config.php';

/**
 * =============================================================================
 * SISTEMA DE PESQUISA ACADÊMICA - QUIZ CIENTÍFICO
 * Tema: Letramento Digital e IA no Mundo do Trabalho
 * =============================================================================
 * 
 * Estrutura do array $questoes:
 * - id (string): Identificador único (q1 a q20)
 * - texto (string): Enunciado completo
 * - tipo (string): 'MC' (Múltipla Escolha) | 'likert' (Escala 1-5) | 'tf' (V/F) | 'auto' (Autoavaliação)
 * - eixo (string): Categoria temática
 * - nivel (string): 'basico' | 'intermediario' | 'avancado'
 * - categoria (string): 'conceitual' | 'cenario' | 'likert' | 'aplicada'
 * - opcoes (array|null): Alternativas (null para likert/auto)
 *
 * Distribuição didática:
 * - 5 conceituais (q1-q5)
 * - 5 cenário profissional (q6-q10)
 * - 5 escala Likert (q11-q15)
 * - 5 aplicadas/reflexivas (q16-q20)
 *
 * Níveis: 7 básicas, 7 intermediárias, 6 avançadas
 * =============================================================================
 */
$questoes = [
    // ============================== BLOCO CONCEITUAL (q1 a q5) ==============================
    [
        'id'        => 'q1',
        'texto'     => '1. Considerando a literatura acadêmica contemporânea, qual alternativa melhor define o conceito de letramento digital?',
        'tipo'      => 'MC',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'basico',
        'categoria' => 'conceitual',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'A competência de localizar, avaliar criticamente, produzir e comunicar informações utilizando tecnologias digitais de forma ética e significativa.'],
            ['value' => 'B', 'label' => 'A capacidade técnica de operar dispositivos eletrônicos e navegar em redes sociais.'],
            ['value' => 'C', 'label' => 'O domínio de linguagens de programação para desenvolvimento de softwares e aplicativos.'],
            ['value' => 'D', 'label' => 'A simples posse de equipamentos tecnológicos conectados à internet.']
        ]
    ],
    [
        'id'        => 'q2',
        'texto'     => '2. De acordo com a definição técnica consolidada, a Inteligência Artificial (IA) consiste em:',
        'tipo'      => 'MC',
        'eixo'      => 'Inteligência Artificial',
        'nivel'     => 'basico',
        'categoria' => 'conceitual',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Programas de computador exclusivos de supercomputadores e centros de pesquisa avançada.'],
            ['value' => 'B', 'label' => 'Robôs físicos com características antropomórficas.'],
            ['value' => 'C', 'label' => 'Softwares avançados de edição e processamento de texto.'],
            ['value' => 'D', 'label' => 'Sistemas computacionais capazes de executar tarefas que normalmente exigiram inteligência humana, incluindo aprendizado, reconhecimento de padrões e tomada de decisão.']
        ]
    ],
    [
        'id'        => 'q3',
        'texto'     => '3. Qual é a principal relevância da inclusão digital para o fortalecimento do empreendedorismo, especialmente em contextos de vulnerabilidade socioeconômica?',
        'tipo'      => 'MC',
        'eixo'      => 'Inclusão Digital',
        'nivel'     => 'basico',
        'categoria' => 'conceitual',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Garantir que todos os cidadãos possuam dispositivos móveis de última geração.'],
            ['value' => 'B', 'label' => 'Substituir progressivamente o trabalho humano por soluções automatizadas.'],
            ['value' => 'C', 'label' => 'Democratizar o acesso a mercados consumidores, ferramentas de gestão e oportunidades de negócio mediadas por plataformas digitais.'],
            ['value' => 'D', 'label' => 'Elevar artificialmente o valor de mercado de produtos artesanais.']
        ]
    ],
    [
        'id'        => 'q4',
        'texto'     => '4. O conceito de "automação inteligente" no ambiente corporativo refere-se à integração entre inteligência artificial e automação de processos. Esse fenômeno implica:',
        'tipo'      => 'MC',
        'eixo'      => 'Mundo do Trabalho',
        'nivel'     => 'intermediario',
        'categoria' => 'conceitual',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'A implementação de sistemas com capacidade de aprendizagem e adaptação contínua para otimizar processos operacionais e decisórios.'],
            ['value' => 'B', 'label' => 'A eliminação completa dos postos de trabalho humanos nos setores produtivos.'],
            ['value' => 'C', 'label' => 'A simples digitalização de tarefas manuais sem alteração na lógica de execução.'],
            ['value' => 'D', 'label' => 'A criação de vagas de emprego restritas a engenheiros de software e cientistas de dados.']
        ]
    ],
    [
        'id'        => 'q5',
        'texto'     => '5. No contexto socioeconômico atual, de que maneira o letramento digital influencia diretamente a capacidade de geração de renda dos indivíduos?',
        'tipo'      => 'MC',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'avancado',
        'categoria' => 'conceitual',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Exclusivamente para profissionais da área de tecnologia da informação.'],
            ['value' => 'B', 'label' => 'Reduzindo a necessidade de formação educacional formal.'],
            ['value' => 'C', 'label' => 'Substituindo integralmente as competências profissionais tradicionais.'],
            ['value' => 'D', 'label' => 'Ao ampliar o acesso a oportunidades de trabalho remoto, plataformas de comercialização, marketing digital e novos modelos de negócios baseados em dados.']
        ]
    ],

    // ============================ BLOCO CENÁRIO PROFISSIONAL (q6 a q10) ============================
    [
        'id'        => 'q6',
        'texto'     => '6. Um microempreendedor busca utilizar ferramentas digitais para divulgar seu negócio e atrair novos clientes. Dentre as ações a seguir, qual demonstra maior nível de letramento digital aplicado?',
        'tipo'      => 'MC',
        'eixo'      => 'Empreendedorismo',
        'nivel'     => 'basico',
        'categoria' => 'cenario',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Publicar fotos dos produtos com frequência irregular, sem análise de retorno.'],
            ['value' => 'B', 'label' => 'Adquirir seguidores e interações por meio de serviços pagos para aumentar a popularidade artificialmente.'],
            ['value' => 'C', 'label' => 'Planejar uma estratégia de conteúdo, utilizar anúncios com segmentação de público, monitorar métricas de engajamento e ajustar as ações com base nos resultados.'],
            ['value' => 'D', 'label' => 'Criar perfis pessoais nas principais redes sociais e publicar conteúdos aleatoriamente.']
        ]
    ],
    [
        'id'        => 'q7',
        'texto'     => '7. Uma analista de marketing digital implementa ferramentas de inteligência artificial para identificar tendências de consumo e prever comportamentos de clientes. Essa prática exemplifica:',
        'tipo'      => 'MC',
        'eixo'      => 'Inteligência Artificial',
        'nivel'     => 'intermediario',
        'categoria' => 'cenario',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'O uso estratégico de tecnologias inteligentes para fundamentar a tomada de decisão baseada em evidências.'],
            ['value' => 'B', 'label' => 'A substituição inevitável do profissional humano pela máquina.'],
            ['value' => 'C', 'label' => 'A diminuição da criatividade e da intuição profissional.'],
            ['value' => 'D', 'label' => 'Uma moda passageira sem impacto real nos resultados do negócio.']
        ]
    ],
    [
        'id'        => 'q8',
        'texto'     => '8. Em processos seletivos contemporâneos, candidatos que demonstram competências digitais consolidadas apresentam vantagem competitiva. A principal razão para isso é que esses profissionais:',
        'tipo'      => 'MC',
        'eixo'      => 'Mundo do Trabalho',
        'nivel'     => 'intermediario',
        'categoria' => 'cenario',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Possuem, obrigatoriamente, formação em programação.'],
            ['value' => 'B', 'label' => 'Pertencem, em sua maioria, às gerações mais jovens.'],
            ['value' => 'C', 'label' => 'Dedicam mais tempo ao consumo de conteúdo em redes sociais.'],
            ['value' => 'D', 'label' => 'Demonstram maior capacidade de adaptação a diferentes plataformas tecnológicas e conseguem extrair valor estratégico das ferramentas digitais disponíveis.']
        ]
    ],
    [
        'id'        => 'q9',
        'texto'     => '9. Uma cooperativa de artesãos decide expandir seus canais de venda implementando uma loja virtual com sistema de recomendação baseado em IA. Considerando os desafios da inclusão digital no Brasil, a principal barreira enfrentada por esse grupo provavelmente será:',
        'tipo'      => 'MC',
        'eixo'      => 'Inclusão Digital',
        'nivel'     => 'avancado',
        'categoria' => 'cenario',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'A combinação entre acesso limitado à internet de qualidade e a ausência de programas de capacitação continuada para uso das ferramentas digitais.'],
            ['value' => 'B', 'label' => 'A falta de criatividade dos artesãos para desenvolver novos produtos.'],
            ['value' => 'C', 'label' => 'O custo elevado das matérias-primas artesanais.'],
            ['value' => 'D', 'label' => 'A concorrência com grandes empresas do varejo digital.']
        ]
    ],
    [
        'id'        => 'q10',
        'texto'     => '10. Um profissional que desenvolveu competências avançadas em análise de dados com suporte de inteligência artificial está apto a:',
        'tipo'      => 'MC',
        'eixo'      => 'Mundo do Trabalho',
        'nivel'     => 'avancado',
        'categoria' => 'cenario',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Executar exclusivamente atividades burocráticas e repetitivas.'],
            ['value' => 'B', 'label' => 'Trabalhar de forma isolada, prescindindo de equipes multidisciplinares.'],
            ['value' => 'C', 'label' => 'Produzir insights estratégicos, construir modelos preditivos e agregar valor significativo à tomada de decisão organizacional.'],
            ['value' => 'D', 'label' => 'Atuar somente em empresas de base tecnológica.']
        ]
    ],

    // ============================ BLOCO ESCALA LIKERT (q11 a q15) ============================
    [
        'id'        => 'q11',
        'texto'     => '11. "Sinto-me seguro e autônomo para aprender a utilizar novas ferramentas e plataformas digitais de forma independente."',
        'tipo'      => 'likert',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'basico',
        'categoria' => 'likert',
        'opcoes'    => null
    ],
    [
        'id'        => 'q12',
        'texto'     => '12. "A inteligência artificial oferece ferramentas acessíveis que podem facilitar significativamente a criação e o desenvolvimento de novos empreendimentos."',
        'tipo'      => 'likert',
        'eixo'      => 'Inteligência Artificial',
        'nivel'     => 'intermediario',
        'categoria' => 'likert',
        'opcoes'    => null
    ],
    [
        'id'        => 'q13',
        'texto'     => '13. "A ausência de acesso à internet de qualidade (banda larga estável e acessível financeiramente) constitui a principal barreira para a efetiva inclusão digital da população brasileira."',
        'tipo'      => 'likert',
        'eixo'      => 'Inclusão Digital',
        'nivel'     => 'intermediario',
        'categoria' => 'likert',
        'opcoes'    => null
    ],
    [
        'id'        => 'q14',
        'texto'     => '14. "A crescente adoção de inteligência artificial nas atividades profissionais representa uma ameaça real à criatividade e à capacidade de inovação genuinamente humanas."',
        'tipo'      => 'likert',
        'eixo'      => 'Mundo do Trabalho',
        'nivel'     => 'avancado',
        'categoria' => 'likert',
        'opcoes'    => null
    ],
    [
        'id'        => 'q15',
        'texto'     => '15. "O domínio de competências digitais (letramento digital) será um fator determinante para a empregabilidade e a ascensão profissional nos próximos cinco anos."',
        'tipo'      => 'likert',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'avancado',
        'categoria' => 'likert',
        'opcoes'    => null
    ],

    // ============================ BLOCO APLICADAS/REFLEXIVAS (q16 a q20) ============================
    [
        'id'        => 'q16',
        'texto'     => '16. "O uso estratégico de redes sociais para fins profissionais — incluindo análise de métricas e segmentação de público — constitui um indicador relevante de letramento digital."',
        'tipo'      => 'tf',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'basico',
        'categoria' => 'aplicada',
        'opcoes'    => [
            ['value' => 'V', 'label' => 'Verdadeiro'],
            ['value' => 'F', 'label' => 'Falso']
        ]
    ],
    [
        'id'        => 'q17',
        'texto'     => '17. Estudo de caso — Maria atuava como costureira em uma pequena comunidade. Após participar de uma formação em competências digitais, passou a comercializar seus produtos em plataformas online e adotou um aplicativo de IA para sugerir combinações de tecidos e tendências de moda. Essa trajetória revela que Maria desenvolveu principalmente:',
        'tipo'      => 'MC',
        'eixo'      => 'Empreendedorismo',
        'nivel'     => 'intermediario',
        'categoria' => 'aplicada',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Habilidades de programação web e desenvolvimento de aplicativos.'],
            ['value' => 'B', 'label' => 'Competências de curadoria manual de conteúdo visual.'],
            ['value' => 'C', 'label' => 'A capacidade de integrar ferramentas digitais e inteligência artificial de forma estratégica ao seu processo produtivo e comercial.'],
            ['value' => 'D', 'label' => 'Conhecimentos aprofundados em design gráfico digital.']
        ]
    ],
    [
        'id'        => 'q18',
        'texto'     => '18. Autoavaliação: "Em uma escala de 1 a 5, como você avalia sua capacidade atual de utilizar ferramentas de inteligência artificial para aprimorar seu desempenho profissional e/ou ampliar sua geração de renda?"',
        'tipo'      => 'auto',
        'eixo'      => 'Inteligência Artificial',
        'nivel'     => 'basico',
        'categoria' => 'aplicada',
        'opcoes'    => null
    ],
    [
        'id'        => 'q19',
        'texto'     => '19. Considerando os entraves à inclusão digital de empreendedores no Brasil, qual dos fatores abaixo representa o obstáculo mais crítico na sua opinião?',
        'tipo'      => 'MC',
        'eixo'      => 'Inclusão Digital',
        'nivel'     => 'avancado',
        'categoria' => 'aplicada',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Escassez de dispositivos tecnológicos adequados.'],
            ['value' => 'B', 'label' => 'Conectividade limitada e de baixa qualidade.'],
            ['value' => 'C', 'label' => 'Déficit de conhecimento sobre como aplicar a tecnologia de forma estratégica aos negócios.'],
            ['value' => 'D', 'label' => 'Insegurança quanto a fraudes, golpes e proteção de dados digitais.']
        ]
    ],
    [
        'id'        => 'q20',
        'texto'     => '20. Ao planejar o lançamento de um empreendimento digital, qual das etapas abaixo exige maior nível de letramento digital para ser executada com êxito?',
        'tipo'      => 'MC',
        'eixo'      => 'Letramento Digital',
        'nivel'     => 'intermediario',
        'categoria' => 'aplicada',
        'opcoes'    => [
            ['value' => 'A', 'label' => 'Registrar o nome fantasia e o CNPJ da empresa.'],
            ['value' => 'B', 'label' => 'Estruturar a presença online, gerenciar canais digitais, interpretar métricas de desempenho e adaptar estratégias com base em dados.'],
            ['value' => 'C', 'label' => 'Adquirir equipamentos e mobiliário para o escritório.'],
            ['value' => 'D', 'label' => 'Elaborar manualmente o logotipo da marca.']
        ]
    ]
];

// Metadados (usados em processa.php e relatórios)
$questoesMeta = [];
foreach ($questoes as $q) {
    $questoesMeta[$q['id']] = [
        'tipo'      => $q['tipo'],
        'eixo'      => $q['eixo'],
        'nivel'     => $q['nivel'],
        'categoria' => $q['categoria']
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa: Letramento Digital, IA e Mundo do Trabalho</title>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; color: #1B3A5C; line-height:1.6; }
        .container { max-width:900px; margin:20px auto; background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.08); overflow:hidden; }
        .header { background: linear-gradient(135deg, #1B3A5C, #0f2a44); color:white; padding:30px; text-align:center; }
        .header h1 { font-size:1.8rem; font-weight:600; margin-bottom:5px; }
        .header p { font-size:1rem; opacity:0.9; }
        .progress-wrap { background:#e9ecef; height:10px; }
        .progress-bar { background:#C9A94E; height:100%; width:0%; transition: width 0.4s; }
        .step-indicator { text-align:center; font-weight:600; margin:10px 0 5px; color:#1B3A5C; }
        .step-content { padding:30px; }
        .step-content h2 { margin-bottom:20px; font-size:1.4rem; border-bottom:2px solid #C9A94E; padding-bottom:8px; }
        .question-block { margin-bottom:25px; padding:15px; background:#f8f9fa; border-left:5px solid #C9A94E; border-radius:6px; transition: border-color 0.2s; }
        .question-block p { font-weight:600; margin-bottom:10px; }
        .options label { display:block; margin:6px 0; cursor:pointer; padding:4px 8px; border-radius:4px; transition: background 0.1s; }
        .options label:hover { background:#e9ecef; }
        .options input[type=radio] { margin-right:8px; }
        select { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; font-size:1rem; margin-top:5px; }
        .btn-group { display:flex; justify-content:space-between; margin-top:25px; }
        .btn { padding:12px 30px; border:none; border-radius:6px; font-weight:600; cursor:pointer; transition: all 0.2s; }
        .btn:focus-visible { outline: 3px solid #C9A94E; outline-offset: 2px; }
        .btn-prev { background:#6c757d; color:white; }
        .btn-next { background:#1B3A5C; color:white; }
        .btn-submit { background:#C9A94E; color:#1B3A5C; }
        .btn:hover { opacity:0.9; transform:translateY(-1px); }
        .btn:disabled { opacity:0.5; cursor:not-allowed; transform:none; }
        .tcle-box { background:#fef9e7; border:1px solid #C9A94E; padding:25px; border-radius:8px; margin-bottom:25px; font-size:0.95rem; }
        .tcle-box h3 { color:#1B3A5C; }
        .error { color:#dc3545; font-size:0.9rem; margin-top:5px; display:none; }
        .required { color:#dc3545; }
        .final-message { text-align:center; padding:60px 20px; }
        .final-message h2 { color:#28a745; }
        .field-error { border: 1px solid #dc3545 !important; background-color: #fff5f5; }
        @media (max-width:600px) {
            .container { margin:10px; }
            .btn-group { flex-direction:column; gap:10px; }
            .btn { text-align:center; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📊 Pesquisa Acadêmica</h1>
        <p>Letramento Digital e IA no Mundo do Trabalho: Empreendedorismo, Geração de Renda e Inclusão Digital</p>
    </div>
    <div class="progress-wrap">
        <div class="progress-bar" id="progressBar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <div class="step-indicator" id="stepIndicator">Etapa 1 de 7</div>
    <div class="step-content" id="stepContent"></div>
</div>

<script>
// Questões do PHP
const questions = <?php echo json_encode($questoes); ?>;
const totalSteps = 7;
let currentStep = 0;
let profileData = {
    idade: '', escolaridade: '', area: '', profissao: '', frequencia_digital: '', acesso_internet: ''
};
let answers = {};
let tcleAccepted = false;

function updateProgress() {
    let percent, stepLabel;
    if (currentStep === 0) { percent = 0; stepLabel = 'Etapa 1 de 7'; }
    else if (currentStep === 6) { percent = 100; stepLabel = 'Etapa 7 de 7'; }
    else {
        percent = Math.round(((currentStep - 1) / 5) * 100);
        stepLabel = `Etapa ${currentStep + 1} de 7`;
    }
    document.getElementById('progressBar').style.width = percent + '%';
    document.getElementById('progressBar').setAttribute('aria-valuenow', percent);
    document.getElementById('stepIndicator').textContent = stepLabel;
}

function showStep(step) {
    currentStep = step;
    updateProgress();
    const container = document.getElementById('stepContent');
    container.innerHTML = '';

    if (step === 0) renderTCLE();
    else if (step === 1) renderProfile();
    else if (step >= 2 && step <= 5) {
        let start = (step-2)*5, end = start+5;
        renderQuestionsGroup(start, end);
    } else if (step === 6) {
        container.innerHTML = `
        <div class="final-message">
            <h2>✅ Obrigado por sua participação!</h2>
            <p>Suas respostas foram registradas com sucesso e serão utilizadas exclusivamente para fins acadêmicos.</p>
            <p>O resultado da pesquisa poderá ser divulgado em artigos científicos e eventos, preservando o anonimato dos participantes.</p>
            <p style="margin-top:20px;"><em>Pesquisa conduzida por Prof. Me. Ramon Santos Costa e Profa. Dra. Deyse Queirós Santos.</em></p>
        </div>`;
        return;
    }

    let btnGroup = document.createElement('div');
    btnGroup.className = 'btn-group';
    if (step === 0) {
        btnGroup.innerHTML = '<button class="btn btn-next" id="btnNext" disabled>Avançar</button>';
    } else if (step === 5) {
        btnGroup.innerHTML = '<button class="btn btn-prev" id="btnPrev">Voltar</button><button class="btn btn-submit" id="btnSubmit">Enviar Respostas</button>';
    } else if (step < 6) {
        btnGroup.innerHTML = '<button class="btn btn-prev" id="btnPrev">Voltar</button><button class="btn btn-next" id="btnNext">Avançar</button>';
    }
    container.appendChild(btnGroup);

    // Eventos
    if (step === 0) {
        let radios = document.getElementsByName('tcle');
        let btnNext = document.getElementById('btnNext');
        radios.forEach(r => r.addEventListener('change', () => {
            let selected = document.querySelector('input[name="tcle"]:checked');
            if (selected) {
                if (selected.value === 'sim') {
                    tcleAccepted = true;
                    btnNext.disabled = false;
                } else {
                    tcleAccepted = false;
                    btnNext.disabled = true;
                    container.innerHTML = `
                        <div class="final-message">
                            <h2>😔 Participação não autorizada</h2>
                            <p>Você optou por não participar. O formulário foi encerrado. Obrigado.</p>
                        </div>`;
                    document.getElementById('progressBar').style.width = '0%';
                }
            }
        }));
        btnNext.addEventListener('click', () => { if (tcleAccepted) showStep(1); });
    }

    if (step >= 1 && step <= 5) {
        document.getElementById('btnPrev')?.addEventListener('click', () => showStep(step-1));
        document.getElementById('btnNext')?.addEventListener('click', () => {
            if (validateStep(step)) { saveStepData(step); showStep(step+1); }
        });
        if (step === 5) {
            document.getElementById('btnSubmit')?.addEventListener('click', () => {
                if (validateStep(step)) { saveStepData(step); submitData(); }
            });
        }
    }
}

function validateStep(step) {
    let valid = true;
    if (step === 1) {
        ['idade','escolaridade','area','profissao','frequencia_digital','acesso_internet'].forEach(id => {
            let el = document.getElementById(id);
            if (!el.value.trim()) {
                el.classList.add('field-error');
                valid = false;
            } else {
                el.classList.remove('field-error');
            }
        });
        if (!valid) {
            Swal.fire({ icon: 'warning', title: 'Atenção', text: 'Preencha todos os campos do perfil.', confirmButtonColor: '#1B3A5C' });
        }
        return valid;
    }
    if (step >=2 && step <=5) {
        document.querySelectorAll('.question-block').forEach(block => {
            let qid = block.dataset.qid;
            let radio = document.querySelector(`input[name="${qid}"]:checked`);
            let errorDiv = document.getElementById(`error-${qid}`);
            if (!radio) {
                if (errorDiv) errorDiv.style.display = 'block';
                block.style.borderLeftColor = '#dc3545';
                valid = false;
            } else {
                if (errorDiv) errorDiv.style.display = 'none';
                block.style.borderLeftColor = '#C9A94E';
            }
        });
        if (!valid) {
            Swal.fire({ icon: 'warning', title: 'Atenção', text: 'Responda todas as questões antes de avançar.', confirmButtonColor: '#1B3A5C' });
        }
    }
    return valid;
}

function saveStepData(step) {
    if (step === 1) {
        profileData = {
            idade: document.getElementById('idade').value,
            escolaridade: document.getElementById('escolaridade').value,
            area: document.getElementById('area').value,
            profissao: document.getElementById('profissao').value,
            frequencia_digital: document.getElementById('frequencia_digital').value,
            acesso_internet: document.getElementById('acesso_internet').value
        };
    }
    if (step >=2 && step <=5) {
        document.querySelectorAll('.question-block').forEach(block => {
            let qid = block.dataset.qid;
            let radio = document.querySelector(`input[name="${qid}"]:checked`);
            if (radio) answers[qid] = radio.value;
        });
    }
}

async function submitData() {
    const btnSubmit = document.getElementById('btnSubmit');
    btnSubmit.disabled = true;
    btnSubmit.textContent = 'Enviando...';

    try {
        const response = await fetch('processa.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ tcle_aceito: true, perfil: profileData, respostas: answers })
        });
        const result = await response.json();
        if (result.success) {
            Swal.fire({
                icon: 'success',
                title: '🎉 Participação Registrada!',
                html: `
                    <p style="font-size:1.1rem;">Suas respostas foram salvas com sucesso e serão tratadas com total sigilo.</p>
                    <p style="font-size:0.95rem; margin-top:10px;">A pesquisa está em conformidade com a <strong>Lei nº 14.874/2024</strong> e a <strong>LGPD</strong>. Os resultados serão utilizados exclusivamente para fins acadêmicos e poderão ser publicados em artigos científicos, sempre preservando o anonimato.</p>
                    <p style="font-size:0.9rem; margin-top:15px;"><em>Prof. Me. Ramon Santos Costa & Profa. Dra. Deyse Queirós Santos</em></p>
                `,
                confirmButtonText: 'Concluir',
                confirmButtonColor: '#1B3A5C',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then(() => {
                showStep(6);
            });
        } else {
            Swal.fire({ icon: 'error', title: 'Erro', text: 'Erro ao salvar: ' + result.message, confirmButtonColor: '#dc3545' });
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Enviar Respostas';
        }
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Erro de conexão', text: err.message, confirmButtonColor: '#dc3545' });
        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Enviar Respostas';
    }
}

function renderTCLE() {
    document.getElementById('stepContent').innerHTML = `
        <h2>📜 Termo de Consentimento Livre e Esclarecido (TCLE)</h2>
        <div class="tcle-box">
            <p><strong>Pesquisa:</strong> Letramento Digital e Inteligência Artificial na Prática: Aplicações no Mundo do Trabalho — Empreendedorismo, Geração de Renda e Inclusão Digital.</p>
            <p><strong>Responsáveis:</strong></p>
            <ul><li>✍️ Prof. Me. Ramon Santos Costa – Professor Pesquisador</li><li>🎓 Profa. Dra. Deyse Queirós Santos – Coordenação da Pesquisa</li></ul>
            <p>O presente estudo tem por objetivo investigar o nível de conhecimento, uso e percepção sobre letramento digital e inteligência artificial no contexto do trabalho e inclusão digital.</p>
            <p><strong>Garantias:</strong></p>
            <ul>
                <li>Sigilo absoluto e anonimato dos participantes.</li>
                <li>Dados utilizados exclusivamente para fins acadêmicos e científicos.</li>
                <li>Não serão coletados dados pessoais sensíveis.</li>
                <li>Base legal: Lei nº 14.874/2024, Decreto nº 12.651/2025, diretrizes CEP/CONEP e LGPD.</li>
                <li>Participação voluntária, com direito de desistência a qualquer momento.</li>
            </ul>
            <p><strong>Consentimento:</strong></p>
            <form id="tcleForm">
                <p>Você concorda em participar da pesquisa e autoriza o uso dos dados para fins acadêmicos?</p>
                <label><input type="radio" name="tcle" value="sim" required> ( ) Sim, concordo</label><br>
                <label><input type="radio" name="tcle" value="nao"> ( ) Não concordo</label>
                <div class="error" id="tcleError">Por favor, selecione uma opção.</div>
            </form>
        </div>`;
    document.querySelector('input[name="tcle"][value="sim"]').addEventListener('change', () => { tcleAccepted = true; });
    document.querySelector('input[name="tcle"][value="nao"]').addEventListener('change', () => {
        tcleAccepted = false;
        document.getElementById('stepContent').innerHTML = `
            <div class="final-message">
                <h2>😔 Participação não autorizada</h2>
                <p>Você optou por não participar. O formulário foi encerrado. Obrigado.</p>
            </div>`;
        document.getElementById('progressBar').style.width = '0%';
    });
}

function renderProfile() {
    document.getElementById('stepContent').innerHTML = `
        <h2>👤 Perfil do Participante</h2>
        <div class="question-block">
            <p><span class="required">*</span> Faixa etária:</p>
            <select id="idade" required><option value="">Selecione...</option>
                <option value="18-24">18-24 anos</option><option value="25-34">25-34 anos</option>
                <option value="35-44">35-44 anos</option><option value="45-54">45-54 anos</option>
                <option value="55-64">55-64 anos</option><option value="65+">65 anos ou mais</option></select>
        </div>
        <div class="question-block">
            <p><span class="required">*</span> Escolaridade:</p>
            <select id="escolaridade" required><option value="">Selecione...</option>
                <option value="Fundamental incompleto">Fundamental incompleto</option>
                <option value="Fundamental completo">Fundamental completo</option>
                <option value="Médio incompleto">Médio incompleto</option>
                <option value="Médio completo">Médio completo</option>
                <option value="Superior incompleto">Superior incompleto</option>
                <option value="Superior completo">Superior completo</option>
                <option value="Pós-graduação">Pós-graduação</option></select>
        </div>
        <div class="question-block">
            <p><span class="required">*</span> Área de atuação:</p>
            <select id="area" required>
                <option value="">Selecione...</option>
                <option value="Educação">Educação</option>
                <option value="Tecnologia da Informação">Tecnologia da Informação</option>
                <option value="Administração/Negócios">Administração/Negócios</option>
                <option value="Comércio/Vendas">Comércio/Vendas</option>
                <option value="Saúde">Saúde</option>
                <option value="Indústria">Indústria</option>
                <option value="Serviços">Serviços</option>
                <option value="Agricultura/Pesca">Agricultura/Pesca</option>
                <option value="Artesanato/Produção Local">Artesanato/Produção Local</option>
                <option value="Marketing Digital">Marketing Digital</option>
                <option value="Empreendedorismo">Empreendedorismo</option>
                <option value="Setor Público">Setor Público</option>
                <option value="Autônomo/Informal">Autônomo/Informal</option>
                <option value="Estudante">Estudante</option>
                <option value="Outro">Outro</option>
            </select>
        </div>
        <div class="question-block">
            <p><span class="required">*</span> Situação profissional:</p>
            <select id="profissao" required><option value="">Selecione...</option>
                <option value="Empregado">Empregado</option>
                <option value="Autônomo/Empreendedor">Autônomo/Empreendedor</option>
                <option value="Desempregado">Desempregado</option>
                <option value="Estudante">Estudante</option>
                <option value="Aposentado">Aposentado</option>
                <option value="Outro">Outro</option></select>
        </div>
        <div class="question-block">
            <p><span class="required">*</span> Frequência de uso de tecnologias digitais:</p>
            <select id="frequencia_digital" required><option value="">Selecione...</option>
                <option value="Diariamente">Diariamente</option>
                <option value="Algumas vezes por semana">Algumas vezes por semana</option>
                <option value="Raramente">Raramente</option>
                <option value="Não utilizo">Não utilizo</option></select>
        </div>
        <div class="question-block">
            <p><span class="required">*</span> Principal forma de acesso à internet:</p>
            <select id="acesso_internet" required><option value="">Selecione...</option>
                <option value="Banda larga fixa">Banda larga fixa (cabo, fibra)</option>
                <option value="Dados móveis">Dados móveis (3G/4G/5G)</option>
                <option value="Ambos">Ambos</option>
                <option value="Não tenho acesso">Não tenho acesso</option></select>
        </div>`;
}

function renderQuestionsGroup(startIdx, endIdx) {
    let group = questions.slice(startIdx, endIdx);
    let html = `<h2>📝 Questionário (Parte ${Math.floor(startIdx/5)+2} de 4)</h2>`;
    group.forEach(q => {
        html += `<div class="question-block" data-qid="${q.id}">
            <p>${q.texto}</p>
            <div class="options">`;
        if (q.tipo === 'likert' || q.tipo === 'auto') {
            let labels = q.tipo === 'auto'
                ? ['1 - Muito baixa','2 - Baixa','3 - Média','4 - Alta','5 - Muito alta']
                : ['1 - Discordo totalmente','2 - Discordo parcialmente','3 - Neutro','4 - Concordo parcialmente','5 - Concordo totalmente'];
            for (let i=1; i<=5; i++) {
                html += `<label><input type="radio" name="${q.id}" value="${i}" required> ${labels[i-1]}</label>`;
            }
        } else if (q.tipo === 'tf') {
            html += `<label><input type="radio" name="${q.id}" value="V" required> Verdadeiro</label>
                     <label><input type="radio" name="${q.id}" value="F" required> Falso</label>`;
        } else {
            q.opcoes.forEach(opt => {
                html += `<label><input type="radio" name="${q.id}" value="${opt.value}" required> ${opt.label}</label>`;
            });
        }
        html += `</div><div class="error" id="error-${q.id}">Seleção obrigatória.</div></div>`;
    });
    document.getElementById('stepContent').innerHTML = html;
}

// Inicia o formulário
showStep(0);
</script>
</body>
</html>