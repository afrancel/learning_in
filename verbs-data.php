<?php
// Lista de los 100 verbos mas comunes en ingles
// Basado en el Corpus of Contemporary American English (COCA) - Brigham Young University

$verbsList = [
    ["english" => "be", "spanish" => "ser/estar", "type" => "irregular", "frequency" => 1],
    ["english" => "have", "spanish" => "tener/haber", "type" => "irregular", "frequency" => 2],
    ["english" => "do", "spanish" => "hacer", "type" => "irregular", "frequency" => 3],
    ["english" => "say", "spanish" => "decir", "type" => "irregular", "frequency" => 4],
    ["english" => "go", "spanish" => "ir", "type" => "irregular", "frequency" => 5],
    ["english" => "can", "spanish" => "poder", "type" => "modal", "frequency" => 6],
    ["english" => "get", "spanish" => "obtener/conseguir", "type" => "irregular", "frequency" => 7],
    ["english" => "would", "spanish" => "podria/haria", "type" => "modal", "frequency" => 8],
    ["english" => "make", "spanish" => "hacer/crear", "type" => "irregular", "frequency" => 9],
    ["english" => "know", "spanish" => "saber/conocer", "type" => "irregular", "frequency" => 10],
    ["english" => "will", "spanish" => "futuro/voluntad", "type" => "modal", "frequency" => 11],
    ["english" => "think", "spanish" => "pensar", "type" => "irregular", "frequency" => 12],
    ["english" => "take", "spanish" => "tomar/llevar", "type" => "irregular", "frequency" => 13],
    ["english" => "see", "spanish" => "ver", "type" => "irregular", "frequency" => 14],
    ["english" => "come", "spanish" => "venir", "type" => "irregular", "frequency" => 15],
    ["english" => "could", "spanish" => "podria", "type" => "modal", "frequency" => 16],
    ["english" => "want", "spanish" => "querer", "type" => "regular", "frequency" => 17],
    ["english" => "look", "spanish" => "mirar", "type" => "regular", "frequency" => 18],
    ["english" => "use", "spanish" => "usar", "type" => "regular", "frequency" => 19],
    ["english" => "find", "spanish" => "encontrar", "type" => "irregular", "frequency" => 20],
    ["english" => "give", "spanish" => "dar", "type" => "irregular", "frequency" => 21],
    ["english" => "tell", "spanish" => "decir/contar", "type" => "irregular", "frequency" => 22],
    ["english" => "work", "spanish" => "trabajar", "type" => "regular", "frequency" => 23],
    ["english" => "may", "spanish" => "poder/puede que", "type" => "modal", "frequency" => 24],
    ["english" => "should", "spanish" => "deberia", "type" => "modal", "frequency" => 25],
    ["english" => "call", "spanish" => "llamar", "type" => "regular", "frequency" => 26],
    ["english" => "try", "spanish" => "intentar", "type" => "regular", "frequency" => 27],
    ["english" => "ask", "spanish" => "preguntar", "type" => "regular", "frequency" => 28],
    ["english" => "need", "spanish" => "necesitar", "type" => "regular", "frequency" => 29],
    ["english" => "feel", "spanish" => "sentir", "type" => "irregular", "frequency" => 30],
    ["english" => "become", "spanish" => "convertirse/llegar a ser", "type" => "irregular", "frequency" => 31],
    ["english" => "leave", "spanish" => "dejar/salir", "type" => "irregular", "frequency" => 32],
    ["english" => "put", "spanish" => "poner", "type" => "irregular", "frequency" => 33],
    ["english" => "mean", "spanish" => "significar", "type" => "irregular", "frequency" => 34],
    ["english" => "keep", "spanish" => "mantener/quedarse", "type" => "irregular", "frequency" => 35],
    ["english" => "let", "spanish" => "dejar/permitir", "type" => "irregular", "frequency" => 36],
    ["english" => "begin", "spanish" => "comenzar", "type" => "irregular", "frequency" => 37],
    ["english" => "seem", "spanish" => "parecer", "type" => "regular", "frequency" => 38],
    ["english" => "help", "spanish" => "ayudar", "type" => "regular", "frequency" => 39],
    ["english" => "talk", "spanish" => "hablar", "type" => "regular", "frequency" => 40],
    ["english" => "turn", "spanish" => "girar/convertir", "type" => "regular", "frequency" => 41],
    ["english" => "start", "spanish" => "empezar", "type" => "regular", "frequency" => 42],
    ["english" => "might", "spanish" => "podria/quizas", "type" => "modal", "frequency" => 43],
    ["english" => "show", "spanish" => "mostrar", "type" => "irregular", "frequency" => 44],
    ["english" => "hear", "spanish" => "oir/escuchar", "type" => "irregular", "frequency" => 45],
    ["english" => "play", "spanish" => "jugar/tocar", "type" => "regular", "frequency" => 46],
    ["english" => "run", "spanish" => "correr", "type" => "irregular", "frequency" => 47],
    ["english" => "move", "spanish" => "mover", "type" => "regular", "frequency" => 48],
    ["english" => "like", "spanish" => "gustar", "type" => "regular", "frequency" => 49],
    ["english" => "live", "spanish" => "vivir", "type" => "regular", "frequency" => 50],
    ["english" => "believe", "spanish" => "creer", "type" => "regular", "frequency" => 51],
    ["english" => "hold", "spanish" => "sostener", "type" => "irregular", "frequency" => 52],
    ["english" => "bring", "spanish" => "traer", "type" => "irregular", "frequency" => 53],
    ["english" => "happen", "spanish" => "pasar/ocurrir", "type" => "regular", "frequency" => 54],
    ["english" => "must", "spanish" => "deber", "type" => "modal", "frequency" => 55],
    ["english" => "write", "spanish" => "escribir", "type" => "irregular", "frequency" => 56],
    ["english" => "provide", "spanish" => "proporcionar", "type" => "regular", "frequency" => 57],
    ["english" => "sit", "spanish" => "sentarse", "type" => "irregular", "frequency" => 58],
    ["english" => "stand", "spanish" => "estar de pie", "type" => "irregular", "frequency" => 59],
    ["english" => "lose", "spanish" => "perder", "type" => "irregular", "frequency" => 60],
    ["english" => "pay", "spanish" => "pagar", "type" => "irregular", "frequency" => 61],
    ["english" => "meet", "spanish" => "conocer/encontrarse", "type" => "irregular", "frequency" => 62],
    ["english" => "include", "spanish" => "incluir", "type" => "regular", "frequency" => 63],
    ["english" => "continue", "spanish" => "continuar", "type" => "regular", "frequency" => 64],
    ["english" => "set", "spanish" => "establecer/poner", "type" => "irregular", "frequency" => 65],
    ["english" => "learn", "spanish" => "aprender", "type" => "irregular", "frequency" => 66],
    ["english" => "change", "spanish" => "cambiar", "type" => "regular", "frequency" => 67],
    ["english" => "lead", "spanish" => "liderar/dirigir", "type" => "irregular", "frequency" => 68],
    ["english" => "understand", "spanish" => "entender", "type" => "irregular", "frequency" => 69],
    ["english" => "watch", "spanish" => "ver/observar", "type" => "regular", "frequency" => 70],
    ["english" => "follow", "spanish" => "seguir", "type" => "regular", "frequency" => 71],
    ["english" => "stop", "spanish" => "parar", "type" => "regular", "frequency" => 72],
    ["english" => "create", "spanish" => "crear", "type" => "regular", "frequency" => 73],
    ["english" => "speak", "spanish" => "hablar", "type" => "irregular", "frequency" => 74],
    ["english" => "read", "spanish" => "leer", "type" => "irregular", "frequency" => 75],
    ["english" => "allow", "spanish" => "permitir", "type" => "regular", "frequency" => 76],
    ["english" => "add", "spanish" => "anadir", "type" => "regular", "frequency" => 77],
    ["english" => "spend", "spanish" => "gastar/pasar tiempo", "type" => "irregular", "frequency" => 78],
    ["english" => "grow", "spanish" => "crecer", "type" => "irregular", "frequency" => 79],
    ["english" => "open", "spanish" => "abrir", "type" => "regular", "frequency" => 80],
    ["english" => "walk", "spanish" => "caminar", "type" => "regular", "frequency" => 81],
    ["english" => "win", "spanish" => "ganar", "type" => "irregular", "frequency" => 82],
    ["english" => "offer", "spanish" => "ofrecer", "type" => "regular", "frequency" => 83],
    ["english" => "remember", "spanish" => "recordar", "type" => "regular", "frequency" => 84],
    ["english" => "love", "spanish" => "amar", "type" => "regular", "frequency" => 85],
    ["english" => "consider", "spanish" => "considerar", "type" => "regular", "frequency" => 86],
    ["english" => "appear", "spanish" => "aparecer", "type" => "regular", "frequency" => 87],
    ["english" => "buy", "spanish" => "comprar", "type" => "irregular", "frequency" => 88],
    ["english" => "wait", "spanish" => "esperar", "type" => "regular", "frequency" => 89],
    ["english" => "serve", "spanish" => "servir", "type" => "regular", "frequency" => 90],
    ["english" => "die", "spanish" => "morir", "type" => "irregular", "frequency" => 91],
    ["english" => "send", "spanish" => "enviar", "type" => "irregular", "frequency" => 92],
    ["english" => "expect", "spanish" => "esperar", "type" => "regular", "frequency" => 93],
    ["english" => "build", "spanish" => "construir", "type" => "irregular", "frequency" => 94],
    ["english" => "stay", "spanish" => "quedarse", "type" => "regular", "frequency" => 95],
    ["english" => "fall", "spanish" => "caer", "type" => "irregular", "frequency" => 96],
    ["english" => "cut", "spanish" => "cortar", "type" => "irregular", "frequency" => 97],
    ["english" => "reach", "spanish" => "alcanzar", "type" => "regular", "frequency" => 98],
    ["english" => "kill", "spanish" => "matar", "type" => "regular", "frequency" => 99],
    ["english" => "remain", "spanish" => "permanecer", "type" => "regular", "frequency" => 100]
];

