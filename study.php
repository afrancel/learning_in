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

// Procesar acciones
if (isset($_POST['study_session'])) {
    $limit = intval($_POST['study_limit']);
    if ($limit > 0 && $limit <= 100) {
        $stmt = $pdo->prepare("SELECT * FROM words ORDER BY times_studied ASC, RANDOM() LIMIT ?");
        $stmt->execute([$limit]);
        $study_words = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $_SESSION['current_study'] = $study_words;
        $_SESSION['study_index'] = 0;
        $_SESSION['study_correct'] = 0;
        $_SESSION['study_incorrect'] = [];
        unset($_SESSION['last_answer_result']);
    }
}

if (isset($_POST['check_answer'])) {
    $word_id = intval($_POST['word_id']);
    $user_answer = trim(strtolower($_POST['user_answer']));
    $correct_answer = trim(strtolower($_POST['correct_answer']));
    $study_index = intval($_POST['study_index']);
    
    if ($user_answer === $correct_answer) {
        $_SESSION['study_correct']++;
        $update_stmt = $pdo->prepare("UPDATE words SET times_studied = times_studied + 1 WHERE id = ?");
        $update_stmt->execute([$word_id]);
        $answer_result = 'correct';
    } else {
        $_SESSION['study_incorrect'][] = $_SESSION['current_study'][$study_index];
        $answer_result = 'incorrect';
    }
    
    $_SESSION['study_index']++;
    $_SESSION['last_answer_result'] = $answer_result;
}

if (isset($_POST['restart_incorrect'])) {
    if (!empty($_SESSION['study_incorrect'])) {
        $_SESSION['current_study'] = $_SESSION['study_incorrect'];
        $_SESSION['study_index'] = 0;
        $_SESSION['study_incorrect'] = [];
        unset($_SESSION['last_answer_result']);
    }
}

if (isset($_POST['new_session'])) {
    unset($_SESSION['current_study']);
    unset($_SESSION['study_index']);
    unset($_SESSION['study_correct']);
    unset($_SESSION['study_incorrect']);
    unset($_SESSION['last_answer_result']);
}

