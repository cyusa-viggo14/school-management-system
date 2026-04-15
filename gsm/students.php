<?php
if(!isset($_COOKIE['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fix for missing role cookie
if(!isset($_COOKIE['role'])) {
    $_COOKIE['role'] = 'User';
}

$conn = new mysqli("localhost", "root", "", "project");

// Check if user is Admin
$isAdmin = (isset($_COOKIE['role']) && $_COOKIE['role'] == 'Admin');

// Only Admin can add, edit, delete
if ($isAdmin) {
    if (isset($_POST['add'])) {
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $class = $_POST['class'];
        $gender = $_POST['gender'];
        
        $conn->query("INSERT INTO student (firstname, lastname, class, gender) VALUES ('$firstname', '$lastname', '$class', '$gender')");
        header("Location: students.php");
    }

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        $conn->query("DELETE FROM student WHERE st_id=$id");
        header("Location: students.php");
    }

    if (isset($_POST['update'])) {
        $st_id = $_POST['st_id'];
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $class = $_POST['class'];
        $gender = $_POST['gender'];
        $conn->query("UPDATE student SET firstname='$firstname', lastname='$lastname', class='$class', gender='$gender' WHERE st_id=$st_id");
        header("Location: students.php");
    }
}

$edit_student = null;
if ($isAdmin && isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM student WHERE st_id=$id");
    $edit_student = $result->fetch_assoc();
}

$search_name = "";
$search_class = "";

if (isset($_GET['search_name'])) {
    $search_name = $_GET['search_name'];
}

if (isset($_GET['search_class'])) {
    $search_class = $_GET['search_class'];
}

$sql = "SELECT * FROM student WHERE 1=1";

if ($search_name != "") {
    $sql .= " AND (firstname LIKE '%$search_name%' OR lastname LIKE '%$search_name%')";
}

if ($search_class != "") {
    $sql .= " AND class = '$search_class'";
}

$sql .= " ORDER BY class ASC, firstname ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        h2 {
            color: #333;
        }
        .form-box {
            background: #f9f9f9;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        input, button, select {
            padding: 8px;
            margin: 5px;
        }
        input, select {
            width: 220px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            padding: 8px 15px;
        }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        .delete {
            background: red;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
        }
        .edit {
            background: blue;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 3px;
        }
        .back {
            background: #666;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
        .search-box {
            background: #f0f0f0;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .clear-btn {
            background: #999;
        }
        .class-badge {
            background: #4CAF50;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            display: inline-block;
        }
        .gender-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .gender-F {
            background: #FF69B4;
            color: white;
        }
        .gender-M {
            background: #2196F3;
            color: white;
        }
        .admin-badge {
            background: #ff9800;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            margin-left: 10px;
        }
        .user-badge {
            background: #666;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            margin-left: 10px;
        }
        .role-info {
            float: right;
            margin-top: 10px;
        }
        optgroup {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back">← Back to Dashboard</a>
    
    <div class="role-info">
        Logged in as: 
        <strong><?php echo htmlspecialchars($_COOKIE['username'] ?? 'User'); ?></strong>
        <?php if($isAdmin): ?>
            <span class="admin-badge">ADMIN (Full Access)</span>
        <?php else: ?>
            <span class="user-badge">USER (View Only)</span>
        <?php endif; ?>
    </div>
    
    <h2>📚 Manage Students</h2>
    
    <div class="search-box">
        <h3>🔍 Search Students</h3>
        <form method="GET">
            <input type="text" name="search_name" placeholder="Search by name..." value="<?php echo $search_name; ?>">
            <select name="search_class">
                <option value="">All Classes</option>
                <optgroup label="Ordinary Level (O'Level)">
                    <option value="S1A" <?php if($search_class=="S1A") echo "selected"; ?>>S1A</option>
                    <option value="S1B" <?php if($search_class=="S1B") echo "selected"; ?>>S1B</option>
                    <option value="S1C" <?php if($search_class=="S1C") echo "selected"; ?>>S1C</option>
                    <option value="S2A" <?php if($search_class=="S2A") echo "selected"; ?>>S2A</option>
                    <option value="S2B" <?php if($search_class=="S2B") echo "selected"; ?>>S2B</option>
                    <option value="S2C" <?php if($search_class=="S2C") echo "selected"; ?>>S2C</option>
                    <option value="S3A" <?php if($search_class=="S3A") echo "selected"; ?>>S3A</option>
                    <option value="S3B" <?php if($search_class=="S3B") echo "selected"; ?>>S3B</option>
                    <option value="S3C" <?php if($search_class=="S3C") echo "selected"; ?>>S3C</option>
                </optgroup>
                <optgroup label="Senior 4 (Stream 1 & 2)">
                    <option value="S4 Stream 1A" <?php if($search_class=="S4 Stream 1A") echo "selected"; ?>>S4 Stream 1A</option>
                    <option value="S4 Stream 1B" <?php if($search_class=="S4 Stream 1B") echo "selected"; ?>>S4 Stream 1B</option>
                    <option value="S4 Stream 2A" <?php if($search_class=="S4 Stream 2A") echo "selected"; ?>>S4 Stream 2A</option>
                    <option value="S4 Stream 2B" <?php if($search_class=="S4 Stream 2B") echo "selected"; ?>>S4 Stream 2B</option>
                </optgroup>
                <optgroup label="Senior 5 (A'Level)">
                    <option value="S5MCB A" <?php if($search_class=="S5MCB A") echo "selected"; ?>>S5 MCB A</option>
                    <option value="S5MCB B" <?php if($search_class=="S5MCB B") echo "selected"; ?>>S5 MCB B</option>
                    <option value="S5MCB C" <?php if($search_class=="S5MCB C") echo "selected"; ?>>S5 MCB C</option>
                    <option value="S5PCM" <?php if($search_class=="S5PCM") echo "selected"; ?>>S5 PCM</option>
                    <option value="S5PCB A" <?php if($search_class=="S5PCB A") echo "selected"; ?>>S5 PCB A</option>
                    <option value="S5PCB B" <?php if($search_class=="S5PCB B") echo "selected"; ?>>S5 PCB B</option>
                    <option value="S5MCE A" <?php if($search_class=="S5MCE A") echo "selected"; ?>>S5 MCE A</option>
                    <option value="S5MCE B" <?php if($search_class=="S5MCE B") echo "selected"; ?>>S5 MCE B</option>
                </optgroup>
                <optgroup label="Senior 6 (A'Level)">
                    <option value="S6MCB A" <?php if($search_class=="S6MCB A") echo "selected"; ?>>S6 MCB A</option>
                    <option value="S6MCB B" <?php if($search_class=="S6MCB B") echo "selected"; ?>>S6 MCB B</option>
                    <option value="S6MCB C" <?php if($search_class=="S6MCB C") echo "selected"; ?>>S6 MCB C</option>
                    <option value="S6PCM" <?php if($search_class=="S6PCM") echo "selected"; ?>>S6 PCM</option>
                    <option value="S6PCB A" <?php if($search_class=="S6PCB A") echo "selected"; ?>>S6 PCB A</option>
                    <option value="S6PCB B" <?php if($search_class=="S6PCB B") echo "selected"; ?>>S6 PCB B</option>
                    <option value="S6MCE A" <?php if($search_class=="S6MCE A") echo "selected"; ?>>S6 MCE A</option>
                    <option value="S6MCE B" <?php if($search_class=="S6MCE B") echo "selected"; ?>>S6 MCE B</option>
                </optgroup>
            </select>
            <button type="submit">🔍 Search</button>
            <a href="students.php" class="clear-btn" style="background:#999; color:white; padding:8px 15px; text-decoration:none;">Clear</a>
        </form>
    </div>
    
    <?php if($isAdmin): ?>
    <!-- Add Student Form - Only visible to Admin -->
    <div class="form-box">
        <h3>➕ Add New Student (Admin Only)</h3>
        <form method="POST">
            <input type="text" name="firstname" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <select name="gender" required>
                <option value="">Select Gender</option>
                <option value="FEMALE">Female</option>
                <option value="MALE">Male</option>
            </select>
            <select name="class" required>
                <option value="">Select Class</option>
                <optgroup label="Ordinary Level (O'Level)">
                    <option value="S1A">S1A</option>
                    <option value="S1B">S1B</option>
                    <option value="S1C">S1C</option>
                    <option value="S2A">S2A</option>
                    <option value="S2B">S2B</option>
                    <option value="S2C">S2C</option>
                    <option value="S3A">S3A</option>
                    <option value="S3B">S3B</option>
                    <option value="S3C">S3C</option>
                </optgroup>
                <optgroup label="Senior 4 (Stream 1 & 2)">
                    <option value="S4 Stream 1A">S4 Stream 1A</option>
                    <option value="S4 Stream 1B">S4 Stream 1B</option>
                    <option value="S4 Stream 2A">S4 Stream 2A</option>
                    <option value="S4 Stream 2B">S4 Stream 2B</option>
                </optgroup>
                <optgroup label="Senior 5 (A'Level)">
                    <option value="S5MCB A">S5 MCB A</option>
                    <option value="S5MCB B">S5 MCB B</option>
                    <option value="S5MCB C">S5 MCB C</option>
                    <option value="S5PCM">S5 PCM</option>
                    <option value="S5PCB A">S5 PCB A</option>
                    <option value="S5PCB B">S5 PCB B</option>
                    <option value="S5MCE A">S5 MCE A</option>
                    <option value="S5MCE B">S5 MCE B</option>
                </optgroup>
                <optgroup label="Senior 6 (A'Level)">
                    <option value="S6MCB A">S6 MCB A</option>
                    <option value="S6MCB B">S6 MCB B</option>
                    <option value="S6MCB C">S6 MCB C</option>
                    <option value="S6PCM">S6 PCM</option>
                    <option value="S6PCB A">S6 PCB A</option>
                    <option value="S6PCB B">S6 PCB B</option>
                    <option value="S6MCE A">S6 MCE A</option>
                    <option value="S6MCE B">S6 MCE B</option>
                </optgroup>
            </select>
            <button type="submit" name="add">➕ Add Student</button>
        </form>
    </div>
    
    <?php if($edit_student): ?>
    <!-- Edit Student Form - Only visible to Admin -->
    <div class="form-box">
        <h3>✏️ Edit Student (Admin Only)</h3>
        <form method="POST">
            <input type="hidden" name="st_id" value="<?php echo $edit_student['st_id']; ?>">
            <input type="text" name="firstname" value="<?php echo $edit_student['firstname']; ?>" required>
            <input type="text" name="lastname" value="<?php echo $edit_student['lastname']; ?>" required>
            <select name="gender" required>
                <option value="FEMALE" <?php if($edit_student['gender']=="FEMALE") echo "selected"; ?>>Female</option>
                <option value="MALE" <?php if($edit_student['gender']=="MALE") echo "selected"; ?>>Male</option>
            </select>
            <select name="class" required>
                <optgroup label="Ordinary Level (O'Level)">
                    <option value="S1A" <?php if($edit_student['class']=="S1A") echo "selected"; ?>>S1A</option>
                    <option value="S1B" <?php if($edit_student['class']=="S1B") echo "selected"; ?>>S1B</option>
                    <option value="S1C" <?php if($edit_student['class']=="S1C") echo "selected"; ?>>S1C</option>
                    <option value="S2A" <?php if($edit_student['class']=="S2A") echo "selected"; ?>>S2A</option>
                    <option value="S2B" <?php if($edit_student['class']=="S2B") echo "selected"; ?>>S2B</option>
                    <option value="S2C" <?php if($edit_student['class']=="S2C") echo "selected"; ?>>S2C</option>
                    <option value="S3A" <?php if($edit_student['class']=="S3A") echo "selected"; ?>>S3A</option>
                    <option value="S3B" <?php if($edit_student['class']=="S3B") echo "selected"; ?>>S3B</option>
                    <option value="S3C" <?php if($edit_student['class']=="S3C") echo "selected"; ?>>S3C</option>
                </optgroup>
                <optgroup label="Senior 4 (Stream 1 & 2)">
                    <option value="S4 Stream 1A" <?php if($edit_student['class']=="S4 Stream 1A") echo "selected"; ?>>S4 Stream 1A</option>
                    <option value="S4 Stream 1B" <?php if($edit_student['class']=="S4 Stream 1B") echo "selected"; ?>>S4 Stream 1B</option>
                    <option value="S4 Stream 2A" <?php if($edit_student['class']=="S4 Stream 2A") echo "selected"; ?>>S4 Stream 2A</option>
                    <option value="S4 Stream 2B" <?php if($edit_student['class']=="S4 Stream 2B") echo "selected"; ?>>S4 Stream 2B</option>
                </optgroup>
                <optgroup label="Senior 5 (A'Level)">
                    <option value="S5MCB A" <?php if($edit_student['class']=="S5MCB A") echo "selected"; ?>>S5 MCB A</option>
                    <option value="S5MCB B" <?php if($edit_student['class']=="S5MCB B") echo "selected"; ?>>S5 MCB B</option>
                    <option value="S5MCB C" <?php if($edit_student['class']=="S5MCB C") echo "selected"; ?>>S5 MCB C</option>
                    <option value="S5PCM" <?php if($edit_student['class']=="S5PCM") echo "selected"; ?>>S5 PCM</option>
                    <option value="S5PCB A" <?php if($edit_student['class']=="S5PCB A") echo "selected"; ?>>S5 PCB A</option>
                    <option value="S5PCB B" <?php if($edit_student['class']=="S5PCB B") echo "selected"; ?>>S5 PCB B</option>
                    <option value="S5MCE A" <?php if($edit_student['class']=="S5MCE A") echo "selected"; ?>>S5 MCE A</option>
                    <option value="S5MCE B" <?php if($edit_student['class']=="S5MCE B") echo "selected"; ?>>S5 MCE B</option>
                </optgroup>
                <optgroup label="Senior 6 (A'Level)">
                    <option value="S6MCB A" <?php if($edit_student['class']=="S6MCB A") echo "selected"; ?>>S6 MCB A</option>
                    <option value="S6MCB B" <?php if($edit_student['class']=="S6MCB B") echo "selected"; ?>>S6 MCB B</option>
                    <option value="S6MCB C" <?php if($edit_student['class']=="S6MCB C") echo "selected"; ?>>S6 MCB C</option>
                    <option value="S6PCM" <?php if($edit_student['class']=="S6PCM") echo "selected"; ?>>S6 PCM</option>
                    <option value="S6PCB A" <?php if($edit_student['class']=="S6PCB A") echo "selected"; ?>>S6 PCB A</option>
                    <option value="S6PCB B" <?php if($edit_student['class']=="S6PCB B") echo "selected"; ?>>S6 PCB B</option>
                    <option value="S6MCE A" <?php if($edit_student['class']=="S6MCE A") echo "selected"; ?>>S6 MCE A</option>
                    <option value="S6MCE B" <?php if($edit_student['class']=="S6MCE B") echo "selected"; ?>>S6 MCE B</option>
                </optgroup>
            </select>
            <button type="submit" name="update">💾 Update Student</button>
            <a href="students.php" style="background:#666; color:white; padding:8px 15px; text-decoration:none;">Cancel</a>
        </form>
    </div>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Message for non-admin users -->
    <div class="form-box" style="background: #fff3cd; border: 1px solid #ffc107;">
        <h3>👁️ View Only Mode</h3>
        <p>You are logged in as a <strong>regular user</strong>. You can only <strong>view</strong> students. 
        To add, edit, or delete students, please contact the administrator.</p>
    </div>
    <?php endif; ?>
    
    <h3>📋 Student List <?php if($search_name || $search_class): ?> <span style="font-size:14px;">(Filtered)</span><?php endif; ?></h3>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Gender</th>
                <th>Class</th>
                <?php if($isAdmin): ?>
                <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['st_id']; ?></td>
                    <td><?php echo $row['firstname']; ?></td>
                    <td><?php echo $row['lastname']; ?></td>
                    <td><span class="gender-badge gender-<?php echo substr($row['gender'], 0, 1); ?>"><?php echo $row['gender']; ?></span></td>
                    <td><span class="class-badge"><?php echo $row['class']; ?></span></td>
                    <?php if($isAdmin): ?>
                    <td>
                        <a href="?edit=<?php echo $row['st_id']; ?>" class="edit">Edit</a>
                        <a href="?delete=<?php echo $row['st_id']; ?>" class="delete" onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $isAdmin ? '6' : '5'; ?>" style="text-align:center;">No students found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <?php if($result->num_rows > 0): ?>
    <p style="margin-top:10px; color:#666;">📊 Total Students: <?php echo $result->num_rows; ?></p>
    <?php endif; ?>
</div>

</body>
</html>