# 🌐 Business Directory

A **fully responsive, professional business directory web application** built with PHP, MySQL, Tailwind CSS, and Bootstrap.  
This project allows users to browse, search, filter, and view businesses, while admins can manage businesses from a secure dashboard. It also includes a contact form and business submission functionality.

---

## 🚀 Features

### Public Features
- **Business Listings:** Browse all businesses in a clean, card-style layout.  
- **Search & Filter:** Real-time AJAX search and category filter without page reload.  
- **Business Details:** View full business profile with contact info, website, and image.  
- **Submit Business:** Users can submit new businesses via a secure form.  
- **Contact Form:** Send messages to the site admin.  
- **Responsive Design:** Works beautifully on desktop, tablet, and mobile devices.  
- **Animations & Styling:** Hover effects, rounded cards, focus rings, and smooth transitions for a modern look.

### Admin Features
- **Secure Login:** Admin panel protected with session-based authentication.  
- **Dashboard:** View, edit, and delete businesses.  
- **Manage Businesses:** Add, update, or remove business listings easily.  
- **Logout:** Safe session termination for admin security.  

### Optional Features
- **Reviews & Ratings:** Users can submit reviews and ratings for businesses.  
- **Pagination:** Handles large numbers of business listings elegantly.  

---

## 🛠️ Technologies Used

- **Backend:** PHP 8+  
- **Database:** MySQL  
- **Frontend:** Tailwind CSS, Bootstrap  
- **JavaScript:** jQuery (for AJAX search)  
- **Deployment Ready:** Can be hosted on any PHP/MySQL-compatible server  

---

## 📂 Project Structure

business-directory/
├── admin/
│ ├── dashboard.php
│ ├── login.php
│ ├── logout.php
│ └── edit_business.php
├── includes/
│ ├── header.php
│ ├── footer.php
│ └── functions.php
├── uploads/ # Folder for uploaded images
├── index.php # Public business directory page
├── view_business.php # Full business profile
├── submit_business.php# Business submission form
├── contact.php # Contact form page
├── fetch_businesses.php # AJAX handler for live search
├── db.php # Database connection
└── README.md


---

## ⚡ Installation

1. Clone the repository:
```bash
git clone https://github.com/yourusername/business-directory.git

Import the database:

Create a MySQL database named business_directory.

Import the provided SQL tables: admins, businesses, reviews (optional), contact_messages.

Update db.php with your database credentials:

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_directory";

$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}
?>


Start your local server (e.g., XAMPP, Laragon, MAMP) and navigate to:

http://localhost/business-directory/index.php


🎨 Styling & Design

Modern, consistent UI using Tailwind + Bootstrap.

Responsive layouts with grid systems.

Hover effects, shadows, and transitions for cards and buttons.

Header & footer templates for consistent navigation across pages.

Focus effects on forms for accessibility and better UX.

🧩 Usage

Public Users:

Browse businesses from the homepage.

Filter by category or search for keywords.

View full business details by clicking "View".

Submit new businesses or send messages through the contact form.

Admin Users:

Login via /admin/login.php.

Add, edit, or delete business listings from the dashboard.

Logout securely using the logout button.


✅ Future Enhancements

User registration/login system for non-admin users.

Advanced filtering (by location, rating, etc.).

Email notifications for new submissions or contact messages.

Better security with prepared statements and password hashing.


👨‍💻 Author

Joshua L. – Passionate full-stack developer

GitHub

LinkedIn

📄 License

This project is licensed under the MIT License.