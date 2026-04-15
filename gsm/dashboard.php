<?php
session_start();
include 'db.php';

// Check login
if(!isset($_COOKIE['user_id']) && !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = isset($_COOKIE['user_id']) ? $_COOKIE['user_id'] : $_SESSION['user_id'];
$user_role = isset($_COOKIE['role']) ? $_COOKIE['role'] : (isset($_SESSION['role']) ? $_SESSION['role'] : 'dod');

// Check if user is Admin (only 'Admin' role has full access)
$isAdmin = ($user_role == 'Admin');

// Handle Add User (Admin only)
if ($isAdmin && isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Check if username exists
    $check = $conn->query("SELECT * FROM users WHERE username = '$username'");
    if($check->num_rows > 0) {
        $user_error = "Username already exists!";
    } else {
        $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
        $user_success = "User added successfully!";
    }
}

// Handle Delete User (Admin only)
if ($isAdmin && isset($_GET['delete_user'])) {
    $del_id = $_GET['delete_user'];
    // Don't allow deleting own account
    if($del_id != $user_id) {
        $conn->query("DELETE FROM users WHERE user_id = $del_id");
        $user_success = "User deleted successfully!";
    } else {
        $user_error = "You cannot delete your own account!";
    }
}

// Get all users for admin
$users_list = null;
if($isAdmin) {
    $users_list = $conn->query("SELECT user_id, username, role FROM users ORDER BY user_id");
}

// Get counts
$permission_count = 0;
$permission_result = $conn->query("SELECT COUNT(*) as count FROM permission");
if($permission_result) {
    $permission_count = $permission_result->fetch_assoc()['count'];
}

$today_count = 0;
$today_result = $conn->query("SELECT COUNT(*) as count FROM permission WHERE DATE(created_at) = CURDATE()");
if($today_result) {
    $today_count = $today_result->fetch_assoc()['count'];
}

$student_count = 0;
$student_result = $conn->query("SELECT COUNT(*) as count FROM student");
if($student_result) {
    $student_count = $student_result->fetch_assoc()['count'];
}

$sms_count = 0;
$sms_result = $conn->query("SELECT COUNT(*) as count FROM sms_log");
if($sms_result) {
    $sms_count = $sms_result->fetch_assoc()['count'];
}

// Get weekend count
$weekend_count = 0;
$weekend_result = $conn->query("SELECT COUNT(*) as count FROM weekend");
if($weekend_result) {
    $weekend_count = $weekend_result->fetch_assoc()['count'];
}

// Get recent permissions
$recent_permissions = $conn->query("SELECT p.*, s.firstname, s.lastname, s.class 
                                     FROM permission p 
                                     JOIN student s ON p.st_id = s.st_id 
                                     ORDER BY p.created_at DESC LIMIT 5");

// Get recent weekends
$recent_weekends = $conn->query("SELECT w.*, s.firstname, s.lastname, s.class 
                                  FROM weekend w 
                                  JOIN student s ON w.st_id = s.st_id 
                                  ORDER BY w.created_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - School Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h2 {
            color: #f59e0b;
        }
        
        .navbar h2 span {
            color: white;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .role-badge {
            background: #f59e0b;
            color: #1a1a2e;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .role-badge.admin {
            background: #dc3545;
            color: white;
        }
        
        .role-badge.animation {
            background: #28a745;
            color: white;
        }
        
        .role-badge.dod {
            background: #17a2b8;
            color: white;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }
        
        .logout-btn:hover {
            background: #c82333;
        }
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        /* Welcome Card */
        .welcome-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .welcome-card h3 {
            color: #1e293b;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            color: #64748b;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #f59e0b;
        }
        
        .stat-label {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .menu-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-decoration: none;
            color: #333;
            transition: all 0.2s;
            display: block;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        
        .menu-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }
        
        .menu-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #1e293b;
        }
        
        .menu-desc {
            font-size: 13px;
            color: #64748b;
        }
        
        /* Admin Section */
        .admin-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 2px solid #f59e0b;
        }
        
        .admin-section h3 {
            color: #1e293b;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f59e0b;
            display: inline-block;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .form-row input, .form-row select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            flex: 1;
            min-width: 150px;
        }
        
        .btn-primary {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-primary:hover {
            background: #e67e22;
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
        }
        
        .success-msg {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .error-msg {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .user-table th, .user-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .user-table th {
            background: #f8fafc;
        }
        
        /* Recent Activity */
        .recent-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .recent-card h3 {
            margin-bottom: 20px;
            color: #1e293b;
            padding-bottom: 10px;
            border-bottom: 2px solid #f59e0b;
            display: inline-block;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #1e293b;
        }
        
        .view-all {
            display: inline-block;
            margin-top: 15px;
            color: #f59e0b;
            text-decoration: none;
        }
        
        .view-all:hover {
            text-decoration: underline;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-pending {
            background: #ffc107;
            color: #856404;
        }
        
        .status-completed {
            background: #28a745;
            color: white;
        }
        
        .print-btn {
            background: #28a745;
            color: white;
            padding: 3px 8px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 11px;
        }
        
        .print-btn:hover {
            background: #218838;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>📱 <span>School</span> Management System</h2>
        <div class="user-info">
            <span>👤 Welcome, <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?></span>
            <span class="role-badge <?php echo strtolower($user_role); ?>"><?php echo $user_role; ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h3>Welcome back! 👋</h3>
            <p>Manage students, permissions, and SMS communication from this dashboard.</p>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-number"><?php echo $student_count; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-number"><?php echo $permission_count; ?></div>
                <div class="stat-label">Total Permissions</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-number"><?php echo $today_count; ?></div>
                <div class="stat-label">Today's Permissions</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-number"><?php echo $weekend_count; ?></div>
                <div class="stat-label">Weekend Punishments</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📱</div>
                <div class="stat-number"><?php echo $sms_count; ?></div>
                <div class="stat-label">SMS Sent</div>
            </div>
        </div>
        
        <!-- Quick Actions Menu -->
        <h3 style="margin-bottom: 15px; color: #1e293b;">📌 Quick Actions</h3>
        <div class="menu-grid">
            <a href="permissions.php" class="menu-card">
                <div class="menu-icon">📋</div>
                <div class="menu-title">Manage Permissions</div>
                <div class="menu-desc">Generate and print student permission slips</div>
            </a>
            <a href="students.php" class="menu-card">
                <div class="menu-icon">👨‍🎓</div>
                <div class="menu-title">Manage Students</div>
                <div class="menu-desc">Add, edit, or remove student records</div>
            </a>
            <?php if($isAdmin): ?>
            <a href="weekend.php" class="menu-card">
                <div class="menu-icon">➕</div>
                <div class="menu-title">Give Weekend Punishment</div>
                <div class="menu-desc">Assign weekend punishment to students (Admin Only)</div>
            </a>
            <?php endif; ?>
        </div>
        
        <!-- Admin Section: Add User & Manage Users (Only visible to Admin) -->
        <?php if($isAdmin): ?>
        <div class="admin-section">
            <h3>👥 User Management (Admin Only)</h3>
            
            <?php if(isset($user_success)): ?>
                <div class="success-msg">✅ <?php echo $user_success; ?></div>
            <?php endif; ?>
            <?php if(isset($user_error)): ?>
                <div class="error-msg">❌ <?php echo $user_error; ?></div>
            <?php endif; ?>
            
            <!-- Add User Form -->
            <form method="POST">
                <div class="form-row">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <select name="role" required>
                        <option value="dod">DOD</option>
                        <option value="animation">Animation</option>
                        <option value="Admin">Admin (Full Access)</option>
                    </select>
                    <button type="submit" name="add_user" class="btn-primary">➕ Add User</button>
                </div>
            </form>
            
            <!-- Users List -->
            <?php if($users_list && $users_list->num_rows > 0): ?>
                <h4 style="margin: 20px 0 10px 0;">📋 System Users</h4>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = $users_list->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td>
                                <span class="role-badge <?php echo strtolower($user['role']); ?>">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($user['user_id'] != $user_id): ?>
                                    <a href="?delete_user=<?php echo $user['user_id']; ?>" class="btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
                                <?php else: ?>
                                    <span style="color: #999;">Current Account</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <!-- Recent Permissions -->
        <div class="recent-card">
            <h3>📋 Recent Permission Slips</h3>
            <?php if($recent_permissions && $recent_permissions->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Destination</th>
                            <th>Out Time</th>
                            <th>Back Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($p = $recent_permissions->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $p['permission_id']; ?></td>
                            <td><?php echo htmlspecialchars($p['firstname'] . " " . $p['lastname']); ?></td>
                            <td><?php echo $p['class']; ?></td>
                            <td><?php echo htmlspecialchars($p['destination']); ?></td>
                            <td><?php echo date('d/m H:i', strtotime($p['out_time'])); ?></td>
                            <td><?php echo date('d/m H:i', strtotime($p['back_time'])); ?></td>
                            <td>
                                <a href="print_permission.php?id=<?php echo $p['permission_id']; ?>" target="_blank" class="print-btn">🖨️ Print</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="permissions.php" class="view-all">View All Permissions →</a>
            <?php else: ?>
                <p style="color: #64748b; padding: 20px; text-align: center;">No permissions found. Generate your first permission!</p>
            <?php endif; ?>
        </div>
        
        <!-- Recent Weekends -->
        <div class="recent-card">
            <h3>⚠️ Recent Weekend Punishments</h3>
            <?php if($recent_weekends && $recent_weekends->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Reason</th>
                            <th>Weekend Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($w = $recent_weekends->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $w['weekend_id']; ?></td>
                            <td><?php echo htmlspecialchars($w['firstname'] . " " . $w['lastname']); ?></td>
                            <td><?php echo $w['class']; ?></td>
                            <td><?php echo htmlspecialchars(substr($w['reason'], 0, 30)) . (strlen($w['reason']) > 30 ? '...' : ''); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($w['weekend_date'])); ?></td>
                            <td>
                                <span class="status-badge <?php echo $w['status'] == 'Completed' ? 'status-completed' : 'status-pending'; ?>">
                                    <?php echo $w['status'] ?? 'Pending'; ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_weekends.php" class="print-btn">👁️ View</a>
                            </td
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="view_weekends.php" class="view-all">View All Weekends →</a>
            <?php else: ?>
                <p style="color: #64748b; padding: 20px; text-align: center;">No weekend punishments found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>