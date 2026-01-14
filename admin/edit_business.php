<?php
require_once "../includes/functions.php";
checkLogin();

// Fetch business data
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}
$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM businesses WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div style='text-align:center;margin-top:50px;color:red;'>Business not found.</div>";
    exit();
}

$business = $result->fetch_assoc();

// Update process
if (isset($_POST['update'])) {
    $name = sanitize($conn, $_POST['name']);
    $category = sanitize($conn, $_POST['category']);
    $desc = sanitize($conn, $_POST['description']);
    $address = sanitize($conn, $_POST['address']);
    $phone = sanitize($conn, $_POST['phone']);
    $email = sanitize($conn, $_POST['email']);
    $website = sanitize($conn, $_POST['website']);
    
    $image = $business['image']; // keep old image by default
    if (!empty($_FILES['image']['name'])) {
        $image = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../" . $image);
    }

    $update = $conn->prepare("UPDATE businesses SET name=?, category=?, description=?, address=?, phone=?, email=?, website=?, image=? WHERE id=?");
    $update->bind_param("ssssssssi", $name, $category, $desc, $address, $phone, $email, $website, $image, $id);
    $update->execute();

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Business | Business Directory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
body { background-color: #f9fafb; }
input, textarea { transition: all 0.3s ease; }
input:focus, textarea:focus { border-color: #6366f1; box-shadow: 0 0 5px #6366f1; }
.card { animation: fadeIn .6s ease; }
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body class="font-sans">
<div class="container mx-auto mt-10 max-w-xl">
  <div class="bg-white p-6 rounded-xl shadow-lg card">
    <h2 class="text-2xl font-bold mb-4 text-indigo-600 flex justify-between items-center">
      Edit Business
      <a href="dashboard.php" class="text-sm text-gray-500 hover:text-indigo-600">← Back</a>
    </h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="block text-gray-700 mb-1">Business Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($business['name']) ?>" class="w-full p-2 border rounded" required>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Category</label>
        <input type="text" name="category" value="<?= htmlspecialchars($business['category']) ?>" class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Description</label>
        <textarea name="description" class="w-full p-2 border rounded"><?= htmlspecialchars($business['description']) ?></textarea>
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($business['address']) ?>" class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($business['phone']) ?>" class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($business['email']) ?>" class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Website</label>
        <input type="text" name="website" value="<?= htmlspecialchars($business['website']) ?>" class="w-full p-2 border rounded">
      </div>
      <div>
        <label class="block text-gray-700 mb-1">Current Image</label><br>
        <?php if ($business['image']): ?>
          <img src="../<?= $business['image'] ?>" class="rounded w-32 h-24 object-cover mb-2 border">
        <?php else: ?>
          <p class="text-gray-400">No image uploaded</p>
        <?php endif; ?>
        <input type="file" name="image" class="w-full p-2 border rounded">
      </div>

      <div class="flex justify-between items-center mt-4">
        <button name="update" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Update</button>
        <a href="dashboard.php" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400 transition">Cancel</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
