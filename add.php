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

// Manejar logout - LÍNEAS AGREGADAS
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

try {
    $pdo = new PDO("sqlite:" . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexion: " . $e->getMessage());
}

// CSRF
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_POST && (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token'])) {
    die("Error de seguridad: Token CSRF invalido");
}

// Inicializar variables
$success = '';
$error = '';
$from_verbs_list = false;
$pre_filled_english = '';
$pre_filled_spanish = '';
$pre_filled_observation = '';
$auto_added = false;

// Manejar palabras que vienen desde la lista de 100 verbos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['from_verbs_list'])) {
    $from_verbs_list = true;
    $pre_filled_english = isset($_POST['english_word']) ? trim($_POST['english_word']) : '';
    $pre_filled_spanish = isset($_POST['spanish_translation']) ? trim($_POST['spanish_translation']) : '';
    $pre_filled_observation = isset($_POST['observation']) ? trim($_POST['observation']) : '';
    
    // Procesar automaticamente si vienen todos los datos necesarios
    if (!empty($pre_filled_english) && !empty($pre_filled_spanish)) {
        
        // Validar longitudes
        if (strlen($pre_filled_english) > 100) {
            $error = "La palabra en ingles es demasiado larga (maximo 100 caracteres).";
        } elseif (strlen($pre_filled_spanish) > 100) {
            $error = "La traduccion en espanol es demasiado larga (maximo 100 caracteres).";
        } elseif (strlen($pre_filled_observation) > 500) {
            $error = "La observacion es demasiado larga (maximo 500 caracteres).";
        } else {
            
            try {
                // Verificar si la palabra ya existe
                $checkStmt = $pdo->prepare("SELECT id FROM words WHERE LOWER(english_word) = LOWER(?)");
                $checkStmt->execute([$pre_filled_english]);
                
                if ($checkStmt->fetch()) {
                    $error = "La palabra '{$pre_filled_english}' ya existe en tu vocabulario.";
                } else {
                    // Insertar la palabra
                    $stmt = $pdo->prepare("INSERT INTO words (english_word, spanish_translation, observation) VALUES (?, ?, ?)");
                    $stmt->execute([$pre_filled_english, $pre_filled_spanish, $pre_filled_observation]);
                    
                    $success = "'{$pre_filled_english}' agregado exitosamente desde la lista de 100 verbos mas usados.";
                    $auto_added = true;
                    
                    // Limpiar campos después de agregar exitosamente
                    $pre_filled_english = '';
                    $pre_filled_spanish = '';
                    $pre_filled_observation = '';
                }
                
            } catch (PDOException $e) {
                $error = "Error al agregar la palabra: " . $e->getMessage();
            }
        }
    }
}

// Procesar formulario normal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['from_verbs_list'])) {
    $english_word = trim($_POST['english_word']);
    $spanish_translation = trim($_POST['spanish_translation']);
    $observation = trim($_POST['observation']);
    
    // Validaciones
    if (empty($english_word)) {
        $error = "La palabra en ingles es obligatoria.";
    } elseif (empty($spanish_translation)) {
        $error = "La traduccion en espanol es obligatoria.";
    } elseif (strlen($english_word) > 100) {
        $error = "La palabra en ingles es demasiado larga (maximo 100 caracteres).";
    } elseif (strlen($spanish_translation) > 100) {
        $error = "La traduccion en espanol es demasiado larga (maximo 100 caracteres).";
    } elseif (strlen($observation) > 500) {
        $error = "La observacion es demasiado larga (maximo 500 caracteres).";
    } else {
        try {
            // Verificar si la palabra ya existe
            $checkStmt = $pdo->prepare("SELECT id FROM words WHERE LOWER(english_word) = LOWER(?)");
            $checkStmt->execute([$english_word]);
            
            if ($checkStmt->fetch()) {
                $error = "La palabra '{$english_word}' ya existe en tu vocabulario.";
            } else {
                // Insertar la palabra
                $stmt = $pdo->prepare("INSERT INTO words (english_word, spanish_translation, observation) VALUES (?, ?, ?)");
                $stmt->execute([$english_word, $spanish_translation, $observation]);
                
                $success = "Palabra agregada exitosamente.";
                
                // Limpiar campos después del éxito
                $english_word = '';
                $spanish_translation = '';
                $observation = '';
            }
        } catch (PDOException $e) {
            $error = "Error al agregar la palabra: " . $e->getMessage();
        }
    }
}

