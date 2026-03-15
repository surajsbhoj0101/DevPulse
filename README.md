# DevPulse

DevPulse is a college learning project built to practice PHP by creating a simple discussion forum. It was made as part of learning core web development concepts like authentication, database integration, sessions, and basic CRUD flows.

## Features
- **Categories & Threads:** Organized discussion boards with real-time thread counts.
- **Thread Upvotes:** Users can upvote and sort threads by popularity.
- **Relative Timestamps:** Human-readable timestamps ("2h ago", "just now").
- **Smart Authentication:** Session-based login/signup with dynamic HTTP_REFERER redirection (keeps you on the same page after authenticating).
- **Toast Notifications:** Global, non-intrusive toast notifications for user interactions.
- **Security:** CSRF-style routing redirects, password hashing, and basic SQL injection protection via `mysqli_real_escape_string`.

## Setup

1. **Database Configuration**
   The application requires MySQL. It automatically creates the `iDiscuss` database, the necessary tables (`ca`, `users`, `Threads`, `commments`, `thread_upvotes`), and seeds initial category data on its first run.
   
   Ensure you have a MySQL user `formuser` with password `formpass`. (Configured in `partials/_dbconnect.php`).

2. **Run Locally**
   Start the PHP built-in server from the root directory:
   ```bash
   php -S localhost:8000
   ```
   Then navigate to `http://localhost:8000` in your browser.

## Tech Stack
- **Frontend:** HTML5, modern CSS (Custom Properties, Grid, Flexbox), Vanilla JavaScript
- **Backend:** PHP 8+
- **Database:** MySQL / MariaDB
