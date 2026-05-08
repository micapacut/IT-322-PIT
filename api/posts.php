<?php
declare(strict_types=1);

header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

function sendResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, author_name, is_anonymous, content, created_at FROM posts ORDER BY created_at DESC');
    sendResponse(200, ['posts' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $data = getJsonBody();

    $content = trim((string)($data['content'] ?? ''));
    $authorName = trim((string)($data['author_name'] ?? ''));
    $isAnonymous = !empty($data['is_anonymous']) ? 1 : 0;

    if ($content === '') {
        sendResponse(422, ['error' => 'Post content is required.']);
    }

    if (mb_strlen($content) > 1000) {
        sendResponse(422, ['error' => 'Post content is too long.']);
    }

    if ($isAnonymous === 1) {
        $authorName = 'Anonymous';
    } elseif ($authorName === '') {
        $authorName = 'Unknown User';
    }

    if (mb_strlen($authorName) > 60) {
        sendResponse(422, ['error' => 'Author name is too long.']);
    }

    $stmt = $pdo->prepare('INSERT INTO posts (author_name, is_anonymous, content) VALUES (:author_name, :is_anonymous, :content)');
    $stmt->execute([
        ':author_name' => $authorName,
        ':is_anonymous' => $isAnonymous,
        ':content' => $content,
    ]);

    sendResponse(201, ['message' => 'Post created.']);
}

if ($method === 'PUT') {
    $data = getJsonBody();

    $id = (int)($data['id'] ?? 0);
    $content = trim((string)($data['content'] ?? ''));

    if ($id <= 0) {
        sendResponse(422, ['error' => 'Valid post ID is required.']);
    }

    if ($content === '') {
        sendResponse(422, ['error' => 'Updated content is required.']);
    }

    if (mb_strlen($content) > 1000) {
        sendResponse(422, ['error' => 'Updated content is too long.']);
    }

    $stmt = $pdo->prepare('UPDATE posts SET content = :content WHERE id = :id');
    $stmt->execute([
        ':content' => $content,
        ':id' => $id,
    ]);

    if ($stmt->rowCount() === 0) {
        sendResponse(404, ['error' => 'Post not found or unchanged.']);
    }

    sendResponse(200, ['message' => 'Post updated.']);
}

if ($method === 'DELETE') {
    $data = getJsonBody();
    $id = (int)($data['id'] ?? 0);

    if ($id <= 0) {
        sendResponse(422, ['error' => 'Valid post ID is required.']);
    }

    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() === 0) {
        sendResponse(404, ['error' => 'Post not found.']);
    }

    sendResponse(200, ['message' => 'Post deleted.']);
}

sendResponse(405, ['error' => 'Method not allowed.']);
