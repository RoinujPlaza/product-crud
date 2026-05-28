# Tangub Market — Product Manager

A simple PHP + MySQL CRUD app for managing marketplace products.

---

## Project Structure

```
SIMPLE-CRUD/
├── index.php          # Router — handles all incoming requests
├── products.php       # API logic (GET, POST, PUT, DELETE)
├── db.php             # PDO database connection
└── assets/
    ├── index.php      # HTML frontend template
    ├── app.js         # JavaScript frontend logic
    └── styles.css     # CSS stylesheet
```

---

## API Reference

**Base URL:** `http://localhost/SIMPLE-CRUD/api`

All responses return JSON with the shape:
```json
{ "success": true/false, "data": ..., "message": "..." }
```

---

### GET /api/products
Returns all products.

**Optional query params:**
| Param      | Description                          |
|------------|--------------------------------------|
| `search`   | Filter by name (partial match)       |
| `category` | Filter by exact category name        |
| `id`       | Get a single product by ID           |

**Examples:**
```
GET /api/products
GET /api/products?search=rice
GET /api/products?category=Vegetables
GET /api/products?id=3
```

**Response (list):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Organic Rice",
      "category": "Grains",
      "price": "120.00",
      "stock": 50
    }
  ],
  "count": 1
}
```

---

### POST /api/products
Creates a new product.

**Request body (JSON):**
```json
{
  "name": "Organic Rice",
  "category": "Grains",
  "price": 120.00,
  "stock": 50
}
```

**Required fields:** `name`, `price`, `stock`

**Response:** `201 Created`
```json
{
  "success": true,
  "message": "Product created successfully",
  "data": { "id": 5, "name": "Organic Rice", ... }
}
```

---

### PUT /api/products?id=N
Updates an existing product.

**URL param:** `id` (required)

**Request body (JSON):**
```json
{
  "name": "Updated Name",
  "category": "Grains",
  "price": 135.00,
  "stock": 40
}
```

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Product updated successfully",
  "data": { "id": 5, "name": "Updated Name", ... }
}
```

---

### DELETE /api/products?id=N
Deletes a product by ID.

**URL param:** `id` (required)

**Response:** `200 OK`
```json
{
  "success": true,
  "message": "Product deleted successfully"
}
```

---

## Testing with Postman

### 1. Set up a Collection

1. Open Postman → click **New Collection** → name it `Tangub Market API`
2. Add a **Collection Variable**: key = `base_url`, value = `http://localhost/SIMPLE-CRUD/api`
   - This way all your requests use `{{base_url}}` instead of typing the full URL every time

---

### 2. Get All Products
- **Method:** `GET`
- **URL:** `{{base_url}}/products`
- Hit **Send** — you should see your products list

**With filters:**
- `{{base_url}}/products?search=rice`
- `{{base_url}}/products?category=Vegetables`

---

### 3. Get Single Product
- **Method:** `GET`
- **URL:** `{{base_url}}/products?id=1`

---

### 4. Create a Product
- **Method:** `POST`
- **URL:** `{{base_url}}/products`
- Go to **Body** tab → select **raw** → choose **JSON** from the dropdown
- Paste:
```json
{
  "name": "Fresh Tomatoes",
  "category": "Vegetables",
  "price": 35.00,
  "stock": 100
}
```
- Hit **Send** — expect `201 Created`

---

### 5. Update a Product
- **Method:** `PUT`
- **URL:** `{{base_url}}/products?id=1`
- **Body → raw → JSON:**
```json
{
  "name": "Fresh Tomatoes (Premium)",
  "category": "Vegetables",
  "price": 45.00,
  "stock": 80
}
```

---

### 6. Delete a Product
- **Method:** `DELETE`
- **URL:** `{{base_url}}/products?id=1`
- No body needed

## Database Setup

```sql
CREATE DATABASE marketplace;
USE marketplace;

CREATE TABLE products (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  seller_id   INT NOT NULL DEFAULT 1,
  name        VARCHAR(255) NOT NULL,
  description TEXT,
  price       DECIMAL(10,2) NOT NULL,
  stock       INT NOT NULL DEFAULT 0,
  sold_count  INT NOT NULL DEFAULT 0,
  category    VARCHAR(100),
  image       VARCHAR(500),
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
);
```
