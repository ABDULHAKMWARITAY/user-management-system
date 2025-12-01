<?php
require_once 'includes/User.php';

$user = new User();
$message = '';

// Handle form submission for adding a new user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (!$user->emailExists($email)) {
        if ($user->createUser($name, $email, $password, $role)) {
            $message = '<div class="alert alert-success">User added successfully!</div>';
        } else {
            $message = '<div class="alert alert-danger">Error adding user. Please try again.</div>';
        }
    } else {
        $message = '<div class="alert alert-warning">Email already exists!</div>';
    }
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if ($user->deleteUser($id)) {
        $message = '<div class="alert alert-success">User deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error deleting user.</div>';
    }
}

// Get all users
$users = $user->getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .card {
            margin-bottom: 20px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .card-header {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        .table th {
            border-top: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="text-center my-5">
            <h1 class="display-4 fw-bold text-primary">
                <i class="bi bi-people-fill me-2"></i>User Management System
            </h1>
            <p class="lead text-muted">Manage users, roles, and permissions with ease</p>
            <hr class="my-4">
        </header>

        <?php if (!empty($message)): ?>
            <div class="alert alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Add User Form -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        Add New User
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="admin">Admin</option>
                                    <option value="player">Player</option>
                                    <option value="agent">Agent</option>
                                    <option value="club_manager">Club Manager</option>
                                </select>
                            </div>
                            <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- User List -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>User List</span>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary me-2" onclick="showAllRoles()">Show All</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php 
                        // Group users by role
                        $usersByRole = [
                            'admin' => [],
                            'player' => [],
                            'agent' => [],
                            'club_manager' => []
                        ];
                        
                        foreach ($users as $user) {
                            $usersByRole[$user['role']][] = $user;
                        }
                        
                        $roleTitles = [
                            'admin' => 'Administrators',
                            'player' => 'Players',
                            'agent' => 'Agents',
                            'club_manager' => 'Club Managers'
                        ];
                        
                        $roleIcons = [
                            'admin' => 'shield-lock',
                            'player' => 'person',
                            'agent' => 'person-badge',
                            'club_manager' => 'person-gear'
                        ];
                        
                        foreach ($usersByRole as $role => $roleUsers): 
                            if (!empty($roleUsers)): 
                        ?>
                            <div class="role-section mb-4" id="role-<?php echo $role; ?>">
                                <h5 class="d-flex align-items-center mb-3">
                                    <i class="bi bi-<?php echo $roleIcons[$role]; ?> me-2"></i>
                                    <?php echo $roleTitles[$role]; ?>
                                    <span class="badge bg-secondary ms-2"><?php echo count($roleUsers); ?></span>
                                </h5>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($roleUsers as $user): ?>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm me-2" style="width: 32px; height: 32px; background-color: #<?php echo substr(md5($user['name']), 0, 6); ?>; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.8rem;">
                                                                <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
                                                            </div>
                                                            <?php echo htmlspecialchars($user['name']); ?>
                                                        </div>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                    <td>
                                                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $user['id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger" 
                                                           title="Delete"
                                                           onclick="return confirm('Are you sure you want to delete this user?')">
                                                            <i class="bi bi-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                        <div id="no-users" class="text-muted" <?php echo !empty($users) ? 'style="display: none;"' : ''; ?>>
                            No users found.
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showAllRoles() {
            document.querySelectorAll('.role-section').forEach(section => {
                section.style.display = 'block';
            });
        }
        
        function filterByRole(role) {
            document.querySelectorAll('.role-section').forEach(section => {
                section.style.display = 'none';
            });
            
            const section = document.getElementById('role-' + role);
            if (section) {
                section.style.display = 'block';
            }
        }
        
        // Add role filter buttons
        document.addEventListener('DOMContentLoaded', function() {
            const roleButtons = `
                <div class="btn-group btn-group-sm ms-2">
                    <button class="btn btn-outline-primary" onclick="filterByRole('admin')">
                        <i class="bi bi-shield-lock"></i> Admins
                    </button>
                    <button class="btn btn-outline-primary" onclick="filterByRole('player')">
                        <i class="bi bi-person"></i> Players
                    </button>
                    <button class="btn btn-outline-primary" onclick="filterByRole('agent')">
                        <i class="bi bi-person-badge"></i> Agents
                    </button>
                    <button class="btn btn-outline-primary" onclick="filterByRole('club_manager')">
                        <i class="bi bi-person-gear"></i> Managers
                    </button>
                </div>`;
                
            const header = document.querySelector('.card-header');
            if (header) {
                header.innerHTML += roleButtons;
            }
        });
    </script>
</body>
</html>