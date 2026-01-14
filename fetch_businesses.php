<?php
require_once "includes/db.php";

$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$filter = isset($_POST['category']) ? trim($_POST['category']) : '';

$sql = "SELECT * FROM businesses WHERE 1=1";

if ($search !== '') {
    $safeSearch = $conn->real_escape_string($search);
    $sql .= " AND (name LIKE '%$safeSearch%' OR category LIKE '%$safeSearch%' OR description LIKE '%$safeSearch%')";
}

if ($filter !== '' && $filter !== 'all') {
    $safeFilter = $conn->real_escape_string($filter);
    $sql .= " AND category='$safeFilter'";
}

$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()): ?>
    <div class="card bg-white rounded-lg shadow fade-in">
        <?php if ($row['image']): ?>
        <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="w-full h-48 object-cover rounded-t-lg">
        <?php else: ?>
        <div class="w-full h-48 bg-indigo-100 flex items-center justify-center text-indigo-500 font-bold text-xl rounded-t-lg">No Image</div>
        <?php endif; ?>
        <div class="p-4">
            <h3 class="text-lg font-semibold text-indigo-700"><?= htmlspecialchars($row['name']) ?></h3>
            <p class="text-sm text-gray-500"><?= htmlspecialchars($row['category']) ?></p>
            <p class="text-gray-600 text-sm mt-2"><?= substr(htmlspecialchars($row['description']), 0, 100) ?>...</p>
            <div class="mt-4 flex justify-between text-sm text-gray-500">
                <span><?= htmlspecialchars($row['address']) ?></span>
                <a href="view_business.php?id=<?= $row['id'] ?>" class="text-indigo-600 hover:underline">View</a>
            </div>
        </div>
    </div>
<?php
    endwhile;
else: ?>
  <div class="text-center text-gray-500 col-span-3">
    <h3 class="text-xl font-semibold mb-1">No businesses found 😕</h3>
    <p>Try changing your search or category.</p>
  </div>
<?php endif; ?>
