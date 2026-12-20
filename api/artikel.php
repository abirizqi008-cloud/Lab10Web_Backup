<?php

session_start();

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = new Database();

    // GET: Mengambil semua artikel
    if ($method === 'GET') {
        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);

        $db->close();
        exit;
    }

    // POST: Menambahkan artikel
    if ($method === 'POST') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);

            $db->close();
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi artikel wajib diisi.'
            ]);

            $db->close();
            exit;
        }

        $berhasil = $db->insertArticle($judul, $isi);

        http_response_code($berhasil ? 201 : 500);

        echo json_encode([
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil ditambahkan.'
                : 'Artikel gagal ditambahkan.'
        ], JSON_UNESCAPED_UNICODE);

        $db->close();
        exit;
    }

    // PUT: Mengubah artikel
    if ($method === 'PUT') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);

            $db->close();
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $id = filter_var(
            $input['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (!$id || $id < 1 || $judul === '' || $isi === '') {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'ID, judul, dan isi artikel wajib diisi.'
            ]);

            $db->close();
            exit;
        }

        $berhasil = $db->updateArticle($id, $judul, $isi);

        echo json_encode([
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil diubah.'
                : 'Artikel gagal diubah.'
        ], JSON_UNESCAPED_UNICODE);

        $db->close();
        exit;
    }

    // DELETE: Menghapus artikel
    if ($method === 'DELETE') {

        if (!isset($_SESSION['user'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ]);

            $db->close();
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        $id = filter_var(
            $input['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id < 1) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid.'
            ]);

            $db->close();
            exit;
        }

        $berhasil = $db->deleteArticle($id);

        echo json_encode([
            'success' => $berhasil,
            'message' => $berhasil
                ? 'Artikel berhasil dihapus.'
                : 'Artikel gagal dihapus.'
        ], JSON_UNESCAPED_UNICODE);

        $db->close();
        exit;
    }

    // Method selain GET, POST, PUT, dan DELETE
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan.'
    ]);

    $db->close();
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}