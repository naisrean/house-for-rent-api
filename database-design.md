
# House for Rent — Database Design

**Project:** House for Rent Mobile Application  
**Framework:** Laravel 10  
**Database:** MySQL / MariaDB (Laragon)  
**Authentication:** Laravel Sanctum  

## 1. Database Tables

This project contains 8 main tables:

1. users
2. categories
3. locations
4. houses
5. house_posts
6. saves
7. notifications
8. images

## 2. Complete DBML Code

```dbml
Table users {
  id bigint [pk, increment]
  name varchar(150) [not null]
  email varchar(150) [not null, unique]
  phone varchar(20) [unique]
  password varchar(255) [not null]
  profile_image varchar(255)
  role enum('user', 'admin') [not null, default: 'user']
  status enum('active', 'inactive', 'blocked') [not null, default: 'active']
  email_verified_at timestamp
  created_at timestamp
  updated_at timestamp
}

Table categories {
  id bigint [pk, increment]
  name varchar(100) [not null, unique]
  description text
  status boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp
}

Table locations {
  id bigint [pk, increment]
  province varchar(100) [not null]
  district varchar(100)
  commune varchar(100)
  village varchar(100)
  address varchar(255)
  latitude decimal(10,8)
  longitude decimal(11,8)
  created_at timestamp
  updated_at timestamp

  indexes {
    province
    district
  }
}

Table houses {
  id bigint [pk, increment]
  category_id bigint [not null]
  location_id bigint [not null]
  title varchar(200) [not null]
  description text
  area decimal(10,2)
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    category_id
    location_id
  }
}

Table house_posts {
  id bigint [pk, increment]
  user_id bigint [not null]
  house_id bigint [not null]
  price decimal(12,2) [not null]
  currency varchar(3) [not null, default: 'USD']
  rental_period enum('daily', 'weekly', 'monthly', 'yearly') [not null, default: 'monthly']
  status enum('pending', 'published') [not null, default: 'pending']
  published_at timestamp
  views_count bigint [not null, default: 0]
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    user_id
    house_id
    status
    price
  }
}

Table saves {
  id bigint [pk, increment]
  user_id bigint [not null]
  house_post_id bigint [not null]
  created_at timestamp
  updated_at timestamp

  indexes {
    (user_id, house_post_id) [unique]
  }
}

Table notifications {
  id bigint [pk, increment]
  user_id bigint [not null]
  house_post_id bigint [not null]
  title varchar(150) [not null]
  message text [not null]
  is_read boolean [not null, default: false]
  created_at timestamp
  updated_at timestamp

  indexes {
    (user_id, house_post_id) [unique]
    (user_id, is_read)
  }
}

Table images {
  id bigint [pk, increment]
  user_id bigint [not null]
  house_id bigint [not null]
  image_url varchar(255) [not null]
  created_at timestamp
  updated_at timestamp

  indexes {
    house_id
    user_id
  }
}

// Relationships

Ref: categories.id < houses.category_id
Ref: locations.id < houses.location_id

Ref: users.id < house_posts.user_id
Ref: houses.id < house_posts.house_id

Ref: users.id < saves.user_id
Ref: house_posts.id < saves.house_post_id

Ref: users.id < notifications.user_id
Ref: house_posts.id < notifications.house_post_id

Ref: houses.id < images.house_id
Ref: users.id < images.user_id
```

## 3. Table Relationships

| Parent Table | Child Table | Relationship |
|---|---|---|
| categories | houses | One-to-Many |
| locations | houses | One-to-Many |
| users | house_posts | One-to-Many |
| houses | house_posts | One-to-Many |
| users | saves | One-to-Many |
| house_posts | saves | One-to-Many |
| users | notifications | One-to-Many |
| house_posts | notifications | One-to-Many |
| houses | images | One-to-Many |
| users | images | One-to-Many |

## 4. House Post Workflow

1. User creates a house post.
2. The post receives `pending` status.
3. Admin reviews the post.
4. Admin approves or rejects the post.
5. If approved, status changes to `published`.
6. Other active users receive a notification.
7. The publishing user does not receive their own notification.
8. When the house is rented, status changes to `rented`.

### Post Status

| Status | Description |
|---|---|
| pending | Waiting for admin approval |
| published | Approved and visible to users |
| rejected | Rejected by admin |
| rented | House has been rented |

## 5. Laravel Migration Order

Create migrations in this order:

1. users
2. categories
3. locations
4. houses
5. house_posts
6. saves
7. notifications
8. images

Laravel Sanctum also requires its own `personal_access_tokens` table.

## 6. API Modules

- Authentication API
- User API
- Category API
- Location API
- House API
- House Post API
- Image API
- Save API
- Notification API
- Admin API

## 7. Important Rules

- Email must be unique.
- Phone must be unique when provided.
- A user cannot save the same house post twice.
- A notification must not be duplicated for the same user and post.
- Only approved posts are visible in public house listings.
- Users can only update or delete their own posts.
- Only admins can approve or reject posts.
- Store image files in storage or cloud hosting and save their URLs in the database.
- Use Laravel Sanctum to protect private API endpoints.
