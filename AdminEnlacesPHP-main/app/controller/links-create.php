<?php 
$title = "Registrar Proyectos   ";
$links = $db->query('SELECT * FROM links ORDER BY id DESC');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $url = $_POST['url'] ?? '';
    $description = $_POST['description'] ?? '';
    $errors = [];
}

if (empty($title) ) {
    $errors[] = 'El título es obligatorio.';
}

if (empty($url) ) {
    $errors[] = 'La URL es obligatoria.';
}

if (empty($description) ) {
    $errors[] = 'La descripción es obligatoria.';
}

if (empty($errors)) {
    $stmt = $db->q('INSERT INTO links (title, url, description) VALUES (:title, :url, :description)');
    $stmt->bindValue(':title', $title);
    $stmt->bindValue(':url', $url);
    $stmt->bindValue(':description', $description);
    $stmt->execute();

    header('Location: /links');
    exit;
}



require __DIR__ . '/../../resources/links-create.template.php';