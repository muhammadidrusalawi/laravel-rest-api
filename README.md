# Laravel REST API

A simple API to manage products and orders, built for backend internship testing. Demonstrates authentication, authorization, and feature testing.

## Installation

Clone this repository
```bash
  git clone https://github.com/muhammadidrusalawi/laravel-rest-api.git
  cd laravel-rest-api
```

Install dependencies
```bash
  composer install
```

Copy file environment
```bash
  cp .env.example .env
```

Set database configuration in .env file
```bash
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel_api
DB_USERNAME=YOUR_DB_USERNAME
DB_PASSWORD=YOUR_DB_PASSWORD
```

Generate application key
```bash
  php artisan key:generate
```

Run migrations
```bash
  php artisan migrate
```

Run seeders
```bash
  php artisan db:seed
```

Run server
```bash
  php artisan serve
```

## Authentication
Login & Generate Token

Request Body
```json
{
  "email": "admin@example.com",
  "password": "12345678"
}
```

Response
```json
{
    "message": "Login successful",
    "data": {
        "user": {
            "id": "uuid",
            "name": "Admin Account",
            "email": "admin@example.com",
            "role": "admin"
        },
        "access_token": "sanctum token"
    }
}
```

## Authorization
Use the token for protected endpoints

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
```

## API Reference

### Authentication

#### Login (Generate Token)

```http
  POST /api/login
```
Request Body

| Field      | Type     | Description                 |
|:-----------| :------- |:----------------------------|
| `email`    | `string` | **Required**. User email    |
| `password` | `string` | **Required**. User password |

Response 200 OK
```json
{
    "message": "Login successful",
    "data": {
        "user": {
            "id": "uuid",
            "name": "Admin Account",
            "email": "admin@example.com",
            "role": "admin"
        },
        "access_token": "sanctum token"
    }
}
```

#### Logout (Revoke Token)

```http
  POST /api/logout
```

| Header        | Value  | Description                    |
|:--------------|:-------| :----------------------------- |
| Authorization | Bearer {token}       | **Required**|

Response 200 OK
```json
{
    "message": "Logout successful"
}
```

### Product

#### Get ALl Product (Public)

```http
  GET /api/products
```

Response 200 OK
```json
{
    "message": "Products has been successfully retrieved",
    "data": [
        {
            "id": "b0e2f200-2432-4406-9a76-9938194d49fa",
            "name": "Macbook Pro 16",
            "description": "Laptop Apple M2 Pro, RAM 32GB",
            "price": "45999000.50",
            "status": "active",
            "created_at": "2026-01-21T00:01:23.000000Z",
            "updated_at": "2026-01-21T00:01:23.000000Z"
        },
        {
            "id": "cf640824-3648-45fb-88c0-39af014af8fb",
            "name": "Mechanical Keyboard",
            "description": "Keyboard mechanical switch blue",
            "price": "1250000.00",
            "status": "active",
            "created_at": "2026-01-21T00:01:23.000000Z",
            "updated_at": "2026-01-21T00:01:23.000000Z"
        },
        {
            "id": "e59489e1-14f1-4a9f-a801-6a41545152ee",
            "name": "Wireless Mouse",
            "description": "Mouse wireless ergonomic",
            "price": "350000.00",
            "status": "active",
            "created_at": "2026-01-21T00:01:23.000000Z",
            "updated_at": "2026-01-21T00:01:23.000000Z"
        },
        {
            "id": "9a39ece6-c3e2-4d15-8605-9e2691074e8a",
            "name": "Monitor 27 Inch",
            "description": "IPS 2K 144Hz",
            "price": "5200000.00",
            "status": "inactive",
            "created_at": "2026-01-21T00:01:23.000000Z",
            "updated_at": "2026-01-21T00:01:23.000000Z"
        }
    ]
}
```
#### Get Product By ID (Public)

```http
  GET /api/products/${id}
