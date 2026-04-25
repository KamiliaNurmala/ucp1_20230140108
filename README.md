## Pertemuan 8: Relasi Database, Category CRUD & Gate Authorization — UCP1

### 1. Perbaikan Relasi Database
Migration untuk memperbaiki relasi Category-Product yang salah (sebelumnya Category memiliki product_id, diubah menjadi Product memiliki category_id).

**Struktur yang benar:**
- **Category**: id, name (unique), timestamps
- **Product**: id, user_id, **category_id**, name, quantity, price, timestamps

File Migration: `database/migrations/2026_04_25_000001_fix_category_product_relationship.php`

### 2. Category CRUD
Implementasi CRUD Category dengan menampilkan nama category dan total product.

#### Category List
![Category List](public/images/category-list.png)

#### Add Category Form
![Add Category](public/images/category-create.png)

#### Edit Category Form
![Edit Category](public/images/category-edit.png)

**Success message setelah update:**
![Success Edit Category](public/images/category-update-success.png)

### 3. Relasi Product ke Category
Form Add Product sekarang memiliki dropdown untuk memilih Kategori.

![Product with Category](public/images/product-with-category.png)

### 4. Gate Authorization untuk Category
Gate `manage-category` hanya mengizinkan role `admin` untuk mengakses menu dan fitur Category.

#### Admin melihat menu Category di navigasi
![Admin Navigation](public/images/admin-nav.png)

#### User biasa tidak melihat menu Category
![User Navigation](public/images/user-nav.png)