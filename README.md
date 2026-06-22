# CanvasArt - Digital Art Gallery

A complete digital art gallery website that allows artists to showcase their artwork online with a secure admin panel. Built with PHP, MySQL, HTML, CSS, and JavaScript.



---

## Features

### Frontend (Visitor Side)

- Homepage with hero section and featured artworks
- Browse all artworks with category filters
- Artwork detail pages with full information
- About page with gallery mission and vision
- Contact form with database storage
- Fully responsive (desktop, tablet, mobile)
  <img width="625" height="304" alt="image" src="https://github.com/user-attachments/assets/b1e43d9f-f644-40af-a851-c9090122ff6e" />
  <img width="597" height="276" alt="image" src="https://github.com/user-attachments/assets/4e8819fe-1138-4254-bc06-c2a33da82e5e" />



### Admin Panel

- Secure login with password hashing (bcrypt)
- Dashboard with statistics overview
- Add new artworks with image upload
- Edit and update existing artwork details
- Delete artworks with confirmation

---

## Tech Stack

- PHP 8.2 (Server-side programming)
- MySQL (Database management)
- HTML5 (Web structure)
- CSS3 (Styling and responsive design)
- JavaScript (Interactive elements)
- XAMPP (Local development server)
- phpMyAdmin (Database management)

---

## Database Structure

### admin_users Table

- id (Primary Key)
- username (Admin username)
- password (Hashed password using bcrypt)
- email (Admin email)
- created_at (Account creation date)

### artworks Table

- id (Primary Key)
- title (Artwork title)
- artist_name (Artist name)
- category_id (Foreign Key)
- description (Artwork description)
- medium (Oil, Watercolor, Digital, etc.)
- dimensions (Size of artwork)
- year_created (Year artwork was made)
- price (Price in dollars)
- image (Image filename)
- is_featured (Featured on homepage)
- status (Active or Inactive)
- created_at (Date added)

### categories Table

- id (Primary Key)
- name (Category name)
- slug (URL-friendly name)
- description (Category description)

---

## Project Structure

- admin/
  - assets/
  - css/admin.css
  - includes/
    - auth.php
    - sidebar.php
  - login.php
  - logout.php
  - dashboard.php
  - artworks.php
  - add_artwork.php
  - edit_artwork.php
  - delete_artwork.php

- assets/
  - css/style.css
  - js/main.js
  - images/

- includes/
  - db.php
  - functions.php
  - footer.php

- uploads/

- database/
  - canvasart.sql

- index.php

- gallery.php

- artwork.php

- about.php

- contact.php

- README.txt

---

## Quick Start

Clone the repository:
```bash
git clone https://github.com/amitanathirse-wq/digital-art-gallery.git
