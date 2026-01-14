<?php
require_once "includes/header.php";

$message = "";
if(isset($_POST['submit'])){
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $email = $conn->real_escape_string($_POST['email']);
    $website = $conn->real_escape_string($_POST['website']);
    $imagePath = '';

    if(isset($_FILES['image']) && $_FILES['image']['error']==0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imagePath = 'uploads/'.uniqid().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    }

    $sql = "INSERT INTO businesses (name, category, description, address, phone, email, website, image, created_at) VALUES ('$name','$category','$description','$address','$phone','$email','$website','$imagePath', NOW())";
    $message = $conn->query($sql) ? "✅ Your business has been submitted!" : "❌ Submission failed!";
}
?>

<div class="container mx-auto mt-10 px-4">
  <div class="max-w-2xl bg-white shadow-lg rounded-xl p-8 md:p-12 mx-auto">
    <h2 class="text-3xl font-bold text-indigo-700 mb-6">Submit Your Business</h2>
    <?php if($message): ?>
      <div class="mb-4 p-3 <?= strpos($message,'✅')!==false?'bg-green-100 text-green-800':'bg-red-100 text-red-800' ?> rounded"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="space-y-4">
      <input type="text" name="name" placeholder="Business Name" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
      <input type="text" name="category" placeholder="Category" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
      <textarea name="description" placeholder="Description" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500" rows="4" required></textarea>
      <input type="text" name="address" placeholder="Address" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
      <input type="text" name="phone" placeholder="Phone" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500">
      <input type="email" name="email" placeholder="Email" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500">
      <input type="url" name="website" placeholder="Website URL" class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500">
      <input type="file" name="image" class="w-full border p-3 rounded-lg">
      <button type="submit" name="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">Submit Business</button>
    </form>
  </div>
</div>

<?php require_once "includes/footer.php"; ?>