// Informacion adicional sobre verbos irregulares mas importantes
$irregularVerbsForms = [
    "be" => ["past" => "was/were", "participle" => "been"],
    "have" => ["past" => "had", "participle" => "had"],
    "do" => ["past" => "did", "participle" => "done"],
    "say" => ["past" => "said", "participle" => "said"],
    "go" => ["past" => "went", "participle" => "gone"],
    "get" => ["past" => "got", "participle" => "gotten/got"],
    "make" => ["past" => "made", "participle" => "made"],
    "know" => ["past" => "knew", "participle" => "known"],
    "think" => ["past" => "thought", "participle" => "thought"],
    "take" => ["past" => "took", "participle" => "taken"],
    "see" => ["past" => "saw", "participle" => "seen"],
    "come" => ["past" => "came", "participle" => "come"],
    "find" => ["past" => "found", "participle" => "found"],
    "give" => ["past" => "gave", "participle" => "given"],
    "tell" => ["past" => "told", "participle" => "told"],
    "feel" => ["past" => "felt", "participle" => "felt"],
    "become" => ["past" => "became", "participle" => "become"],
    "leave" => ["past" => "left", "participle" => "left"],
    "put" => ["past" => "put", "participle" => "put"],
    "mean" => ["past" => "meant", "participle" => "meant"],
    "keep" => ["past" => "kept", "participle" => "kept"],
    "let" => ["past" => "let", "participle" => "let"],
    "begin" => ["past" => "began", "participle" => "begun"],
    "show" => ["past" => "showed", "participle" => "shown"],
    "hear" => ["past" => "heard", "participle" => "heard"],
    "run" => ["past" => "ran", "participle" => "run"],
    "hold" => ["past" => "held", "participle" => "held"],
    "bring" => ["past" => "brought", "participle" => "brought"],
    "write" => ["past" => "wrote", "participle" => "written"],
    "sit" => ["past" => "sat", "participle" => "sat"],
    "stand" => ["past" => "stood", "participle" => "stood"],
    "lose" => ["past" => "lost", "participle" => "lost"],
    "pay" => ["past" => "paid", "participle" => "paid"],
    "meet" => ["past" => "met", "participle" => "met"],
    "set" => ["past" => "set", "participle" => "set"],
    "learn" => ["past" => "learned/learnt", "participle" => "learned/learnt"],
    "lead" => ["past" => "led", "participle" => "led"],
    "understand" => ["past" => "understood", "participle" => "understood"],
    "speak" => ["past" => "spoke", "participle" => "spoken"],
    "read" => ["past" => "read", "participle" => "read"],
    "spend" => ["past" => "spent", "participle" => "spent"],
    "grow" => ["past" => "grew", "participle" => "grown"],
    "win" => ["past" => "won", "participle" => "won"],
    "buy" => ["past" => "bought", "participle" => "bought"],
    "die" => ["past" => "died", "participle" => "died"],
    "send" => ["past" => "sent", "participle" => "sent"],
    "build" => ["past" => "built", "participle" => "built"],
    "fall" => ["past" => "fell", "participle" => "fallen"],
    "cut" => ["past" => "cut", "participle" => "cut"]
];

