<?php
if(!isset($_COOKIE['user_id'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");

$showForm = true;
$letterData = null;
$searchResults = array();
$showSearch = true;

// Handle search
if(isset($_POST['search_student'])) {
    $search = $_POST['search'];
    $searchResults = $conn->query("SELECT * FROM student WHERE firstname LIKE '%$search%' OR lastname LIKE '%$search%' ORDER BY class, firstname LIMIT 20");
    $showSearch = true;
}

// Handle student selection
if(isset($_POST['select_student'])) {
    $student_id = $_POST['student_id'];
    $result = $conn->query("SELECT * FROM student WHERE st_id=$student_id");
    $selectedStudent = $result->fetch_assoc();
    $showSearch = false;
    $showForm = true;
}

if(isset($_POST['generate_letter'])) {
    $student_id = $_POST['student_id'];
    $student_name = $_POST['student_name'];
    $class = $_POST['class'];
    $mistakes = $_POST['mistakes'];
    $punishment = $_POST['punishment'];
    $return_date = $_POST['return_date'];
    $return_time = $_POST['return_time'];
    $now = date('y:m:d');
    $sql="INSERT into weekend_letters values('','$student_id','$student_name','$class','$mistakes','$punishment','$return_date','$now')";
    $conn->query($sql);
    $school_name = "GROUPE SCOLAIRE MUHURA";
    $current_date = date('d/m/Y');
    
    $letterData = array(
        'student_name' => $student_name,
        'class' => $class,
        'mistakes' => $mistakes,
        'punishment' => $punishment,
        'return_date' => date('d/m/Y', strtotime($return_date)),
        'return_time' => date('H:i', strtotime($return_time)),
        'school_name' => $school_name,
        'current_date' => $current_date
    );
    
    $showForm = false;
    $showSearch = false;
}

if(isset($_POST['back_to_form'])) {
    $showForm = true;
    $showSearch = true;
    $letterData = null;
}

if(isset($_POST['new_search'])) {
    $showForm = true;
    $showSearch = true;
    $letterData = null;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Weekend Letter</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', serif;
            background: #f0f0f0;
            padding: 20px;
        }
        
        .container {
            max-width: 900px;
            margin: auto;
        }
        
        .form-container, .search-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-family: 'Segoe UI', sans-serif;
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        button {
            background: #4CAF50;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        button:hover {
            background: #45a049;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #666;
            text-decoration: none;
        }
        
        .back-link:hover {
            color: #333;
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .search-box button {
            width: auto;
            padding: 12px 25px;
        }
        
        .results-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .results-table th, .results-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        .results-table th {
            background: #4CAF50;
            color: white;
        }
        
        .results-table tr:hover {
            background: #f5f5f5;
        }
        
        .select-btn {
            background: #2196F3;
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 3px;
            font-size: 12px;
        }
        
        .info-text {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #1976d2;
        }
        
        .letter-container {
            background: white;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .letter {
            max-width: 800px;
            margin: auto;
            background: white;
            line-height: 1.8;
            font-size: 14px;
        }
        
        .letter-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .school-name {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .letter-date {
            text-align: right;
            margin: 20px 0;
        }
        
        .salutation {
            margin: 20px 0;
        }
        
        .letter-body {
            text-align: justify;
        }
        
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 45%;
        }
        
        .signature-line {
            margin-top: 50px;
            width: 100%;
            border-top: 1px solid #000;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 12px;
            text-align: center;
        }
        
        .button-group {
            text-align: center;
            margin-top: 20px;
        }
        
        .print-btn {
            background: #2196F3;
            margin: 5px;
            width: auto;
            padding: 10px 20px;
        }
        
        .edit-btn {
            background: #FF9800;
            margin: 5px;
            width: auto;
            padding: 10px 20px;
        }
        
        hr {
            margin: 20px 0;
        }
        
        @media print {
            .form-container, .search-container, .button-group, .back-link, .edit-btn, .print-btn {
                display: none !important;
            }
            
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            
            .letter-container {
                padding: 0;
                margin: 0;
                box-shadow: none;
            }
            
            .letter {
                padding: 0;
                margin: 0;
            }
            
            @page {
                size: A4;
                margin: 2cm;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <?php if($showSearch && $showForm && !$letterData): ?>
    <!-- Search Section -->
    <div class="search-container">
        <h2>🔍 Find Student</h2>
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        
        <div class="info-text">
            💡 Search by student name. Type first name or last name.
        </div>
        
        <form method="POST">
            <div class="search-box">
                <input type="text" name="search" placeholder="Enter student name..." required autocomplete="off">
                <button type="submit" name="search_student">Search</button>
                <a href="all_weekend.php" >view all weekends</a>
            </div>
        </form>
        
        <?php if(isset($_POST['search_student']) && $searchResults->num_rows > 0): ?>
        <table class="results-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($student = $searchResults->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $student['st_id']; ?></td>
                    <td><?php echo $student['firstname'] . ' ' . $student['lastname']; ?></td>
                    <td><?php echo $student['class']; ?></td>
                   
                    <td>
                        <form method="POST">
                            <input type="hidden" name="student_id" value="<?php echo $student['st_id']; ?>">
                            <input type="hidden" name="student_name" value="<?php echo $student['firstname'] . ' ' . $student['lastname']; ?>">
                            <input type="hidden" name="class" value="<?php echo $student['class']; ?>">
                            <button type="submit" name="select_student" class="select-btn">Select</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php elseif(isset($_POST['search_student'])): ?>
        <p style="color: red; text-align: center; padding: 20px;">No student found. Try another name.</p>
        <?php endif; ?>
    </div>
    
    <?php elseif($showForm && !$letterData && isset($selectedStudent)): ?>
    <!-- Form Section after student selection -->
    <div class="form-container">
        <h2>📝 Create Weekend Letter</h2>
        <form method="POST">
            <input type="hidden" name="student_id" value="<?php echo $selectedStudent['st_id']; ?>">
            <input type="hidden" name="student_name" value="<?php echo $selectedStudent['firstname'] . ' ' . $selectedStudent['lastname']; ?>">
            <input type="hidden" name="class" value="<?php echo $selectedStudent['class']; ?>">
            
            <div class="form-group">
                <label>Student Name</label>
                <input type="text" value="<?php echo $selectedStudent['firstname'] . ' ' . $selectedStudent['lastname']; ?>" readonly style="background:#f5f5f5;">
            </div>
            
            <div class="form-group">
                <label>Class</label>
                <input type="text" value="<?php echo $selectedStudent['class']; ?>" readonly style="background:#f5f5f5;">
            </div>
            
            <div class="form-group">
                <label>Mistakes / Reasons</label>
                <textarea name="mistakes" rows="4" required placeholder="Explain the mistakes or reasons..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Punishment / Actions</label>
                <textarea name="punishment" rows="3" required placeholder="Enter punishment or actions..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Return Date</label>
                <input type="date" name="return_date" required>
            </div>
            
            <div class="form-group">
                <label>Return Time</label>
                <input type="time" name="return_time" required>
            </div>
            
            <button type="submit" name="generate_letter">Generate Letter →</button>
        </form>
        
        <form method="POST" style="margin-top: 10px;">
            <button type="submit" name="new_search" style="background: #666;">← Search Another Student</button>
        </form>
    </div>
    
    <?php elseif($letterData): ?>
    <!-- Letter Section -->
    <div class="letter-container">
        <div class="letter" id="letter">
            <div class="letter-header">
                <div class="school-name">GROUPE SCOLAIRE MUHURA</div>
                <div>B.P. 123, Muhura, Rwanda | Tel: +250 788 123 456</div>
            </div>
            
            <div class="letter-date">
                kuwa: <?php echo $letterData['current_date']; ?>
            </div>
            
            <div class="salutation">
                ku mubyeyi wa <strong><?php echo $letterData['student_name']; ?></strong>,
            </div>
            
            <div class="letter-body">
                <p>twanejejwe no kwakira umwana wanyu, <strong><?php echo $letterData['student_name']; ?></strong> wiga mumwaka wa  <?php echo $letterData['class']; ?>, mukigo cyacu cya <strong>GROUPE SCOLAIRE MUHURA</strong>.ariko tubabajwe no kubamenyesha ko kubera  amakosa akurikira</p>
                
                <p style="margin: 15px 0; padding: 10px; background: #f9f9f9; border-left: 3px solid #ff9800;">
                    <strong>✘ amakosa:</strong><br>
                    <?php echo nl2br(htmlspecialchars($letterData['mistakes'])); ?>
                </p>
                
                <p>Umwana wanyu yahawe ibihano bikurikira :</p>
                
                <p style="margin: 15px 0; padding: 10px; background: #f9f9f9; border-left: 3px solid #4CAF50;">
                    <strong>⚡ ibihano:</strong><br>
                    <?php echo nl2br(htmlspecialchars($letterData['punishment'])); ?>
                </p>
                
                <p>uyu munyeshuri ategetwe kuzagaruka kwishuri kuwa <strong><?php echo $letterData['return_date']; ?></strong> saa <strong><?php echo $letterData['return_time']; ?></strong>.kandi akaza iyi baruwa iriho umukono na kashe by'umuyobozi wumurenge akomokamo.</p>
                <br>
                <p>kandi tunabasaba kumuganiriza muri iyi minsi kugirano ahindure imyitwarire kuko nakomeza gufatirwa muri aya makosa azirukanwa burundu.</p>
                <br>
                <p>murakoze .</p>
    </div>
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div><strong>Headmaster</strong></div>
                </div>
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div><strong>Sector Leader</strong></div>
                </div>
            </div>
            
            <div class="footer">
                <hr>
                <p>umunyeshuri agomba kugarura iyi baruwa iriho umukono w'umukuru wumurenge.</p>
            </div>
        </div>
        
        <div class="button-group">
            <button onclick="window.print()" class="print-btn">🖨️ Print Letter</button>
            <form method="POST" style="display: inline;">
                <button type="submit" name="new_search" class="edit-btn">✏️ Create New</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
</div>

</body>
</html>