```

| Parameter | Type     | Description                       |
| :-------- | :------- | :-------------------------------- |
| `id`      | `string` | **Required**. Id of product to fetch |

Response 200 OK
```json
{
    "message": "Products detail has been successfully retrived",
    "data": {
        "id": "e59489e1-14f1-4a9f-a801-6a41545152ee",
        "name": "Wireless Mouse",
        "description": "Mouse wireless ergonomic",
        "price": "350000.00",
        "status": "active",
        "created_at": "2026-01-21T00:01:23.000000Z",
        "updated_at": "2026-01-21T00:01:23.000000Z"
    }
}
```

#### Create Product (Admin)

```http
  POST /api/products
```

Header

| Header        | Value  | Description                    |
|:--------------|:-------| :----------------------------- |
| Authorization | Bearer {token}       | **Required**|

Request Body

| Field         | Type     | Description                                             |
|:--------------|:---------|:--------------------------------------------------------|
| `name`        | `string` | **Required**. Product name                              |
| `description` | `string` | **nullable**. Product description                       |
| `price`       | `number` | **Required**. Product price                             |
| `status`      | `string` | **Required**. Status (active/inactive)                  |

Response 201 Created
```json
{
    "message": "Products has been successfully created",
    "data": {
        "id": "a9759edb-57b3-4998-9f0c-c06f87e48b36",
        "name": "Asus ROG",
        "description": "Laptop gamming terbaru",
        "price": "16000000.00",
        "status": "active",
        "created_at": "2026-01-21T00:38:46.000000Z",
        "updated_at": "2026-01-21T00:38:46.000000Z"
    }
}
```

#### Update Product (Admin)

```http
  PUT /api/products
```

Header

| Header        | Value  | Description  |
|:--------------|:-------|:-------------|
| Authorization | Bearer {token}       | **Required** |

Parameter

| Parameter | Type     | Description                          |
| :-------- | :------- |:-------------------------------------|
| `id`      | `string` | **Required**. Id of product to update|

Request Body

| Field         | Type     | Description                                             |
|:--------------|:---------|:--------------------------------------------------------|
| `name`        | `string` | **Required**. Product name                              |
| `description` | `string` | **nullable**. Product description                       |
| `price`       | `number` | **Required**. Product price                             |
| `status`      | `string` | **Required**. Status (active/inactive)                  |

Response 200 OK
```json
{
    "message": "Product updated successfully",
    "data": {
        "id": "a9759edb-57b3-4998-9f0c-c06f87e48b36",
        "name": "Asus ROG Updated",
        "description": "Laptop gamming terbaru",
        "price": "17000000.00",
        "status": "active",
        "created_at": "2026-01-21T00:38:46.000000Z",
        "updated_at": "2026-01-21T00:43:20.000000Z"
    }
}
```

#### Delete Product (Admin)

```http
  DELETE /api/products/{id}
```
Header

| Header        | Value  | Description  |
|:--------------|:-------|:-------------|
| Authorization | Bearer {token}       | **Required** |

Parameter

| Parameter | Type     | Description                          |
| :-------- | :------- |:-------------------------------------|
| `id`      | `string` | **Required**. Id of product to delete|

```json
{
    "message": "Product deleted successfully"
}
```

### Order

#### Create Order

```http 
  POST /api/orders
```

Request Body

| Field          | Type   | Description                            |
| -------------- | ------ |----------------------------------------|
| customer_name  | string | **Required**. Customer full name       |
| customer_email | string | **Required**. Customer email           |
| items          | array  | **Required**. List of ordered products |

Items Structure

| Field      | Type    | Required | Description                  |
| ---------- | ------- | -------- |------------------------------|
| product_id | string  | Yes      | **Required**. Product uuid   |
| quantity   | integer | Yes      | **Required**. Qty of product |

Example Request

```json
{
  "customer_name": "Alexander Asep",
  "customer_email": "alex@example.com",
  "items": [
    {
      "product_id": "uuid-product-1",
      "quantity": 2
    },
    {
      "product_id": "uuid-product-2",
      "quantity": 1
    }
  ]
}

