<?php
session_start();

// Inisialisasi session contacts jika belum ada
if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}

// Fungsi untuk menambahkan kontak
function addContact($name, $email, $phone) {
    $_SESSION['contacts'][] = [
        'id' => uniqid(),
        'name' => htmlspecialchars(trim($name)),
        'email' => htmlspecialchars(trim($email)),
        'phone' => htmlspecialchars(trim($phone))
    ];
}

// Fungsi untuk menghapus kontak
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $_SESSION['contacts'] = array_filter($_SESSION['contacts'], function($contact) use ($id) {
        return $contact['id'] !== $id;
    });
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Fungsi untuk mendapatkan kontak berdasarkan ID (untuk edit)
$editContact = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    foreach ($_SESSION['contacts'] as $contact) {
        if ($contact['id'] === $id) {
            $editContact = $contact;
            break;
        }
    }
}

// Proses form (tambah atau edit)
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $id = $_POST['id'] ?? null;

    // Validasi
    if (empty($name)) $errors[] = 'Nama wajib diisi.';
    if (empty($email)) {
        $errors[] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if (empty($errors)) {
        if ($id) {
            // Update kontak
            foreach ($_SESSION['contacts'] as &$contact) {
                if ($contact['id'] === $id) {
                    $contact['name'] = htmlspecialchars(trim($name));
                    $contact['email'] = htmlspecialchars(trim($email));
                    $contact['phone'] = htmlspecialchars(trim($phone));
                    break;
                }
            }
        } else {
            // Tambah baru
            addContact($name, $email, $phone);
        }
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kontak</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans">

<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Sistem Manajemen Kontak</h1>

    <!-- Form Tambah/Edit Kontak -->
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            <?= $editContact ? 'Edit Kontak' : 'Tambah Kontak Baru' ?>
        </h2>

        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="id" value="<?= $editContact['id'] ?? '' ?>">

            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="<?= htmlspecialchars($editContact['name'] ?? $_POST['name'] ?? '') ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($editContact['email'] ?? $_POST['email'] ?? '') ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    required
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Nomor Telepon (Opsional)</label>
                <input
                    type="text"
                    name="phone"
                    value="<?= htmlspecialchars($editContact['phone'] ?? $_POST['phone'] ?? '') ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    <?= $editContact ? 'Simpan Perubahan' : 'Tambah Kontak' ?>
                </button>
                <?php if ($editContact): ?>
                    <a href="<?= $_SERVER['PHP_SELF'] ?>" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Batal</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Daftar Kontak -->
    <div>
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Daftar Kontak</h2>

        <?php if (empty($_SESSION['contacts'])): ?>
            <p class="text-gray-500 italic">Belum ada kontak.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Telepon</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($_SESSION['contacts'] as $contact): ?>
                            <tr>
                                <td class="px-4 py-2"><?= $contact['name'] ?></td>
                                <td class="px-4 py-2"><?= $contact['email'] ?></td>
                                <td class="px-4 py-2"><?= $contact['phone'] ?: '—' ?></td>
                                <td class="px-4 py-2">
                                    <a href="?edit=<?= $contact['id'] ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                                    <a href="?delete=<?= $contact['id'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Hapus kontak ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>