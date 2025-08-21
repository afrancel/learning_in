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
if (isset($_POST['update_word'])) {
    $english = trim($_POST['english']);
    $spanish = trim($_POST['spanish']);
    $observation = trim($_POST['observation']);
    $id = intval($_POST['id']);
    
    if (!empty($english) && !empty($spanish) && $id > 0) {
        $stmt = $pdo->prepare("UPDATE words SET english_word=?, spanish_translation=?, observation=? WHERE id=?");
        $stmt->execute([$english, $spanish, $observation, $id]);
        $message = "Palabra actualizada exitosamente!";
    }
}

if (isset($_POST['delete_word'])) {
    $id = intval($_POST['id']);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM words WHERE id=?");
        $stmt->execute([$id]);
        $message = "Palabra eliminada exitosamente!";
    }
}

// Busqueda
$search_results = [];
$search_term = '';
if (isset($_GET['search']) && $_GET['search']) {
    $search_term = trim($_GET['search']);
    $search = '%' . $search_term . '%';
    $stmt = $pdo->prepare("SELECT * FROM words WHERE english_word LIKE ? OR spanish_translation LIKE ? OR observation LIKE ? ORDER BY english_word LIMIT 100");
    $stmt->execute([$search, $search, $search]);
    $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Manejar parametro q para busqueda directa
if (isset($_GET['q']) && $_GET['q']) {
    $search_term = trim($_GET['q']);
    $search = '%' . $search_term . '%';
    $stmt = $pdo->prepare("SELECT * FROM words WHERE english_word LIKE ? OR spanish_translation LIKE ? OR observation LIKE ? ORDER BY english_word LIMIT 100");
    $stmt->execute([$search, $search, $search]);
    $search_results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$stats = $pdo->query("SELECT COUNT(*) as total FROM words")->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar Palabras - Vocabulario</title>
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
        <a href="search.php" class="nav-btn active">Buscar</a>
        <a href="study.php" class="nav-btn">Estudiar</a>
        <a href="list.php" class="nav-btn">Lista Completa</a>
        <a href="verbs.php" class="nav-btn">100 Verbos</a>
    </div>

    <?php if (isset($message)): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <h2>Buscar Palabras</h2>
    
    <form method="GET" style="margin-bottom: 30px;">
        <div class="form-group">
            <label>Buscar por palabra en ingles, espanol u observacion:</label>
            <div style="display: flex; gap: 10px;">
                <input type="text" name="search" value="<?= htmlspecialchars($search_term) ?>" 
                       placeholder="Escribe para buscar..." maxlength="50" style="flex: 1;" autofocus>
                <button type="submit" style="min-width: 120px;">Buscar</button>
            </div>
        </div>
    </form>

    <?php if ($search_term && empty($search_results)): ?>
        <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 5px;">
            <h3>No se encontraron resultados</h3>
            <p>No hay palabras que coincidan con "<strong><?= htmlspecialchars($search_term) ?></strong>"</p>
            <p>Intenta con terminos mas generales o revisa la ortografia</p>
        </div>
    <?php endif; ?>

    <?php if ($search_results): ?>
        <h3>Resultados de busqueda (<?= count($search_results) ?>):</h3>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Ingles</th>
                        <th>Espanol</th>
                        <th>Observacion</th>
                        <th>Estudiada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($search_results as $word): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($word['english_word']) ?></strong></td>
                            <td><?= htmlspecialchars($word['spanish_translation']) ?></td>
                            <td><?= htmlspecialchars($word['observation']) ?></td>
                            <td><?= $word['times_studied'] ?> veces</td>
                            <td>
                                <button onclick="editWord(<?= $word['id'] ?>, '<?= htmlspecialchars(addslashes($word['english_word'])) ?>', '<?= htmlspecialchars(addslashes($word['spanish_translation'])) ?>', '<?= htmlspecialchars(addslashes($word['observation'])) ?>')" 
                                        style="margin-right: 5px;">Editar</button>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <input type="hidden" name="id" value="<?= $word['id'] ?>">
                                    <button type="submit" name="delete_word" class="btn-danger" 
                                            onclick="return confirm('¿Estas seguro de eliminar esta palabra?')">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif (!$search_term): ?>
        <div style="text-align: center; padding: 40px; background: #e8f4fd; border-radius: 5px;">
            <h3>Busca en tu vocabulario</h3>
            <p>Escribe cualquier palabra para encontrar coincidencias en ingles, espanol o observaciones</p>
            <ul style="text-align: left; display: inline-block;">
                <li>Busca en ingles: <code>apple</code></li>
                <li>Busca en espanol: <code>manzana</code></li>
                <li>Busca en observaciones: <code>fruta</code></li>
            </ul>
        </div>
    <?php endif; ?>
</div>

<!-- Modal para editar -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:30px; border-radius:10px; width:90%; max-width:500px;">
        <h3>Editar Palabra</h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" id="edit_id" name="id">
            <div class="form-group">
                <label>Palabra en Ingles:</label>
                <input type="text" id="edit_english" name="english" required maxlength="100">
            </div>
            <div class="form-group">
                <label>Traduccion en Espanol:</label>
                <input type="text" id="edit_spanish" name="spanish" required maxlength="100">
            </div>
            <div class="form-group">
                <label>Observacion:</label>
                <textarea id="edit_observation" name="observation" rows="3" maxlength="500"></textarea>
            </div>
            <button type="submit" name="update_word">Actualizar</button>
            <button type="button" onclick="closeEdit()">Cancelar</button>
        </form>
    </div>
</div>

<script>
function editWord(id, english, spanish, observation) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_english').value = english;
    document.getElementById('edit_spanish').value = spanish;
    document.getElementById('edit_observation').value = observation;
    document.getElementById('editModal').style.display = 'block';
}

function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
}

document.getElementById('editModal').onclick = function(e) {
    if (e.target === this) closeEdit();
}
</script>

</body>
</html>