```

Response 201 Created

```json
{
    "message": "Orders has been successfully created",
    "data": {
        "id": "0e90ba3c-a79b-46ef-afe4-cc38c004c1d4",
        "status": "pending",
        "customer": {
            "name": "Alexander Asep",
            "email": "alex@gmail.com"
        },
        "summary": {
            "items_count": 3,
            "total_price": "48499000.50"
        },
        "items": [
            {
                "product": {
                    "id": "cf640824-3648-45fb-88c0-39af014af8fb",
                    "name": "Mechanical Keyboard",
                    "price": "1250000.00"
                },
                "qty": 2,
                "subtotal": "2500000.00"
            },
            {
                "product": {
                    "id": "b0e2f200-2432-4406-9a76-9938194d49fa",
                    "name": "Macbook Pro 16",
                    "price": "45999000.50"
                },
                "qty": 1,
                "subtotal": "45999000.50"
            }
        ],
        "created_at": "2026-01-21T00:53:44.000000Z"
    }
}
```

#### Get All Order (Admin)

```http
  GET /api/orders
```

Header

| Header        | Value  | Description  |
|:--------------|:-------|:-------------|
| Authorization | Bearer {token}       | **Required** |

Response 200 OK

```json
{
    "message": "Orders has been successfully retrieved",
    "data": [
        {
            "id": "0e90ba3c-a79b-46ef-afe4-cc38c004c1d4",
            "status": "pending",
            "customer": {
                "name": "Alexander Asep",
                "email": "alex@gmail.com"
            },
            "summary": {
                "items_count": 3,
                "total_price": "48499000.50"
            },
            "items": [
                {
                    "product": {
                        "id": "cf640824-3648-45fb-88c0-39af014af8fb",
                        "name": "Mechanical Keyboard",
                        "price": "1250000.00"
                    },
                    "qty": 2,
                    "subtotal": "2500000.00"
                },
                {
                    "product": {
                        "id": "b0e2f200-2432-4406-9a76-9938194d49fa",
                        "name": "Macbook Pro 16",
                        "price": "45999000.50"
                    },
                    "qty": 1,
                    "subtotal": "45999000.50"
                }
            ],
            "created_at": "2026-01-21T00:53:44.000000Z"
        }
    ]
}
```

#### Get Order By ID (Admin)

```http
  GET /api/orders/${id}
```

Header

| Header        | Value  | Description  |
|:--------------|:-------|:-------------|
| Authorization | Bearer {token}       | **Required** |

Parameter

| Parameter | Type     | Description                          |
| :-------- | :------- |:-------------------------------------|
| `id`      | `string` | **Required**. Id of product to delete|

Response 200 OK

```json
{
    "message": "Order detail has been successfully retrived",
    "data": {
        "id": "0e90ba3c-a79b-46ef-afe4-cc38c004c1d4",
        "status": "pending",
        "customer": {
            "name": "Alexander Asep",
            "email": "alex@gmail.com"
        },
        "summary": {
            "items_count": 3,
            "total_price": "48499000.50"
        },
        "items": [
            {
                "product": {
                    "id": "cf640824-3648-45fb-88c0-39af014af8fb",
                    "name": "Mechanical Keyboard",
                    "price": "1250000.00"
                },
                "qty": 2,
                "subtotal": "2500000.00"
            },
            {
                "product": {
                    "id": "b0e2f200-2432-4406-9a76-9938194d49fa",
                    "name": "Macbook Pro 16",
                    "price": "45999000.50"
                },
                "qty": 1,
                "subtotal": "45999000.50"
            }
        ],
        "created_at": "2026-01-21T00:53:44.000000Z"
    }
}
```

## Tests

```bash
php artisan test
```


## Authors

- [@muhammadidrusalawi](https://www.github.com/muhammadidrusalawi)
