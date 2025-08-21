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

// Parametros de ordenacion y paginacion
$order_by = $_GET['order'] ?? 'english_word';
$order_dir = $_GET['dir'] ?? 'ASC';
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 50;
$offset = ($page - 1) * $per_page;

// Validar orden
$valid_orders = ['english_word', 'spanish_translation', 'date_added', 'times_studied'];
if (!in_array($order_by, $valid_orders)) {
    $order_by = 'english_word';
}
$order_dir = ($order_dir === 'DESC') ? 'DESC' : 'ASC';

// Obtener total de palabras
$total_stmt = $pdo->query("SELECT COUNT(*) as total FROM words");
$total_words = $total_stmt->fetch()['total'];
$total_pages = ceil($total_words / $per_page);

// Obtener palabras con paginacion
$stmt = $pdo->prepare("SELECT * FROM words ORDER BY {$order_by} {$order_dir} LIMIT ? OFFSET ?");
$stmt->execute([$per_page, $offset]);
$all_words = $stmt->fetchAll(PDO::FETCH_ASSOC);

function toggleDirection($current_dir) {
    return ($current_dir === 'ASC') ? 'DESC' : 'ASC';
}

$stats = $pdo->query("SELECT COUNT(*) as total FROM words")->fetch();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Completa - Vocabulario</title>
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
        <a href="study.php" class="nav-btn">Estudiar</a>
        <a href="list.php" class="nav-btn active">Lista Completa</a>
        <a href="verbs.php" class="nav-btn">100 Verbos</a>
    </div>

    <h2>Lista Completa de Palabras</h2>
    
    <?php if ($all_words): ?>
        
        <!-- Controles de ordenacion -->
        <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <strong>Ordenar por:</strong>
            <a href="?order=english_word&dir=<?= toggleDirection($order_by === 'english_word' ? $order_dir : 'ASC') ?>&page=<?= $page ?>" 
               style="margin: 0 10px; text-decoration: none; padding: 5px 10px; background: <?= $order_by === 'english_word' ? '#007cba' : '#ddd' ?>; color: <?= $order_by === 'english_word' ? 'white' : 'black' ?>; border-radius: 3px;">
                Ingles <?= $order_by === 'english_word' ? ($order_dir === 'ASC' ? '↑' : '↓') : '' ?>
            </a>
            <a href="?order=spanish_translation&dir=<?= toggleDirection($order_by === 'spanish_translation' ? $order_dir : 'ASC') ?>&page=<?= $page ?>" 
               style="margin: 0 10px; text-decoration: none; padding: 5px 10px; background: <?= $order_by === 'spanish_translation' ? '#007cba' : '#ddd' ?>; color: <?= $order_by === 'spanish_translation' ? 'white' : 'black' ?>; border-radius: 3px;">
                Espanol <?= $order_by === 'spanish_translation' ? ($order_dir === 'ASC' ? '↑' : '↓') : '' ?>
            </a>
            <a href="?order=date_added&dir=<?= toggleDirection($order_by === 'date_added' ? $order_dir : 'DESC') ?>&page=<?= $page ?>" 
               style="margin: 0 10px; text-decoration: none; padding: 5px 10px; background: <?= $order_by === 'date_added' ? '#007cba' : '#ddd' ?>; color: <?= $order_by === 'date_added' ? 'white' : 'black' ?>; border-radius: 3px;">
                Fecha <?= $order_by === 'date_added' ? ($order_dir === 'ASC' ? '↑' : '↓') : '' ?>
            </a>
            <a href="?order=times_studied&dir=<?= toggleDirection($order_by === 'times_studied' ? $order_dir : 'DESC') ?>&page=<?= $page ?>" 
               style="margin: 0 10px; text-decoration: none; padding: 5px 10px; background: <?= $order_by === 'times_studied' ? '#007cba' : '#ddd' ?>; color: <?= $order_by === 'times_studied' ? 'white' : 'black' ?>; border-radius: 3px;">
                Estudiada <?= $order_by === 'times_studied' ? ($order_dir === 'ASC' ? '↑' : '↓') : '' ?>
            </a>
        </div>

        <?php if ($total_pages > 1): ?>
            <div style="margin-bottom: 20px; text-align: center;">
                <span>Pagina <?= $page ?> de <?= $total_pages ?> (<?= $total_words ?> palabras total)</span>
            </div>
        <?php endif; ?>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ingles</th>
                        <th>Espanol</th>
                        <th>Observacion</th>
                        <th>Fecha</th>
                        <th>Estudiada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_words as $index => $word): ?>
                        <tr style="<?= $word['times_studied'] == 0 ? 'background-color: #fff3cd;' : '' ?>">
                            <td><?= $offset + $index + 1 ?></td>
                            <td><strong><?= htmlspecialchars($word['english_word']) ?></strong></td>
                            <td><?= htmlspecialchars($word['spanish_translation']) ?></td>
                            <td style="max-width: 200px; word-wrap: break-word;">
                                <?= htmlspecialchars($word['observation']) ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($word['date_added'])) ?></td>
                            <td style="text-align: center;">
                                <?php if ($word['times_studied'] == 0): ?>
                                    <span style="color: #dc3545;">Nueva</span>
                                <?php else: ?>
                                    <span style="color: #28a745;"><?= $word['times_studied'] ?> veces</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="search.php?search=<?= urlencode($word['english_word']) ?>" 
                                   style="text-decoration: none; margin-right: 5px; padding: 3px 8px; background: #17a2b8; color: white; border-radius: 3px; font-size: 12px;">
                                    Ver
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
            <div style="margin-top: 30px; text-align: center;">
                <div style="display: inline-block;">
                    <?php if ($page > 1): ?>
                        <a href="?order=<?= $order_by ?>&dir=<?= $order_dir ?>&page=1" 
                           style="margin: 0 5px; padding: 8px 12px; background: #007cba; color: white; text-decoration: none; border-radius: 3px;">« Primera</a>
                        <a href="?order=<?= $order_by ?>&dir=<?= $order_dir ?>&page=<?= $page - 1 ?>" 
                           style="margin: 0 5px; padding: 8px 12px; background: #007cba; color: white; text-decoration: none; border-radius: 3px;">‹ Anterior</a>
                    <?php endif; ?>

                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    for ($i = $start_page; $i <= $end_page; $i++): ?>
                        <a href="?order=<?= $order_by ?>&dir=<?= $order_dir ?>&page=<?= $i ?>" 
                           style="margin: 0 2px; padding: 8px 12px; background: <?= $i === $page ? '#28a745' : '#6c757d' ?>; color: white; text-decoration: none; border-radius: 3px;">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?order=<?= $order_by ?>&dir=<?= $order_dir ?>&page=<?= $page + 1 ?>" 
                           style="margin: 0 5px; padding: 8px 12px; background: #007cba; color: white; text-decoration: none; border-radius: 3px;">Siguiente ›</a>
                        <a href="?order=<?= $order_by ?>&dir=<?= $order_dir ?>&page=<?= $total_pages ?>" 
                           style="margin: 0 5px; padding: 8px 12px; background: #007cba; color: white; text-decoration: none; border-radius: 3px;">Ultima »</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Estadisticas adicionales -->
        <div style="margin-top: 30px; padding: 20px; background: #e8f4fd; border-radius: 5px;">
            <h3>Estadisticas de tu vocabulario:</h3>
            <?php
            $studied_count = $pdo->query("SELECT COUNT(*) as count FROM words WHERE times_studied > 0")->fetch()['count'];
            $never_studied = $total_words - $studied_count;
            $avg_studied = $pdo->query("SELECT AVG(times_studied) as avg FROM words WHERE times_studied > 0")->fetch()['avg'];
            ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 15px;">
                <div style="text-align: center; padding: 15px; background: white; border-radius: 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #28a745;"><?= $studied_count ?></div>
                    <div>Palabras estudiadas</div>
                </div>
                <div style="text-align: center; padding: 15px; background: white; border-radius: 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #dc3545;"><?= $never_studied ?></div>
                    <div>Palabras nuevas</div>
                </div>
                <div style="text-align: center; padding: 15px; background: white; border-radius: 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #007cba;"><?= round($avg_studied ?? 0, 1) ?></div>
                    <div>Promedio de estudio</div>
                </div>
                <div style="text-align: center; padding: 15px; background: white; border-radius: 5px;">
                    <div style="font-size: 24px; font-weight: bold; color: #ffc107;"><?= round(($studied_count / max(1, $total_words)) * 100) ?>%</div>
                    <div>Progreso total</div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div style="text-align: center; padding: 40px; background: #fff3cd; border-radius: 5px;">
            <h3>Tu vocabulario esta vacio</h3>
            <p>¡Es hora de agregar tus primeras palabras!</p>
            <a href="add.php" style="display: inline-block; padding: 15px 30px; background: #007cba; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px;">
                Agregar Primera Palabra
            </a>
        </div>
    <?php endif; ?>

</div>

</body>
</html>