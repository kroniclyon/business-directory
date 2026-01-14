<?php
require_once "includes/db.php";

$message = "";

if (isset($_POST['send'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $msg = $conn->real_escape_string($_POST['message']);

    if ($name && $email && $subject && $msg) {
        // Insert into a contact_messages table (optional) OR send email
        $sql = "INSERT INTO contact_messages (name, email, subject, message, created_at) 
                VALUES ('$name', '$email', '$subject', '$msg', NOW())";
        if ($conn->query($sql)) {
            $message = "✅ Your message has been sent. We'll get back to you soon!";
        } else {
            $message = "❌ Failed to send message. Try again!";
        }
    } else {
        $message = "❌ Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | Business Directory</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f8fafc; font-family: 'Inter', sans-serif; }
input:focus, textarea:focus { border-color: #6366f1; box-shadow: 0 0 5px #6366f1; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="bg-indigo-600 text-white p-4">
  <div class="container mx-auto flex justify-between">
    <h1 class="font-bold">Contact Us</h1>
    <a href="index.php" class="bg-white text-indigo-600 px-3 py-1 rounded hover:bg-indigo-100">Back to Directory</a>
  </div>
</nav>

<section class="container mx-auto mt-8 px-4">
  <div class="bg-white shadow-md rounded-xl p-6 md:p-10 max-w-2xl mx-auto">
    <?php if($message): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded"><?= $message ?></div>
    <?php endif; ?>
    <form method="POST" class="space-y-4">
        <input type="text" name="name" placeholder="Your Name" class="w-full border p-2 rounded" required>
        <input type="email" name="email" placeholder="Your Email" class="w-full border p-2 rounded" required>
        <input type="text" name="subject" placeholder="Subject" class="w-full border p-2 rounded" required>
        <textarea name="message" placeholder="Your Message" class="w-full border p-2 rounded" rows="5" required></textarea>
        <button type="submit" name="send" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">Send Message</button>
    </form>
  </div>
</section>

<footer class="bg-indigo-700 text-white text-center py-4 mt-12">
  <p>&copy; <?= date('Y') ?> Business Directory — Crafted with ❤️ by Joshua</p>
</footer>

</body>
</html>
