<?php
session_start();
include 'db.php';

// Check login
if(!isset($_COOKIE['user_id']) && !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$message = "";
$error = "";

// Generate new permission
if(isset($_POST['generate_permission'])) {
    $st_id = intval($_POST['st_id']);
    $destination = $conn->real_escape_string($_POST['destination']);
    $reason = $conn->real_escape_string($_POST['reason']);
    $out_time = $_POST['out_time'];
    $back_time = $_POST['back_time'];
    
    $insert = "INSERT INTO permission (st_id, destination, reason, out_time, back_time) 
               VALUES ($st_id, '$destination', '$reason', '$out_time', '$back_time')";
    
    if($conn->query($insert)) {
        $permission_id = $conn->insert_id;
        $message = "✅ Permission #$permission_id generated successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
}

// Delete permission
if(isset($_GET['delete'])) {
    $permission_id = intval($_GET['delete']);
    $conn->query("DELETE FROM permission WHERE permission_id = $permission_id");
    $message = "✅ Permission deleted successfully!";
}

// Get counts
$total_count = $conn->query("SELECT COUNT(*) as count FROM permission")->fetch_assoc()['count'];
$today_count = $conn->query("SELECT COUNT(*) as count FROM permission WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Permission System - Groupe Scolaire Muhura</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header */
        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .header h1 {
            color: #1e293b;
            font-size: 24px;
        }
        
        .header h1 span {
            color: #f59e0b;
        }
        
        .header p {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        
        .back-btn {
            background: #64748b;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }
        
        .back-btn:hover {
            background: #475569;
        }
        
        /* Stats Bar */
        .stats-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            text-align: center;
            flex: 1;
            min-width: 120px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #f59e0b;
        }
        
        .stat-label {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        
        /* Form Card */
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .form-card h2 {
            color: #1e293b;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f59e0b;
            display: inline-block;
            font-size: 18px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .form-group {
            margin-bottom: 5px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
            font-size: 13px;
        }
        
        select, input, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: 0.2s;
            font-family: inherit;
        }
        
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #f59e0b;
        }
        
        textarea {
            resize: vertical;
            min-height: 70px;
        }
        
        .btn-generate {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            width: 100%;
            transition: 0.2s;
        }
        
        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(245,158,11,0.3);
        }
        
        /* Messages */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        
        /* Permissions Table */
        .permissions-table {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        .permissions-table h2 {
            margin-bottom: 20px;
            color: #1e293b;
            font-size: 18px;
        }
        
        .filter-bar {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-bar input, .filter-bar select {
            width: auto;
            padding: 8px 12px;
            min-width: 150px;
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
            font-size: 13px;
        }
        
        td {
            font-size: 13px;
        }
        
        tr:hover {
            background: #f8fafc;
        }
        
        .btn-print {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 11px;
            margin-right: 5px;
            display: inline-block;
        }
        
        .btn-print:hover {
            background: #218838;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 11px;
            display: inline-block;
        }
        
        .btn-delete:hover {
            background: #c82333;
        }
        
        .badge {
            display: inline-block;
            background: #e2e8f0;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
            th, td {
                font-size: 11px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>📋 <span>Student Permission</span> System</h1>
                <p>Groupe Scolaire Muhura - Generate & Print Permission Slips</p>
            </div>
            <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        </div>
        
        <?php if($message): ?>
            <div class="alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Stats -->
        <div class="stats-bar">
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_count; ?></div>
                <div class="stat-label">Total Permissions</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $today_count; ?></div>
                <div class="stat-label">Today's Permissions</div>
            </div>
        </div>
        
        <!-- Generate Permission Form -->
        <div class="form-card">
            <h2>➕ Generate New Permission Slip</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Select Student *</label>
                        <select name="st_id" required>
                            <option value="">-- Select Student --</option>
                            <?php
                            $students = $conn->query("SELECT st_id, firstname, lastname, class FROM student ORDER BY class, firstname");
                            while($s = $students->fetch_assoc()):
                            ?>
                            <option value="<?php echo $s['st_id']; ?>">
                                <?php echo $s['firstname'] . " " . $s['lastname'] . " - " . $s['class']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Destination *</label>
                        <input type="text" name="destination" placeholder="e.g., Hospital, Home, Market" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Out Date & Time *</label>
                        <input type="datetime-local" name="out_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Back Date & Time *</label>
                        <input type="datetime-local" name="back_time" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Reason (Optional)</label>
                        <textarea name="reason" placeholder="Reason for permission..."></textarea>
                    </div>
                </div>
                <button type="submit" name="generate_permission" class="btn-generate">🎫 Generate Permission Slip</button>
            </form>
        </div>
        
        <!-- Permissions List -->
        <div class="permissions-table">
            <h2>📋 Recent Permission Slips</h2>
            
            <div class="filter-bar">
                <input type="text" id="searchInput" placeholder="🔍 Search student or destination..." onkeyup="filterTable()">
                <select id="classFilter" onchange="filterTable()">
                    <option value="all">All Classes</option>
                    <?php
                    $classes = $conn->query("SELECT DISTINCT class FROM student ORDER BY class");
                    while($c = $classes->fetch_assoc()):
                    ?>
                    <option value="<?php echo $c['class']; ?>"><?php echo $c['class']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <table id="permissionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Destination</th>
                        <th>Out Time</th>
                        <th>Back Time</th>
                        <th>Reason</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $permissions = $conn->query("SELECT p.*, s.firstname, s.lastname, s.class 
                                                  FROM permission p 
                                                  JOIN student s ON p.st_id = s.st_id 
                                                  ORDER BY p.created_at DESC LIMIT 100");
                    while($p = $permissions->fetch_assoc()):
                    ?>
                    <tr data-class="<?php echo $p['class']; ?>">
                        <td><span class="badge">#<?php echo $p['permission_id']; ?></span></td>
                        <td><strong><?php echo htmlspecialchars($p['firstname'] . " " . $p['lastname']); ?></strong></td>
                        <td><?php echo $p['class']; ?></td>
                        <td><?php echo htmlspecialchars($p['destination']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($p['out_time'])); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($p['back_time'])); ?></td>
                        <td><?php echo htmlspecialchars(substr($p['reason'], 0, 25)) . (strlen($p['reason']) > 25 ? '...' : ''); ?></td>
                        <td>
                            <a href="print_permission.php?id=<?php echo $p['permission_id']; ?>" class="btn-print" target="_blank">🖨️ Print</a>
                            <a href="?delete=<?php echo $p['permission_id']; ?>" class="btn-delete" onclick="return confirm('Delete this permission?')">🗑️ Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function filterTable() {
            const searchInput = document.getElementById('searchInput').value.toLowerCase();
            const classFilter = document.getElementById('classFilter').value;
            const table = document.getElementById('permissionsTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const student = row.cells[1]?.innerText.toLowerCase() || '';
                const destination = row.cells[3]?.innerText.toLowerCase() || '';
                const rowClass = row.getAttribute('data-class') || '';
                
                const matchesSearch = student.includes(searchInput) || destination.includes(searchInput);
                const matchesClass = classFilter === 'all' || rowClass === classFilter;
                
                row.style.display = (matchesSearch && matchesClass) ? '' : 'none';
            }
        }
    </script>
</body>
</html>