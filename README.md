# User Management System

A comprehensive PHP and MySQL based user management system that allows administrators to manage users with different roles (Admin, Player, Agent, Club Manager) through an intuitive interface. The system features role-based access control and a clean, responsive design.

## Features

- **User Management**
  - Create, read, update, and delete users
  - Role-based user filtering and display
  - User activity tracking (login/logout timestamps)

- **Role System**
  - Four distinct user roles: Admin, Player, Agent, Club Manager
  - Role-based interface customization
  - Visual indicators for different user roles

- **Security**
  - Secure password hashing with PHP's `password_hash()`
  - Input validation and sanitization
  - Protection against SQL injection and XSS attacks
  - Session management

- **User Interface**
  - Responsive design with Bootstrap 5
  - Intuitive role-based filtering
  - User avatars with initials
  - Clean and modern interface with Bootstrap Icons
  - Interactive data tables with sorting and search

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB equivalent)
- Web server (Apache, Nginx, etc.)
- MySQL user with appropriate permissions

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/user-management-system.git
   cd user-management-system
   ```

2. **Configure the database**
   - Create a new MySQL database named `user_management`
   - Import the database schema (the tables will be created automatically when you first run the application)

3. **Configure database connection**
   - Open `includes/config.php` and update the database credentials if needed:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'your_username');
     define('DB_PASSWORD', 'your_password');
     define('DB_NAME', 'user_management');
     ```

4. **Set up the web server**
   - Point your web server's document root to the project directory
   - Make sure the web server has write permissions to the project directory

5. **Access the application**
   - Open your web browser and navigate to `http://localhost/user-management-system`

## Usage

1. **Add a new user**
   - Click on the "Add User" button
   - Fill in the user details (name, email, password, and role)
   - Click "Add User" to save

2. **Edit a user**
   - Click the "Edit" button next to the user you want to modify
   - Update the user details
   - Click "Update User" to save changes

3. **Delete a user**
   - Click the "Delete" button next to the user you want to remove
   - Confirm the deletion when prompted

## Database Documentation

For detailed database documentation including the Entity-Relationship Diagram (ERD), table schema, and sample queries, please see the [Database Documentation](DATABASE.md).

### Database Schema

The system uses a single table to store user information:

### users
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT | Primary key, auto-incrementing integer |
| `name` | VARCHAR(100) | User's full name |
| `email` | VARCHAR(100) | User's email address (unique) |
| `password` | VARCHAR(255) | Hashed password |
| `role` | ENUM('admin', 'player', 'agent', 'club_manager') | User role |
| `created_at` | TIMESTAMP | When the user was created |
| `updated_at` | TIMESTAMP | When the user was last updated |
| `last_login` | TIMESTAMP | When the user last logged in |
| `status` | ENUM('active', 'inactive', 'suspended') | Account status |

## User Interface Components

### 1. User List View
- Displays all users grouped by their roles
- Each section shows the role name and user count
- Users are displayed with avatars showing their initials
- Quick action buttons for edit and delete operations

### 2. Role-Based Filtering
- **Show All**: Displays all users across all roles
- **Admins**: Shows only administrator accounts
- **Players**: Displays player accounts
- **Agents**: Shows agent accounts
- **Club Managers**: Displays club manager accounts

### 3. Add/Edit User Form
- Input validation for all fields
- Role selection dropdown
- Password strength indicator
- Responsive layout that works on all devices

### 4. User Profile Cards
- Visual representation of user information
- Color-coded by role
- Quick action buttons
- Status indicators

## Security

- Passwords are hashed using PHP's `password_hash()` function
- Input is sanitized to prevent XSS attacks
- Prepared statements are used to prevent SQL injection
- Session management for user authentication (to be implemented in future versions)

## Screenshots

### 1. User Management Dashboard
![User Management Dashboard](Capture.PNG)
*Overview of all users grouped by roles*
*Quick access to user management functions*

### 2. Role-Based Views
#### Admin View
![Admin View](adminscr.PNG)

#### Player View
![Player View](playerscr.PNG)

#### Agent View
![Agent View](agentscr.PNG)

#### Club Manager View
![Club Manager View](managerscr.PNG)

### 3. User Management
#### Add/Edit User Interface
![Edit User](edit-user-scr.PNG)
*Intuitive form for adding or editing users*
*Input validation and role selection*

## API Endpoints (if applicable)

| Endpoint | Method | Description | Parameters |
|----------|--------|-------------|------------|
| `/api/users` | GET | List all users | `role` (optional) |
| `/api/users` | POST | Create new user | `name`, `email`, `password`, `role` |
| `/api/users/{id}` | GET | Get user details | `id` |
| `/api/users/{id}` | PUT | Update user | `id`, `name`, `email`, `role` |
| `/api/users/{id}` | DELETE | Delete user | `id` |

## Error Handling

The system implements comprehensive error handling:
- Form validation errors
- Database operation errors
- Authentication and authorization errors
- Input sanitization
- CSRF protection

## Performance Considerations

- Database indexing on frequently queried columns
- Pagination for large user lists
- Caching of frequently accessed data
- Optimized database queries

## Future Enhancements

1. **User Authentication**
   - Login/Logout functionality
   - Password reset
   - Email verification

2. **Role-Based Access Control**
   - Granular permissions
   - Role hierarchies
   - Permission inheritance

3. **Audit Logging**
   - Track user activities
   - Login history
   - Account changes

4. **Bulk Operations**
   - Import/export users
   - Bulk role assignment
   - Batch user updates

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open source and available under the [MIT License](LICENSE).
