# Database Documentation

## Entity-Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS {
        int id PK
        varchar(100) name
        varchar(100) email "UNIQUE"
        varchar(255) password
        enum('admin','player','agent','club_manager') role
        timestamp created_at
        timestamp updated_at
        timestamp last_login "NULLABLE"
        enum('active','inactive','suspended') status "DEFAULT 'active'"
    }

    note "Users represent all system users with different access levels."
```

## Table Details

### users

| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key, auto-incrementing integer |
| `name` | VARCHAR(100) | User's full name |
| `email` | VARCHAR(100) | User's email address (unique) |
| `password` | VARCHAR(255) | Hashed password (using PHP's password_hash) |
| `role` | ENUM | User role: 'admin', 'player', 'agent', or 'club_manager' |
| `created_at` | TIMESTAMP | When the user was created (auto-generated) |
| `updated_at` | TIMESTAMP | When the user was last updated (auto-updated) |
| `last_login` | TIMESTAMP | When the user last logged in (NULL if never logged in) |
| `status` | ENUM | Account status: 'active', 'inactive', or 'suspended' |

## Sample Queries

### Create Table
```sql
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','player','agent','club_manager') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Insert Sample Admin User
```sql
INSERT INTO `users` (`name`, `email`, `password`, `role`) 
VALUES ('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password
```

## Relationship Explanation

Currently, the system uses a single table design. As the system grows, you might want to consider:

1. Normalizing the database by creating separate tables for roles and statuses
2. Adding foreign key relationships
3. Implementing many-to-many relationships for user permissions

## Tools for Visualizing ERD

1. **MySQL Workbench**: Import your database and use the "Reverse Engineer" feature
2. **dbdiagram.io**: Online tool to create and share database diagrams
3. **Lucidchart**: Create professional ERDs with a free account
4. **Draw.io**: Free online diagramming tool with database templates