$stats = $pdo->query("SELECT COUNT(*) as total FROM words")->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiar - Vocabulario</title>
    <link rel="stylesheet" href="styles.css">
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
        <a href="add.php" class="nav-btn">Agregar Palabra</a>
        <a href="search.php" class="nav-btn">Buscar</a>
        <a href="study.php" class="nav-btn active">Estudiar</a>
        <a href="list.php" class="nav-btn">Lista Completa</a>
        <a href="verbs.php" class="nav-btn">100 Verbos</a>
    </div>

    <h2>Sesion de Estudio</h2>
    
    <?php if (!isset($_SESSION['current_study'])): ?>
        
        <?php if ($stats['total'] == 0): ?>
            <div style="text-align: center; padding: 40px; background: #fff3cd; border-radius: 5px;">
                <h3>No tienes palabras para estudiar</h3>
                <p>Primero necesitas agregar algunas palabras a tu vocabulario</p>
                <a href="add.php" style="display: inline-block; padding: 15px 30px; background: #007cba; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px;">
                    Agregar Primera Palabra
                </a>
            </div>
        <?php else: ?>
            <form method="POST" style="max-width: 400px; margin: 0 auto;">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                
                <div class="form-group">
                    <label>¿Cuantas palabras quieres estudiar?</label>
                    <select name="study_limit" style="text-align: center; font-size: 16px;">
                        <option value="5">5 palabras (rapido)</option>
                        <option value="10">10 palabras</option>
                        <option value="20" selected>20 palabras (recomendado)</option>
                        <option value="30">30 palabras</option>
                        <option value="50">50 palabras (intensivo)</option>
                    </select>
                </div>
                
                <button type="submit" name="study_session" style="width: 100%; font-size: 18px; padding: 15px;">
                    Iniciar Sesion de Estudio
                </button>
            </form>

            <div style="margin-top: 30px; padding: 20px; background: #e8f4fd; border-radius: 5px;">
                <h3>Como funciona el estudio:</h3>
                <ul>
                    <li>Te mostrare palabras en <strong>espanol</strong></li>
                    <li>Tu escribes la traduccion en <strong>ingles</strong></li>
                    <li>Te digo si es correcto o incorrecto</li>
                    <li>Al final puedes repasar las palabras que fallaste</li>
                    <li>Solo las palabras correctas cuentan como "estudiadas"</li>
                </ul>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <?php 
        $current_study = $_SESSION['current_study'];
        $study_index = $_SESSION['study_index'] ?? 0;
        $total_words = count($current_study);
        $correct_count = $_SESSION['study_correct'] ?? 0;
        ?>
        
        <?php if ($study_index < $total_words): ?>
            <?php $current_word = $current_study[$study_index]; ?>
            
            <div style="text-align: center; margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                <h3>Progreso: <?= $study_index + 1 ?> / <?= $total_words ?> | Correctas: <?= $correct_count ?> | Incorrectas: <?= count($_SESSION['study_incorrect']) ?></h3>
                <div style="background: #ddd; height: 10px; border-radius: 5px; margin-top: 10px;">
                    <div style="background: #28a745; height: 100%; width: <?= ($study_index / $total_words) * 100 ?>%; border-radius: 5px; transition: width 0.3s;"></div>
                </div>
            </div>
            
            <?php if (isset($_SESSION['last_answer_result'])): ?>
                <div class="<?= $_SESSION['last_answer_result'] === 'correct' ? 'message' : 'error' ?>" style="text-align: center; margin-bottom: 20px; font-size: 18px;">
                    <?php if ($_SESSION['last_answer_result'] === 'correct'): ?>
                        ¡Correcto! Excelente trabajo.
                    <?php else: ?>
                        Incorrecto. La respuesta correcta era: <strong><?= htmlspecialchars($current_study[$study_index-1]['english_word']) ?></strong>
                    <?php endif; ?>
                </div>
                <?php unset($_SESSION['last_answer_result']); ?>
            <?php endif; ?>
            
            <div class="study-card" style="background: #e8f4fd; border: 2px solid #007cba; max-width: 600px; margin: 0 auto;">
                <h3>Traduce esta palabra al ingles:</h3>
                <div class="spanish-word" style="font-size: 32px; font-weight: bold; color: #2d3436; margin: 25px 0; padding: 20px; background: white; border-radius: 5px;">
                    <?= htmlspecialchars($current_word['spanish_translation']) ?>
                </div>
                
                <?php if ($current_word['observation']): ?>
                    <div class="observation" style="margin-bottom: 20px; padding: 10px; background: #fff3cd; border-radius: 5px;">
                        <strong>Pista:</strong> <em><?= htmlspecialchars($current_word['observation']) ?></em>
                    </div>
                <?php endif; ?>
                
                <form method="POST" style="margin-top: 20px;" onsubmit="return validateAnswer()">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <input type="hidden" name="word_id" value="<?= $current_word['id'] ?>">
                    <input type="hidden" name="correct_answer" value="<?= htmlspecialchars($current_word['english_word']) ?>">
                    <input type="hidden" name="study_index" value="<?= $study_index ?>">
                    
                    <div class="form-group">
                        <input type="text" name="user_answer" id="user_answer" placeholder="Escribe la palabra en ingles..." 
                               style="font-size: 20px; text-align: center; padding: 20px; width: 100%;" 
                               autocomplete="off" autofocus required>
                    </div>
                    
                    <button type="submit" name="check_answer" style="font-size: 18px; padding: 15px 40px; width: 100%;">
                        Verificar Respuesta
                    </button>
                </form>
            </div>
            
        <?php else: ?>
            <!-- Sesion completada -->
            <div class="study-card" style="background: #d4edda; border: 2px solid #28a745; text-align: center; max-width: 600px; margin: 0 auto;">
                <h2>¡Sesion Completada!</h2>
                <div style="font-size: 20px; margin: 20px 0;">
                    <div style="margin: 10px 0;"><strong>Correctas:</strong> <?= $correct_count ?> / <?= $total_words ?></div>
                    <div style="margin: 10px 0;"><strong>Porcentaje:</strong> <?= round(($correct_count / $total_words) * 100) ?>%</div>
                    <?php if (!empty($_SESSION['study_incorrect'])): ?>
                        <div style="margin: 10px 0;"><strong>Para repasar:</strong> <?= count($_SESSION['study_incorrect']) ?> palabras</div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($_SESSION['study_incorrect'])): ?>
                    <div style="margin: 20px 0;">
                        <form method="POST" style="display: inline; margin-right: 10px;">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <button type="submit" name="restart_incorrect" style="background: #dc3545; font-size: 16px; padding: 12px 25px;">
                                Repasar Palabras Incorrectas
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
                
                <div style="margin-top: 20px;">
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <button type="submit" name="new_session" style="background: #28a745; font-size: 16px; padding: 12px 25px;">
                            Nueva Sesion de Estudio
                        </button>
                    </form>
                </div>
                
                <?php
                // Evaluar rendimiento
                $percentage = round(($correct_count / $total_words) * 100);
                if ($percentage >= 90) {
                    $feedback = "¡Excelente! Dominas muy bien estas palabras.";
                    $color = "#28a745";
                } elseif ($percentage >= 70) {
                    $feedback = "¡Bien! Vas por buen camino.";
                    $color = "#ffc107";
                } else {
                    $feedback = "Sigue practicando, mejoraras con el tiempo.";
                    $color = "#dc3545";
                }
                ?>
                
                <div style="margin-top: 20px; padding: 15px; background: <?= $color ?>; color: white; border-radius: 5px;">
                    <?= $feedback ?>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

</div>

<script>
// Auto-focus y validacion MEJORADA
document.addEventListener('DOMContentLoaded', function() {
    const answerInput = document.querySelector('input[name="user_answer"]');
    if (answerInput) {
        answerInput.focus();
        
        // Enviar con Enter
        answerInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (validateAnswer()) {
                    this.closest('form').submit();
                }
            }
        });
    }
});

// Validacion ARREGLADA - verifica que no este vacio
function validateAnswer() {
    const input = document.getElementById('user_answer');
    if (!input) {
        alert('Error: Campo de respuesta no encontrado.');
        return false;
    }
    
    const value = input.value.trim();
    if (value === '') {
        alert('Por favor escribe una respuesta antes de verificar.');
        input.focus();
        return false;
    }
    
    return true;
}
</script>

</body>
</html>