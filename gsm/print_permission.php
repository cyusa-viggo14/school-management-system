<?php
session_start();
include 'db.php';

$permission_id = intval($_GET['id']);
$result = $conn->query("SELECT p.*, s.firstname, s.lastname, s.class 
                        FROM permission p 
                        JOIN student s ON p.st_id = s.st_id 
                        WHERE p.permission_id = $permission_id");
$p = $result->fetch_assoc();

if(!$p) {
    die("Permission not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permission Slip</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .permission-slip {
            width: 105mm;
            height: 148mm;
            background: white;
            padding: 12mm 10mm;
            margin: 0 auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            font-family: 'Times New Roman', Arial, sans-serif;
            position: relative;
        }
        
        .school-header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .school-name {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
        }
        
        .permission-title {
            font-size: 11px;
            margin-top: 5px;
        }
        
        .info-line {
            margin-bottom: 15px;
            font-size: 11px;
        }
        
        .label {
            font-weight: bold;
            display: inline-block;
            width: 65px;
        }
        
        .value {
            display: inline-block;
        }
        
        .time-group {
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
        }
        
        .time-box {
            text-align: center;
            flex: 1;
        }
        
        .time-box .label {
            font-size: 10px;
            width: auto;
            display: block;
        }
        
        .time-box .value {
            font-size: 14px;
            font-weight: bold;
            display: block;
            margin-top: 5px;
        }
        
        .signatures {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        
        .sig {
            text-align: center;
            width: 45%;
        }
        
        .sig-line {
            border-bottom: 1px solid #000;
            margin-top: 25px;
            margin-bottom: 5px;
        }
        
        .sig-label {
            font-size: 9px;
        }
        
        .footer {
            position: absolute;
            bottom: 10mm;
            left: 10mm;
            right: 10mm;
            text-align: center;
            font-size: 8px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
        
        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            z-index: 100;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .print-btn {
                display: none;
            }
            .permission-slip {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">🖨️ Print</button>
    
    <div class="permission-slip">
        <div class="school-header">
            <div class="school-name">GROUPE SCOLAIRE MUHURA</div>
            <div class="permission-title">PERMISSION SLIP</div>
        </div>
        
        <div class="info-line">
            <span class="label">Student:</span>
            <span class="value"><?php echo strtoupper(htmlspecialchars($p['firstname'] . " " . $p['lastname'])); ?></span>
        </div>
        
        <div class="info-line">
            <span class="label">Class:</span>
            <span class="value"><?php echo strtoupper($p['class']); ?></span>
        </div>
        
        <div class="info-line">
            <span class="label">Destination:</span>
            <span class="value"><?php echo strtoupper(htmlspecialchars($p['destination'])); ?></span>
        </div>
        
        <div class="info-line">
            <span class="label">Reason:</span>
            <span class="value"><?php echo htmlspecialchars($p['reason'] ?: '_____'); ?></span>
        </div>
        
        <div class="time-group">
            <div class="time-box">
                <div class="label">Going Time</div>
                <div class="value"><?php echo date('H:i', strtotime($p['out_time'])); ?></div>
            </div>
            <div class="time-box">
                <div class="label">Return Time</div>
                <div class="value"><?php echo date('H:i', strtotime($p['back_time'])); ?></div>
            </div>
        </div>
        
        <div class="info-line">
            <span class="label">Date:</span>
            <span class="value"><?php echo date('d/m/Y', strtotime($p['out_time'])); ?></span>
        </div>
        
        <div class="signatures">
            <div class="sig">
                <div class="sig-line"></div>
                <div class="sig-label">Student</div>
            </div>
            <div class="sig">
                <div class="sig-line"></div>
                <div class="sig-label">head Teacher</div>
            </div>
        </div>
        
        <div class="footer">
            Permit #<?php echo $p['permission_id']; ?> | Valid on date shown
        </div>
    </div>
</body>
</html>