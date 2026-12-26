<?php
session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/src/categories.php';
require_once __DIR__ . '/src/plants.php';

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$categories = getAllCategories($pdo);
$errors = [];
$editId = null;

$formData = [
    'name' => '',
    'selling_price' => '',
    'stock_level' => '',
    'alert_threshold' => '',
    'category_id' => ''
];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // DELETE
    if ($action === 'delete') {
        $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            $_SESSION['flash'] = 'Invalid plant ID.';
        } else {
            try {
                deletePlant($pdo, $id);
                $_SESSION['flash'] = 'Plant deleted successfully.';
            } catch (PDOException $e) {
                $_SESSION['flash'] = 'Impossible to delete this plant: it may already have been ordered.';
            }
        }

        header('Location: index.php');
        exit;
    }

    // ADD OR UPDATE
    if ($action === 'add' || $action === 'update') {
        $formData = [
            'name' => trim($_POST['name'] ?? ''),
            'selling_price' => trim($_POST['selling_price'] ?? ''),
            'stock_level' => trim($_POST['stock_level'] ?? ''),
            'alert_threshold' => trim($_POST['alert_threshold'] ?? ''),
            'category_id' => trim($_POST['category_id'] ?? '')
        ];

        $id = null;

        if ($action === 'update') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);

            if ($id === false || $id <= 0 || !getPlantById($pdo, $id)) {
                $errors[] = 'Invalid plant ID.';
            } else {
                $editId = $id;
            }
        }

        if ($formData['name'] === '') {
            $errors[] = 'Plant name is required.';
        } elseif (strlen($formData['name']) > 50) {
            $errors[] = 'Plant name must not exceed 50 characters.';
        }

        if (!is_numeric($formData['selling_price']) ||
            (float) $formData['selling_price'] <= 0) {
            $errors[] = 'Price must be a number greater than 0.';
        }

        $stock = filter_var($formData['stock_level'], FILTER_VALIDATE_INT);
        if ($stock === false || $stock < 0) {
            $errors[] = 'Stock must be a non-negative integer.';
        }

        $threshold = filter_var($formData['alert_threshold'], FILTER_VALIDATE_INT);
        if ($threshold === false || $threshold < 0) {
            $errors[] = 'Alert threshold must be a non-negative integer.';
        }

        $categoryId = filter_var($formData['category_id'], FILTER_VALIDATE_INT);
        $validCategoryIds = array_column($categories, 'id');

        if ($categoryId === false || !in_array($categoryId, $validCategoryIds)) {
            $errors[] = 'Please choose a valid category.';
        }

        if (empty($errors)) {
            try {
                if ($action === 'add') {
                    addPlant(
                        $pdo,
                        $formData['name'],
                        (float) $formData['selling_price'],
                        $stock,
                        $threshold,
                        $categoryId
                    );

                    $_SESSION['flash'] = 'Plant added successfully.';
                } else {
                    updatePlant(
                        $pdo,
                        $id,
                        $formData['name'],
                        (float) $formData['selling_price'],
                        $stock,
                        $threshold,
                        $categoryId
                    );

                    $_SESSION['flash'] = 'Plant updated successfully.';
                }

                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Database error. Please check your information.';
            }
        }
    }
}

// Load a plant when the edit link is clicked
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($editId === false || $editId <= 0) {
        $editId = null;
        $errors[] = 'Invalid plant ID.';
    } else {
        $plantToEdit = getPlantById($pdo, $editId);

        if (!$plantToEdit) {
            $editId = null;
            $errors[] = 'Plant not found.';
        } else {
            $formData = [
                'name' => $plantToEdit['name'],
                'selling_price' => $plantToEdit['selling_price'],
                'stock_level' => $plantToEdit['stock_level'],
                'alert_threshold' => $plantToEdit['alert_threshold'],
                'category_id' => $plantToEdit['category_id']
            ];
        }
    }
}

// Search and category filter
$search = trim($_GET['search'] ?? '');
$categoryFilter = $_GET['category'] ?? '';

$categoryId = null;

if ($categoryFilter !== '' && $categoryFilter !== 'all') {
    $validatedCategory = filter_var($categoryFilter, FILTER_VALIDATE_INT);

    if ($validatedCategory !== false &&
        in_array($validatedCategory, array_column($categories, 'id'))) {
        $categoryId = $validatedCategory;
    }
}