// Ejemplos de uso para verbos modales
$modalVerbsUsage = [
    "can" => "Expresa habilidad o posibilidad: 'I can swim' (Puedo nadar)",
    "would" => "Condicional, cortesia: 'Would you help me?' (¿Me ayudarias?)",
    "will" => "Futuro, voluntad: 'I will study' (Estudiare)",
    "could" => "Pasado de can, posibilidad: 'I could go' (Podria ir)",
    "may" => "Permiso, posibilidad: 'May I come in?' (¿Puedo entrar?)",
    "should" => "Deber, consejo: 'You should rest' (Deberias descansar)",
    "might" => "Posibilidad remota: 'It might rain' (Podria llover)",
    "must" => "Obligacion, certeza: 'You must study' (Debes estudiar)"
];

// Funcion para obtener informacion adicional de un verbo
function getVerbDetails($english_word) {
    global $irregularVerbsForms, $modalVerbsUsage, $verbsList;
    
    $verb = array_filter($verbsList, function($v) use ($english_word) {
        return $v['english'] === $english_word;
    });
    
    if (empty($verb)) {
        return null;
    }
    
    $verb = array_values($verb)[0];
    $details = $verb;
    
    if ($verb['type'] === 'irregular' && isset($irregularVerbsForms[$english_word])) {
        $details['forms'] = $irregularVerbsForms[$english_word];
    }
    
    if ($verb['type'] === 'modal' && isset($modalVerbsUsage[$english_word])) {
        $details['usage'] = $modalVerbsUsage[$english_word];
    }
    
    return $details;
}

// Funcion para obtener verbos por tipo
function getVerbsByType($type) {
    global $verbsList;
    return array_filter($verbsList, function($verb) use ($type) {
        return $verb['type'] === $type;
    });
}

// Funcion para obtener los top N verbos
function getTopVerbs($count = 10) {
    global $verbsList;
    return array_slice($verbsList, 0, $count);
}

// Estadisticas del vocabulario
function getVerbsStats() {
    global $verbsList;
    
    $stats = [
        'total' => count($verbsList),
        'irregular' => 0,
        'regular' => 0,
        'modal' => 0
    ];
    
    foreach ($verbsList as $verb) {
        $stats[$verb['type']]++;
    }
    
    return $stats;
}
?>