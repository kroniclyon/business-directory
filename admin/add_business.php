<?php
require_once "../includes/functions.php";
checkLogin();

if(isset($_POST['add'])) {
    $name = sanitize($conn, $_POST['name']);
    $category = sanitize($conn, $_POST['category']);
    $desc = sanitize($conn, $_POST['description']);
    $address = sanitize($conn, $_POST['address']);
    $phone = sanitize($conn, $_POST['phone']);
    $email = sanitize($conn, $_POST['email']);
    $website = sanitize($conn, $_POST['website']);

    $image = "";
    if(!empty($_FILES['image']['name'])){
        $image = "uploads/".basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../".$image);
    }

    $stmt = $conn->prepare("INSERT INTO businesses (name, category, description, address, phone, email, website, image) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssss",$name,$category,$desc,$address,$phone,$email,$website,$image);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Business | Business Directory</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<style>
input, textarea { transition: all 0.3s; }
input:focus, textarea:focus { border-color: #6366f1; box-shadow: 0 0 5px #6366f1;}
</style>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="container mx-auto mt-10 max-w-xl">
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h2 class="text-2xl font-bold mb-4 text-indigo-600">Add New Business</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="name" placeholder="Business Name" class="w-full p-2 border rounded" required>
            <input type="text" name="category" placeholder="Category" class="w-full p-2 border rounded">
            <textarea name="description" placeholder="Description" class="w-full p-2 border rounded"></textarea>
            <input type="text" name="address" placeholder="Address" class="w-full p-2 border rounded">
            <input type="text" name="phone" placeholder="Phone" class="w-full p-2 border rounded">
            <input type="email" name="email" placeholder="Email" class="w-full p-2 border rounded">
            <input type="text" name="website" placeholder="Website" class="w-full p-2 border rounded">
            <input type="file" name="image" class="w-full p-2 border rounded">
            <div class="flex justify-between">
                <button name="add" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">Add Business</button>
                <a href="dashboard.php" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