$stats = $pdo->query("SELECT COUNT(*) as total FROM words")->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar - Vocabulario</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .from-verbs-notification {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            border: 2px solid #2196f3;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            animation: slideInDown 0.5s ease-out;
        }

        .success-notification {
            background: linear-gradient(135deg, #e8f5e8, #c8e6c9);
            border: 2px solid #4caf50;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            animation: slideInDown 0.5s ease-out;
        }

        @keyframes slideInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 15px;
        }

        .btn-group a {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .verb-source-info {
            background: #f8f9fa;
            border-left: 4px solid #007cba;
            padding: 15px;
            margin-top: 20px;
            border-radius: 0 8px 8px 0;
        }

        .stats-container {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #007cba;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .stat-number {
            font-size: 2em;
            font-weight: bold;
            color: #007cba;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9em;
        }

        .tips-container {
            margin-top: 30px;
            padding: 20px;
            background: #e3f2fd;
            border-radius: 8px;
            border-left: 4px solid #2196f3;
        }

        .tips-container h3 {
            color: #1976d2;
            margin-bottom: 15px;
        }

        .tips-container ul {
            list-style: none;
            padding: 0;
        }

        .tips-container li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(25, 118, 210, 0.1);
        }

        .tips-container li:last-child {
            border-bottom: none;
        }

        .tips-container li::before {
            content: "• ";
            color: #2196f3;
            font-weight: bold;
            margin-right: 8px;
        }

        @media (max-width: 768px) {
            .btn-group {
                flex-direction: column;
            }
            
            .btn-group a {
                margin-bottom: 10px;
                text-align: center;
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
    <strong>Total de palabras: <?= $stats['total'] ?></strong>
</div>

<div class="container">
    <div class="page-nav">
        <a href="add.php" class="nav-btn active">Agregar Palabra</a>
        <a href="search.php" class="nav-btn">Buscar</a>
        <a href="study.php" class="nav-btn">Estudiar</a>
        <a href="list.php" class="nav-btn">Lista Completa</a>
        <a href="verbs.php" class="nav-btn">100 Verbos</a>
    </div>

    <h2>Agregar Nueva Palabra</h2>

    <!-- Notificacion especial para verbos de la lista -->
    <?php if ($from_verbs_list && !$auto_added): ?>
    <div class="from-verbs-notification">
        <h3 style="color: #1976d2; margin-bottom: 10px;">Agregando desde Lista de 100 Verbos Mas Usados</h3>
        <p>Has seleccionado agregar <strong><?php echo htmlspecialchars($_POST['english_word'] ?? ''); ?></strong> desde la lista de verbos mas frecuentes del ingles.</p>
        <p><small>Los campos se han prellenado automaticamente. Puedes modificar la informacion antes de guardar.</small></p>
    </div>
    <?php endif; ?>

    <!-- Notificacion de exito automatico -->
    <?php if ($auto_added): ?>
    <div class="success-notification">
        <h3 style="color: #2e7d32; margin-bottom: 10px;">Verbo Agregado Exitosamente!</h3>
        <p>El verbo se ha agregado automaticamente a tu vocabulario personal.</p>
        <div class="btn-group">
            <a href="verbs.php" style="background: #6f42c1; color: white;">
                Volver a Lista de 100 Verbos
            </a>
            <a href="search.php?q=<?php echo urlencode($_POST['english_word'] ?? ''); ?>" style="background: #17a2b8; color: white;">
                Ver en Busqueda
            </a>
            <a href="study.php" style="background: #28a745; color: white;">
                Estudiar Ahora
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Mensajes de exito/error normales -->
    <?php if (!empty($success) && !$auto_added): ?>
        <div class="message"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <!-- Formulario -->
    <form method="POST" action="add.php">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        
        <div class="form-group">
            <label for="english_word">Palabra en Ingles *</label>
            <input type="text" 
                   id="english_word" 
                   name="english_word" 
                   value="<?php echo htmlspecialchars($pre_filled_english); ?>" 
                   placeholder="Ejemplo: beautiful" 
                   required 
                   maxlength="100">
        </div>

        <div class="form-group">
            <label for="spanish_translation">Traduccion en Espanol *</label>
            <input type="text" 
                   id="spanish_translation" 
                   name="spanish_translation" 
                   value="<?php echo htmlspecialchars($pre_filled_spanish); ?>" 
                   placeholder="Ejemplo: hermoso/a" 
                   required 
                   maxlength="100">
        </div>

        <div class="form-group">
            <label for="observation">Observacion (Opcional)</label>
            <textarea id="observation" 
                      name="observation" 
                      placeholder="Ejemplo: Se usa para describir algo visualmente atractivo. Sinonimos: pretty, lovely" 
                      rows="3" 
                      maxlength="500"><?php echo htmlspecialchars($pre_filled_observation); ?></textarea>
            <small style="color: #666; font-size: 0.9em;">Puedes agregar contexto, ejemplos, sinonimos, etc.</small>
        </div>

        <button type="submit">Agregar Palabra</button>
    </form>

    <!-- Informacion adicional para verbos de la lista -->
    <?php if ($from_verbs_list): ?>
    <div class="verb-source-info">
        <h4 style="color: #007cba; margin-bottom: 10px;">Informacion del Verbo</h4>
        <p style="margin-bottom: 10px;">
            <small>Este verbo viene de la lista de los 100 mas usados en ingles segun el 
            <strong>Corpus of Contemporary American English (COCA)</strong> de Brigham Young University.</small>
        </p>
        <div style="text-align: center; margin-top: 15px;">
            <a href="verbs.php" style="background: #6f42c1; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px;">
                Volver a la Lista de 100 Verbos
            </a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Estadisticas rapidas -->
    <?php
    try {
        $countStmt = $pdo->query("SELECT COUNT(*) as total FROM words");
        $totalWords = $countStmt->fetch()['total'];
        
        $recentStmt = $pdo->query("SELECT COUNT(*) as recent FROM words WHERE date_added >= datetime('now', '-7 days')");
        $recentWords = $recentStmt->fetch()['recent'];
    } catch (PDOException $e) {
        $totalWords = 0;
        $recentWords = 0;
    }
    ?>

    <div class="stats-container">
        <h3>Estadisticas de tu Vocabulario</h3>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalWords; ?></div>
                <div class="stat-label">Palabras Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $recentWords; ?></div>
                <div class="stat-label">Esta Semana</div>
            </div>
        </div>
    </div>

    <!-- Tips de uso -->
    <div class="tips-container">
        <h3>Tips para Agregar Palabras</h3>
        <ul>
            <li><strong>Se especifico:</strong> Agrega el contexto o uso particular de la palabra</li>
            <li><strong>Incluye sinonimos:</strong> Te ayudara a recordar mejor</li>
            <li><strong>Agrega ejemplos:</strong> Una oracion de ejemplo es muy util</li>
            <li><strong>Usa la observacion:</strong> Para pronunciacion, gramatica o contexto cultural</li>
        </ul>
    </div>

</div>

<script>
// Auto-focus en el primer campo vacio
document.addEventListener('DOMContentLoaded', function() {
    const englishField = document.getElementById('english_word');
    const spanishField = document.getElementById('spanish_translation');
    
    if (englishField && englishField.value === '') {
        englishField.focus();
    } else if (spanishField && spanishField.value === '') {
        spanishField.focus();
    }
});

// Validacion del formulario
document.querySelector('form').addEventListener('submit', function(e) {
    const englishWord = document.getElementById('english_word').value.trim();
    const spanishTranslation = document.getElementById('spanish_translation').value.trim();
    
    if (englishWord === '') {
        alert('Por favor ingresa la palabra en ingles.');
        document.getElementById('english_word').focus();
        e.preventDefault();
        return false;
    }
    
    if (spanishTranslation === '') {
        alert('Por favor ingresa la traduccion en espanol.');
        document.getElementById('spanish_translation').focus();
        e.preventDefault();
        return false;
    }
});

// Contador de caracteres para observacion
const observationField = document.getElementById('observation');
if (observationField) {
    observationField.addEventListener('input', function() {
        const remaining = 500 - this.value.length;
        let counter = document.querySelector('.char-counter');
        
        if (!counter) {
            counter = document.createElement('small');
            counter.className = 'char-counter';
            counter.style.color = '#666';
            counter.style.fontSize = '0.8em';
            counter.style.display = 'block';
            counter.style.marginTop = '5px';
            this.parentNode.appendChild(counter);
        }
        
        counter.textContent = `${remaining} caracteres restantes`;
        
        if (remaining < 50) {
            counter.style.color = '#d63384';
        } else {
            counter.style.color = '#666';
        }
    });
}
</script>

</body>
</html>