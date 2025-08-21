<?php
session_start();
require_once 'config.php';

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Manejar logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Incluir la lista de verbos - LÍNEA CORREGIDA
require_once 'verbs-data.php';

// Funcion para filtrar verbos
function filterVerbs($verbs, $type = 'all', $search = '') {
    $filtered = $verbs;
    
    if ($type !== 'all') {
        $filtered = array_filter($filtered, function($verb) use ($type) {
            return $verb['type'] === $type;
        });
    }
    
    if (!empty($search)) {
        $search = strtolower($search);
        $filtered = array_filter($filtered, function($verb) use ($search) {
            return strpos(strtolower($verb['english']), $search) !== false ||
                   strpos(strtolower($verb['spanish']), $search) !== false;
        });
    }
    
    return $filtered;
}

// Procesar filtros
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filteredVerbs = filterVerbs($verbsList, $filter, $search);

// Estadisticas
$irregularCount = count(array_filter($verbsList, function($v) { return $v['type'] === 'irregular'; }));
$regularCount = count(array_filter($verbsList, function($v) { return $v['type'] === 'regular'; }));
$modalCount = count(array_filter($verbsList, function($v) { return $v['type'] === 'modal'; }));

// Generar token CSRF si no existe
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Los 100 Verbos Mas Usados en Ingles - Sistema de Vocabulario</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .verbs-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .verb-card {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .verb-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-color: #007cba;
        }
        
        .verb-main {
            flex: 1;
        }
        
        .verb-english {
            font-size: 1.2em;
            font-weight: bold;
            color: #007cba;
            margin-bottom: 5px;
        }
        
        .verb-spanish {
            color: #666;
            font-size: 0.95em;
        }
        
        .verb-meta {
            text-align: right;
            min-width: 120px;
        }
        
        .verb-frequency {
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        
        .verb-type {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .type-irregular { background: #ffe6e6; color: #d63384; }
        .type-regular { background: #e6f7e6; color: #28a745; }
        .type-modal { background: #f0e6ff; color: #6f42c1; }
        
        .filter-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #007cba, #005a8a);
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-card.irregular { background: linear-gradient(135deg, #dc3545, #b02a37); }
        .stat-card.regular { background: linear-gradient(135deg, #28a745, #1e7e34); }
        .stat-card.modal { background: linear-gradient(135deg, #6f42c1, #5a32a3); }
        .stat-card.showing { background: linear-gradient(135deg, #ffc107, #e0a800); }
        
        .stat-number {
            font-size: 2em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        
        .priority-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #007cba;
        }
        
        .priority-title {
            color: #007cba;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .info-box {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border: 1px solid #2196f3;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        
        .top-verbs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .top-verb {
            background: white;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
            font-size: 0.9em;
        }
        
        .add-to-vocab-btn {
            background: #28a745;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8em;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        
        .add-to-vocab-btn:hover {
            background: #218838;
        }
        
        @media (max-width: 768px) {
            .verb-card {
                flex-direction: column;
                text-align: center;
            }
            
            .verb-meta {
                margin-top: 10px;
                text-align: center;
                min-width: auto;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body class="app">

<div class="header">
    <h1>Mi Vocabulario en Ingles</h1>
    <div>
        <span>Bienvenido, <?= htmlspecialchars(USERNAME) ?></span>
        <a href="?logout=1" class="logout-btn">Cerrar Sesion</a>
    </div>
</div>

<div class="stats">
    <strong>Total de palabras disponibles: 100 verbos mas usados</strong>
</div>

<div class="container">
    <div class="page-nav">
        <a href="add.php" class="nav-btn">Agregar Palabra</a>
        <a href="search.php" class="nav-btn">Buscar</a>
        <a href="study.php" class="nav-btn">Estudiar</a>
        <a href="list.php" class="nav-btn">Lista Completa</a>
        <a href="verbs.php" class="nav-btn active">100 Verbos</a>
    </div>

    <h2>Los 100 Verbos Mas Usados en Ingles</h2>

    <!-- Informacion importante -->
    <div class="info-box">
        <h3>¿Por que estos 100 verbos?</h3>
        <p>Esta lista esta basada en el <strong>Corpus of Contemporary American English (COCA)</strong>, que analiza mas de 1 billon de palabras del ingles moderno. Estos verbos representan las palabras de accion mas frecuentes en conversaciones, literatura, noticias y medios academicos tanto en Estados Unidos como en Europa.</p>
    </div>

    <!-- Estadisticas generales -->
    <div class="stats-grid">
        <div class="stat-card irregular">
            <div class="stat-number"><?php echo $irregularCount; ?></div>
            <div class="stat-label">Irregulares</div>
        </div>
        <div class="stat-card regular">
            <div class="stat-number"><?php echo $regularCount; ?></div>
            <div class="stat-label">Regulares</div>
        </div>
        <div class="stat-card modal">
            <div class="stat-number"><?php echo $modalCount; ?></div>
            <div class="stat-label">Modales</div>
        </div>
        <div class="stat-card showing">
            <div class="stat-number"><?php echo count($filteredVerbs); ?></div>
            <div class="stat-label">Mostrando</div>
        </div>
    </div>

    <!-- Secciones de prioridad -->
    <div class="priority-section">
        <div class="priority-title">PRIORIDAD ALTA: Top 10 Verbos Mas Importantes</div>
        <p>Estos son los verbos mas esenciales del ingles. ¡Aprendelos primero!</p>
        <div class="top-verbs">
            <?php for($i = 0; $i < 10; $i++): ?>
                <div class="top-verb">
                    <strong>#<?php echo $verbsList[$i]['frequency']; ?> <?php echo $verbsList[$i]['english']; ?></strong><br>
                    <small><?php echo $verbsList[$i]['spanish']; ?></small>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filter-container">
        <h3>Filtros y Busqueda</h3>
        <form method="GET" action="verbs.php">
            <div style="display: grid; grid-template-columns: 1fr 1fr 150px; gap: 15px; align-items: end;">
                <div>
                    <label>Filtrar por tipo:</label>
                    <select name="filter">
                        <option value="all" <?php echo $filter === 'all' ? 'selected' : ''; ?>>
                            Todos (<?php echo count($verbsList); ?>)
                        </option>
                        <option value="irregular" <?php echo $filter === 'irregular' ? 'selected' : ''; ?>>
                            Irregulares (<?php echo $irregularCount; ?>)
                        </option>
                        <option value="regular" <?php echo $filter === 'regular' ? 'selected' : ''; ?>>
                            Regulares (<?php echo $regularCount; ?>)
                        </option>
                        <option value="modal" <?php echo $filter === 'modal' ? 'selected' : ''; ?>>
                            Modales (<?php echo $modalCount; ?>)
                        </option>
                    </select>
                </div>
                <div>
                    <label>Buscar verbo:</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Buscar en ingles o espanol...">
                </div>
                <div>
                    <button type="submit">Filtrar</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Lista de verbos -->
    <div>
        <h3>Lista de Verbos (<?php echo count($filteredVerbs); ?> resultados)</h3>
        
        <?php if (empty($filteredVerbs)): ?>
            <div style="text-align: center; padding: 40px; color: #666;">
                <h3>No se encontraron verbos</h3>
                <p>Intenta cambiar los filtros o el termino de busqueda.</p>
                <a href="verbs.php" style="color: #007cba; text-decoration: none;">Ver todos los verbos</a>
            </div>
        <?php else: ?>
            <?php foreach ($filteredVerbs as $verb): ?>
                <div class="verb-card" data-frequency="<?php echo $verb['frequency']; ?>">
                    <div class="verb-main">
                        <div class="verb-english"><?php echo htmlspecialchars($verb['english']); ?></div>
                        <div class="verb-spanish"><?php echo htmlspecialchars($verb['spanish']); ?></div>
                        <button onclick="addToVocabulary('<?php echo htmlspecialchars($verb['english']); ?>', '<?php echo htmlspecialchars($verb['spanish']); ?>')" 
                                class="add-to-vocab-btn" title="Agregar a mi vocabulario">
                            Agregar a mi vocabulario
                        </button>
                    </div>
                    <div class="verb-meta">
                        <div class="verb-frequency">#<?php echo $verb['frequency']; ?></div>
                        <span class="verb-type type-<?php echo $verb['type']; ?>">
                            <?php echo ucfirst($verb['type']); ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Estrategias de aprendizaje -->
    <div class="priority-section">
        <div class="priority-title">Estrategia de Aprendizaje Recomendada</div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 15px;">
            <div>
                <h4 style="color: #dc3545;">1. Verbos Irregulares (Prioridad Alta)</h4>
                <p>Estos verbos cambian forma de manera impredecible. Son los mas dificiles pero tambien los mas utilizados.</p>
                <strong>Estrategia:</strong> Memoriza las 3 formas (presente, pasado, participio).
            </div>
            <div>
                <h4 style="color: #6f42c1;">2. Verbos Modales (Prioridad Especial)</h4>
                <p>Expresan posibilidad, habilidad, obligacion o permiso. Son unicos y muy importantes.</p>
                <strong>Estrategia:</strong> Aprende sus usos especificos y matices.
            </div>
            <div>
                <h4 style="color: #28a745;">3. Verbos Regulares (Prioridad Media)</h4>
                <p>Siguen patrones predecibles (+ed para pasado). Son mas faciles de aprender.</p>
                <strong>Estrategia:</strong> Enfocate en significado y uso cotidiano.
            </div>
        </div>
    </div>

    <!-- Informacion adicional -->
    <div class="info-box">
        <h3>Consejos para el Aprendizaje Efectivo</h3>
        <ul style="text-align: left; max-width: 800px; margin: 0 auto;">
            <li><strong>Comienza con los primeros 25:</strong> Son los mas esenciales para comunicacion basica.</li>
            <li><strong>Practica diariamente:</strong> 15-20 minutos consistentes son mejor que sesiones largas esporadicas.</li>
            <li><strong>Usa ejemplos reales:</strong> Crea oraciones con cada verbo en contextos que uses frecuentemente.</li>
            <li><strong>Prioriza irregulares:</strong> Son los mas utiles y dificiles, asi que dedicales mas tiempo.</li>
            <li><strong>Combina con tu sistema:</strong> Agrega estos verbos a tu base de datos personal usando el boton "Agregar a mi vocabulario".</li>
            <li><strong>Estudia por grupos:</strong> Semana 1-2: verbos 1-25, Semana 3-4: verbos 26-50, etc.</li>
        </ul>
    </div>

</div>

<script>
// Funcion para agregar verbo al vocabulario personal
function addToVocabulary(englishWord, spanishTranslation) {
    // Crear formulario para enviar a add.php
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'add.php';
    form.style.display = 'none';
    
    // Campo CSRF
    const csrfField = document.createElement('input');
    csrfField.type = 'hidden';
    csrfField.name = 'csrf_token';
    csrfField.value = '<?php echo $_SESSION['csrf_token']; ?>';
    
    // Campo palabra en ingles
    const englishField = document.createElement('input');
    englishField.type = 'hidden';
    englishField.name = 'english_word';
    englishField.value = englishWord;
    
    // Campo traduccion en espanol
    const spanishField = document.createElement('input');
    spanishField.type = 'hidden';
    spanishField.name = 'spanish_translation';
    spanishField.value = spanishTranslation;
    
    // Campo observacion
    const observationField = document.createElement('input');
    observationField.type = 'hidden';
    observationField.name = 'observation';
    observationField.value = 'Agregado desde lista de 100 verbos mas usados (COCA)';
    
    // Campo para indicar origen
    const sourceField = document.createElement('input');
    sourceField.type = 'hidden';
    sourceField.name = 'from_verbs_list';
    sourceField.value = '1';
    
    form.appendChild(csrfField);
    form.appendChild(englishField);
    form.appendChild(spanishField);
    form.appendChild(observationField);
    form.appendChild(sourceField);
    
    document.body.appendChild(form);
    
    // Confirmar accion
    if (confirm(`¿Agregar "${englishWord}" (${spanishTranslation}) a tu vocabulario personal?`)) {
        form.submit();
    } else {
        document.body.removeChild(form);
    }
}

// Funcion para resaltar terminos de busqueda
function highlightSearchTerms() {
    const searchTerm = '<?php echo htmlspecialchars($search); ?>';
    if (searchTerm.length > 0) {
        const verbCards = document.querySelectorAll('.verb-english, .verb-spanish');
        verbCards.forEach(card => {
            const text = card.textContent;
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            if (regex.test(text)) {
                card.innerHTML = text.replace(regex, '<mark style="background: #ffeb3b; padding: 2px 4px; border-radius: 3px;">$1</mark>');
            }
        });
    }
}

// Ejecutar al cargar la pagina
document.addEventListener('DOMContentLoaded', function() {
    highlightSearchTerms();
    
    // Agregar animacion suave a las tarjetas
    const verbCards = document.querySelectorAll('.verb-card');
    verbCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 50);
    });
});
</script>

</body>
</html>