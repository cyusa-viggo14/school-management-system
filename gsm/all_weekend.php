<html>
<head>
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
<?php
                include('conn.php');
                $sql="SELECT * from weekend_letters";
                $student=$conn->query($sql);
                ?>
                <?php?>
<table class="results-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>mistakes</th>
                    <th>punishments</th>
                    <th>going time</th>
                    <th>returning time</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include('conn.php');
                $sql="SELECT * from weekend_letters";
                $student=$conn->query($sql);
                ?>
                <?php while($student = $searchResults->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $student['2']; ?></td>
                    <td><?php echo $student['student_name'] . ' ' . $student['lastname']; ?></td>
                    <td><?php echo $student['class']; ?></td>
                    <td><?php echo $student['mistakes']; ?></td>
                    <td><?php echo $student['punishments']; ?></td>
                    <td><?php echo $student['created_at']; ?></td>
                    <td><?php echo $student['return_datetime']; ?></td>
                </tr>
            </tbody>
        </table>
                </html>