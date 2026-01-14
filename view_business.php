<?php
require_once "includes/db.php";

if (!isset($_GET['id'])) { header("Location: directory.php"); exit(); }
$id = intval($_GET['id']);

// Fetch business
$stmt = $conn->prepare("SELECT * FROM businesses WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$business = $stmt->get_result()->fetch_assoc();
if (!$business) { die("<h2 class='text-center mt-10 text-red-600'>Business not found</h2>"); }

// Handle new review
if (isset($_POST['review'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $rating = intval($_POST['rating']);
    $comment = $conn->real_escape_string($_POST['comment']);

    if ($name && $rating && $comment) {
        $conn->query("INSERT INTO reviews (business_id, user_name, rating, comment) VALUES ($id, '$name', $rating, '$comment')");
    }
}

// Fetch reviews + average rating
$reviews = $conn->query("SELECT * FROM reviews WHERE business_id=$id ORDER BY created_at DESC");
$avgRes = $conn->query("SELECT AVG(rating) as avg FROM reviews WHERE business_id=$id");
$avgRow = $avgRes->fetch_assoc();
$avgRating = $avgRow['avg'] !== null ? round($avgRow['avg'], 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($business['name']) ?> | Business Directory</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
body { background: #f8fafc; font-family: 'Inter', sans-serif; }
.card { animation: fadeIn .6s ease; }
@keyframes fadeIn { from {opacity:0; transform:translateY(10px);} to {opacity:1; transform:translateY(0);} }
.star { color: #fbbf24; } /* yellow-400 */
</style>
</head>
<body>
<nav class="bg-indigo-600 text-white p-4">
  <div class="container mx-auto flex justify-between">
    <h1 class="font-bold">Business Profile</h1>
    <a href="index.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100">Back</a>
  </div>
</nav>

<section class="container mx-auto mt-8 px-4">
  <div class="bg-white shadow rounded-xl p-6 md:p-10">
    <?php if($business['image']): ?>
      <img src="<?= htmlspecialchars($business['image']) ?>" class="w-full h-72 object-cover rounded mb-4">
    <?php endif; ?>

    <h2 class="text-3xl font-bold text-indigo-700"><?= htmlspecialchars($business['name']) ?></h2>
    <p class="text-gray-500"><?= htmlspecialchars($business['category']) ?></p>
    
    <?php if($avgRating > 0): ?>
      <div class="flex items-center mt-2 text-yellow-500">
        <?= str_repeat("⭐", floor($avgRating)) ?>
        <span class="text-sm text-gray-600 ml-2">(<?= $avgRating ?> / 5)</span>
      </div>
    <?php endif; ?>

    <p class="text-gray-700 mt-4 leading-relaxed"><?= nl2br(htmlspecialchars($business['description'])) ?></p>

    <div class="mt-6 text-sm text-gray-600">
      <p><b>Address:</b> <?= htmlspecialchars($business['address']) ?></p>
      <p><b>Phone:</b> <?= htmlspecialchars($business['phone']) ?></p>
      <p><b>Email:</b> <a href="mailto:<?= htmlspecialchars($business['email']) ?>" class="text-indigo-600 hover:underline"><?= htmlspecialchars($business['email']) ?></a></p>
      <p><b>Website:</b> 
        <a href="<?= htmlspecialchars($business['website']) ?>" target="_blank" class="text-indigo-600 hover:underline">
          <?= htmlspecialchars($business['website']) ?>
        </a>
      </p>
    </div>
  </div>

  <!-- Reviews -->
  <div class="mt-10 bg-white rounded-xl shadow p-6">
    <h3 class="text-xl font-semibold mb-4 text-indigo-700">User Reviews</h3>

    <?php if ($reviews->num_rows > 0): ?>
      <?php while($rev = $reviews->fetch_assoc()): ?>
        <div class="border-b py-3">
          <div class="flex justify-between">
            <strong><?= htmlspecialchars($rev['user_name']) ?></strong>
            <span class="text-yellow-500"><?= str_repeat("⭐", $rev['rating']) ?></span>
          </div>
          <p class="text-gray-600 mt-1"><?= htmlspecialchars($rev['comment']) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-gray-500">No reviews yet. Be the first to write one!</p>
    <?php endif; ?>
  </div>

  <!-- Submit Review -->
  <div class="mt-10 bg-white rounded-xl shadow p-6">
    <h3 class="text-lg font-semibold text-indigo-700 mb-3">Submit a Review</h3>
    <form method="POST" class="space-y-3">
      <input type="text" name="name" placeholder="Your Name" class="w-full border p-2 rounded" required>
      <select name="rating" class="w-full border p-2 rounded" required>
        <option value="">Select Rating</option>
        <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
        <option value="4">⭐⭐⭐⭐ (Good)</option>
        <option value="3">⭐⭐⭐ (Average)</option>
        <option value="2">⭐⭐ (Poor)</option>
        <option value="1">⭐ (Bad)</option>
      </select>
      <textarea name="comment" placeholder="Write your review..." class="w-full border p-2 rounded" required></textarea>
      <button name="review" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Submit</button>
    </form>
  </div>
</section>

<footer class="bg-indigo-700 text-white text-center py-4 mt-12">
  <p>&copy; <?= date('Y') ?> Business Directory — Crafted with ❤️ by Joshua</p>
</footer>
</body>
</html>
