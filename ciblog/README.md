# ciBlog (CodeIgniter 3 Blog Project)

A simple CRUD blog application built with **CodeIgniter 3** and **MySQL** as part of learning CodeIgniter MVC, routing, database joins, form validation, rich-text editing (CKEditor 4), and image uploads.

---

## Tech Stack

- **Backend:** PHP 7.4 (XAMPP) + CodeIgniter 3
- **Database:** MySQL (port `3307`, database name: `ciblog`)
- **Frontend:** Bootstrap 3 (Bootswatch Flatly theme) + custom CSS (`assets/css/style.css`)
- **Rich Text Editor:** CKEditor 4 (`4.22.1/standard`)

---

## Database Setup & Tables

Create a database named `ciblog` in MySQL (configured on port `3307` in `application/config/database.php`) with two tables:

### 1. `categories` Table
Stores post categories.

| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, `AUTO_INCREMENT` |
| `name` | `VARCHAR(255)` | Category name |
| `created_at` | `TIMESTAMP` | Default `CURRENT_TIMESTAMP` |

```sql
CREATE TABLE categories (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

### 2. `posts` Table
Stores blog posts and links each post to a category via `category_id`.

| Column | Type | Notes |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, `AUTO_INCREMENT` |
| `category_id` | `INT(11)` | Links to `categories.id` |
| `title` | `VARCHAR(255)` | Post title |
| `slug` | `VARCHAR(255)` | URL-friendly title (e.g. `post-one`) |
| `body` | `TEXT` | Post content (saved as HTML from CKEditor) |
| `post_image` | `VARCHAR(255)` | Uploaded image filename (or `noimage.jpg`) |
| `created_at` | `TIMESTAMP` | Default `CURRENT_TIMESTAMP` |

```sql
CREATE TABLE posts (
    id INT(11) NOT NULL AUTO_INCREMENT,
    category_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    post_image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);
```

---

## How the `JOIN` Works

Each post only stores a `category_id` (a number like `1` or `2`), not the category name. To display the category name on the blog list (`posts/index`), `Post_model::get_posts()` joins `posts` with `categories`:

```php
$this->db->order_by('posts.id', 'DESC');
$this->db->join('categories', 'categories.id = posts.category_id');
$query = $this->db->get('posts');
```

- **`categories.id = posts.category_id`** matches each post's `category_id` to its row in `categories`.
- **`posts.id`** is specified in `order_by` instead of just `id` because both tables have an `id` column (avoiding an ambiguous column error).
- In the view (`application/views/posts/index.php`), `$post['name']` prints the joined category name.

---

## Routes & Project Flow

Configured in `application/config/routes.php`:

| URL | Controller / Method | Purpose |
| :--- | :--- | :--- |
| `/` | `Pages::view('home')` | Home page |
| `/about` | `Pages::view('about')` | About page |
| `/posts` | `Posts::index` | List all posts (ordered newest first, with category name & thumbnail) |
| `/posts/create` | `Posts::create` | Show create form, validate input, upload image, and insert post |
| `/posts/<slug>` | `Posts::view($slug)` | View a single post |
| `/posts/edit/<slug>` | `Posts::edit($slug)` | Load post into the edit form |
| `/posts/update` | `Posts::update` | Save edited post |
| `/posts/delete/<id>` | `Posts::delete($id)` | Delete a post |

*(Specific routes like `posts/create` and `posts/update` are placed **above** `posts/(:any)` in `routes.php` so CodeIgniter doesn't treat `create` or `update` as a post slug.)*

---

## Key Notes & Things Learned

1. **Autoloading (`application/config/autoload.php`)**
   - Libraries: `form_validation`
   - Helpers: `url` (`base_url()`, `site_url()`, `redirect()`), `form` (`form_open()`, `form_open_multipart()`, `validation_errors()`), `text` (`word_limiter()`)
   - Model: `post_model`

2. **Clean URLs (`.htaccess`)**
   - Uses `mod_rewrite` to route requests through `index.php` while excluding static folders like `assets/`, `images/`, `css/`, `js/`, `uploads/`.
   - `index_page` in `application/config/config.php` is set to `''`.

3. **URL Slugs**
   - Generated automatically from the title using `url_title($this->input->post('title'), '-', TRUE)` so URLs look like `/posts/my-first-post`.

4. **CKEditor 4 & HTML in `body`**
   - `#editor1` in `create.php` and `edit.php` is converted into a rich-text editor by `CKEDITOR.replace('editor1')` in `application/views/templates/footer.php`.
   - CKEditor saves formatted text as HTML (e.g. `<p><strong>Hello</strong></p>`) in `posts.body`, so views can `echo $post['body']` with formatting intact.

5. **Image Upload (`assets/images/posts/`)**
   - The create form uses `form_open_multipart('posts/create')` with `<input type="file" name="userfile">` so file data is sent.
   - CodeIgniter's `upload` library handles validation (`allowed_types`, `max_size`, `max_width`, `max_height`) and moves the file into `./assets/images/posts`.
   - If no image is uploaded (or upload fails), it falls back to `noimage.jpg`.
   - Note: `word_limiter($post['body'], 60)` is used on the posts list page to show a short excerpt.