$plants = getAllPlants($pdo, $categoryId, $search);

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FloraDesk Admin</title>
   <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-50 text-gray-800">

    <main class="mx-auto max-w-6xl p-6">

        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-green-900">FloraDesk Admin</h1>
                <p class="mt-1 text-gray-500">Plant inventory management</p>
            </div>

            <a href="index.php#plant-form"
               class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white">
                + Add plant
            </a>
        </header>

        <?php if ($flash): ?>
            <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
                <?= e($flash) ?>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="mb-5 rounded-lg bg-red-100 p-4 text-red-800">
                <ul class="list-inside list-disc">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- ADD / EDIT FORM -->
        <section id="plant-form" class="mb-10 rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-xl font-bold">
                <?= $editId ? 'Edit plant' : 'Add a new plant' ?>
            </h2>

            <form method="POST"
                  action="<?= $editId ? 'index.php?edit=' . e($editId) : 'index.php' ?>"
                  class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <input type="hidden" name="action"
                       value="<?= $editId ? 'update' : 'add' ?>">

                <?php if ($editId): ?>
                    <input type="hidden" name="id" value="<?= e($editId) ?>">
                <?php endif; ?>

                <div>
                    <label class="mb-1 block font-medium" for="name">Plant name</label>
                    <input class="w-full rounded-lg border p-3"
                           id="name" name="name" maxlength="50" required
                           value="<?= e($formData['name']) ?>">
                </div>

                <div>
                    <label class="mb-1 block font-medium" for="selling_price">Selling price (DH)</label>
                    <input class="w-full rounded-lg border p-3"
                           id="selling_price" name="selling_price"
                           type="number" min="0.01" step="0.01" required
                           value="<?= e($formData['selling_price']) ?>">
                </div>

                <div>
                    <label class="mb-1 block font-medium" for="stock_level">Stock quantity</label>
                    <input class="w-full rounded-lg border p-3"
                           id="stock_level" name="stock_level"
                           type="number" min="0" step="1" required
                           value="<?= e($formData['stock_level']) ?>">
                </div>

                <div>
                    <label class="mb-1 block font-medium" for="alert_threshold">Alert threshold</label>
                    <input class="w-full rounded-lg border p-3"
                           id="alert_threshold" name="alert_threshold"
                           type="number" min="0" step="1" required
                           value="<?= e($formData['alert_threshold']) ?>">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1 block font-medium" for="category_id">Category</label>
                    <select class="w-full rounded-lg border bg-white p-3"
                            id="category_id" name="category_id" required>
                        <option value="">Choose a category</option>

                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category['id']) ?>"
                                <?= (string) $formData['category_id'] === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 sm:col-span-2">
                    <button type="submit"
                            class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white">
                        <?= $editId ? 'Save changes' : 'Add plant' ?>
                    </button>

                    <?php if ($editId): ?>
                        <a href="index.php"
                           class="rounded-lg border px-5 py-3">
                            Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <!-- SEARCH AND FILTER -->
        <section class="mb-6 rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-xl font-bold">Search and filter plants</h2>

            <form method="GET" action="index.php"
                  class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <input type="text" name="search"
                       placeholder="Search by plant name..."
                       value="<?= e($search) ?>"
                       class="rounded-lg border p-3">

                <select name="category" class="rounded-lg border bg-white p-3">
                    <option value="all">All categories</option>

                    <?php foreach ($categories as $category): ?>
                        <option value="<?= e($category['id']) ?>"
                            <?= (string) $categoryFilter === (string) $category['id'] ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white">
                        Search
                    </button>

                    <a href="index.php"
                       class="rounded-lg border px-5 py-3">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        <!-- PLANT LIST -->
        <section>
            <h2 class="mb-4 text-xl font-bold">
                Plant inventory (<?= count($plants) ?>)
            </h2>

            <?php if (empty($plants)): ?>
                <p class="rounded-lg bg-white p-6 text-gray-500">
                    No plants found.
                </p>
            <?php else: ?>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    <?php foreach ($plants as $plant): ?>
                        <article class="rounded-xl border bg-white p-5 shadow-sm">

                            <div class="mb-3 flex items-start justify-between gap-2">
                                <h3 class="text-lg font-bold text-green-900">
                                    <?= e($plant['name']) ?>
                                </h3>

                                <?php if ($plant['stock_level'] <= $plant['alert_threshold']): ?>
                                    <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                        Critical stock
                                    </span>
                                <?php endif; ?>
                            </div>

                            <p class="text-sm text-gray-500">
                                <?= e($plant['category']) ?>
                            </p>

                            <p class="mt-3">Price: <?= e($plant['selling_price']) ?> DH</p>
                            <p>Stock: <?= e($plant['stock_level']) ?> units</p>
                            <p>Alert threshold: <?= e($plant['alert_threshold']) ?></p>

                            <div class="mt-5 flex gap-2">
                                <a href="index.php?edit=<?= e($plant['id']) ?>#plant-form"
                                   class="rounded-lg bg-blue-100 px-4 py-2 text-sm font-semibold text-blue-800">
                                    Edit
                                </a>

                                <form method="POST" action="index.php"
                                      onsubmit="return confirm('Are you sure you want to delete this plant?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($plant['id']) ?>">

                                    <button type="submit"
                                            class="rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-800">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </article>
                    <?php endforeach; ?>

                </div>
            <?php endif; ?>
        </section>

    </main>
</body>
</html>