# Full-Stack Notes API Project

A lightweight, cross-platform notes management system featuring a centralized RESTful API. This project demonstrates user authentication (registration/login) and CRUD operations for personal notes.

## 🚀 Features
- **Centralized PHP API**: Handles data processing and security (password hashing).
- **Relational Database**: Uses MySQL to manage Users and Notes with foreign key relationships.
- **Web Client**: A responsive, modern HTML/JS interface with persistent sessions via `sessionStorage`.
- **CLI Client**: A Python-based command-line tool for managing notes via terminal.
- **CORS Support**: Pre-configured to allow cross-origin requests from local development environments.

---

## 🛠️ Project Structure
- `api.php`: The main entry point for all REST requests.
- `db.php`: Database connection configuration using PDO.
- `db.sql`: Schema definitions for the MySQL database.
- `client1.html`: The web-based frontend application.
- `client2.py`: The Python terminal-based client.

---

## ⚙️ Setup Instructions

### 1. Database Configuration
1. Open your MySQL management tool (e.g., phpMyAdmin).
2. Create a database named `adet` (or as specified in your `db.php`).
3. Import the SQL structure from `db.sql`. 
   *Note: Ensure table names in `api.php` match the SQL file (e.g., `User` vs `users`).*
4. Update `db.php` with your database credentials (`host`, `db`, `user`, `pass`).

### 2. Backend Deployment
1. Move the PHP files (`api.php`, `db.php`) to your local server directory (e.g., `C:/xampp/htdocs/your-folder/`).
2. Ensure your local server is running (Apache & MySQL).
3. Verify access via `http://localhost/your-folder/api.php`.

### 3. Running the Clients

#### Web Client:
- Open `client1.html` in any modern web browser.
- Ensure the `BASE` constant in the script section matches your local server URL.

#### Python Client:
- Ensure you have the `requests` library installed: `pip install requests`.
- Update the `BASE_URL` in `client2.py` to match your local server.
- Run the script: `python client2.py`.

---

## 📡 API Endpoints

| Action | Method | Required Fields | Description |
| :--- | :--- | :--- | :--- |
| `register` | POST | `name`, `email`, `password` | Creates a new user account. |
| `login` | POST | `email`, `password` | Authenticates user and returns a `user_id`. |
| `add_note` | POST | `user_id`, `title`, `content` | Saves a new note to the database. |
| `get_notes` | GET | `user_id` (Query Param) | Retrieves all notes for a specific user. |

---

## 🔒 Security Features
- **Password Hashing**: Uses `password_hash()` and `password_verify()` for secure storage.
- **Prepared Statements**: Uses PDO prepared statements to prevent SQL Injection.
- **CORS Handling**: Includes preflight `OPTIONS` request handling for secure cross-origin communication.