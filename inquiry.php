<?php
require_once 'db.php';

$results = array();
$title = '';
$count = 0;

// Handle inquiries
if (isset($_GET['query'])) {
    if ($_GET['query'] == 'doctors_specialization' && isset($_GET['specialization']) && $_GET['specialization'] != '') {
        $specialization = $_GET['specialization'];
        $sql = "SELECT * FROM Doctor WHERE docSpecial LIKE '%$specialization%'";
        $result = mysqli_query($conn, $sql);
        $results = array();
        while ($row = mysqli_fetch_array($result)) {
            $results[] = $row;
        }
        
        $sql2 = "SELECT COUNT(*) as total FROM Doctor WHERE docSpecial LIKE '%$specialization%'";
        $result2 = mysqli_query($conn, $sql2);
        $row = mysqli_fetch_array($result2);
        $count = $row['total'];
        $title = "Doctors with Specialization: $specialization";
    }
    
    if ($_GET['query'] == 'patients_age' && isset($_GET['minAge']) && isset($_GET['maxAge'])) {
        $minAge = $_GET['minAge'];
        $maxAge = $_GET['maxAge'];
        $sql = "SELECT *, YEAR(CURDATE()) - YEAR(patBDate) - (DATE_FORMAT(CURDATE(), '%m%d') < DATE_FORMAT(patBDate, '%m%d')) as age
                FROM Patient 
                WHERE YEAR(CURDATE()) - YEAR(patBDate) - (DATE_FORMAT(CURDATE(), '%m%d') < DATE_FORMAT(patBDate, '%m%d')) BETWEEN $minAge AND $maxAge";
        $result = mysqli_query($conn, $sql);
        $results = array();
        while ($row = mysqli_fetch_array($result)) {
            $results[] = $row;
        }
        
        $sql2 = "SELECT COUNT(*) as total FROM Patient 
                 WHERE YEAR(CURDATE()) - YEAR(patBDate) - (DATE_FORMAT(CURDATE(), '%m%d') < DATE_FORMAT(patBDate, '%m%d')) BETWEEN $minAge AND $maxAge";
        $result2 = mysqli_query($conn, $sql2);
        $row = mysqli_fetch_array($result2);
        $count = $row['total'];
        $title = "Patients aged $minAge to $maxAge years";
    }
    
    if ($_GET['query'] == 'consultations_patient' && isset($_GET['patID']) && $_GET['patID'] != '') {
        $patID = $_GET['patID'];
        $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName
                FROM Consultation c 
                LEFT JOIN Patient p ON c.patID = p.patID 
                LEFT JOIN Doctor d ON c.docID = d.docID 
                WHERE c.patID = $patID";
        $result = mysqli_query($conn, $sql);
        $results = array();
        while ($row = mysqli_fetch_array($result)) {
            $results[] = $row;
        }
        
        $sql2 = "SELECT COUNT(*) as total FROM Consultation WHERE patID = $patID";
        $result2 = mysqli_query($conn, $sql2);
        $row = mysqli_fetch_array($result2);
        $count = $row['total'];
        $title = "Consultations for Patient ID: $patID";
    }
    
    if ($_GET['query'] == 'consultations_doctor' && isset($_GET['docID']) && $_GET['docID'] != '') {
        $docID = $_GET['docID'];
        $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName
                FROM Consultation c 
                LEFT JOIN Patient p ON c.patID = p.patID 
                LEFT JOIN Doctor d ON c.docID = d.docID 
                WHERE c.docID = $docID";
        $result = mysqli_query($conn, $sql);
        $results = array();
        while ($row = mysqli_fetch_array($result)) {
            $results[] = $row;
        }
        
        $sql2 = "SELECT COUNT(*) as total FROM Consultation WHERE docID = $docID";
        $result2 = mysqli_query($conn, $sql2);
        $row = mysqli_fetch_array($result2);
        $count = $row['total'];
        $title = "Consultations for Doctor ID: $docID";
    }
    
    if ($_GET['query'] == 'consultations_date' && isset($_GET['startDate']) && isset($_GET['endDate']) && $_GET['startDate'] != '' && $_GET['endDate'] != '') {
        $startDate = $_GET['startDate'];
        $endDate = $_GET['endDate'];
        $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName
                FROM Consultation c 
                LEFT JOIN Patient p ON c.patID = p.patID 
                LEFT JOIN Doctor d ON c.docID = d.docID 
                WHERE DATE(c.consultDate) BETWEEN '$startDate' AND '$endDate'";
        $result = mysqli_query($conn, $sql);
        $results = array();
        while ($row = mysqli_fetch_array($result)) {
            $results[] = $row;
        }
        
        $sql2 = "SELECT COUNT(*) as total FROM Consultation WHERE DATE(consultDate) BETWEEN '$startDate' AND '$endDate'";
        $result2 = mysqli_query($conn, $sql2);
        $row = mysqli_fetch_array($result2);
        $count = $row['total'];
        $title = "Consultations from $startDate to $endDate";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consultations Inquiry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Consultations Inquiry</h1>
        <a href="index.php" class="back-btn">Back to Menu</a>
        
        <h2>Search Queries</h2>
        
        <div class="inquiry-box">
            <h3>1. Doctors by Specialization</h3>
            <form method="GET">
                <input type="hidden" name="query" value="doctors_specialization">
                <input type="text" name="specialization" placeholder="Enter specialization" required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <div class="inquiry-box">
            <h3>2. Patients by Age Range</h3>
            <form method="GET">
                <input type="hidden" name="query" value="patients_age">
                <input type="number" name="minAge" placeholder="Min Age" required>
                <input type="number" name="maxAge" placeholder="Max Age" required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <div class="inquiry-box">
            <h3>3. Consultations by Patient ID</h3>
            <form method="GET">
                <input type="hidden" name="query" value="consultations_patient">
                <input type="number" name="patID" placeholder="Enter Patient ID" required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <div class="inquiry-box">
            <h3>4. Consultations by Doctor ID</h3>
            <form method="GET">
                <input type="hidden" name="query" value="consultations_doctor">
                <input type="number" name="docID" placeholder="Enter Doctor ID" required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <div class="inquiry-box">
            <h3>5. Consultations by Date Range</h3>
            <form method="GET">
                <input type="hidden" name="query" value="consultations_date">
                <input type="date" name="startDate" required>
                <input type="date" name="endDate" required>
                <button type="submit">Search</button>
            </form>
        </div>
        
        <h2>Results</h2>
        <?php if ($title != ''): ?>
            <div class="message success">
                <strong><?php echo $title; ?></strong> - Total Count: <?php echo $count; ?>
            </div>
        <?php endif; ?>
        
        <table>
            <?php if (count($results) > 0): ?>
                <?php 
                $headers = array_keys($results[0]);
                $headers = array_filter($headers, function($h) { return $h != 'count' && $h != 'age'; });
                ?>
                <tr>
                    <?php foreach ($headers as $header): ?>
                        <th><?php echo $header; ?></th>
                    <?php endforeach; ?>
                </tr>
                <?php foreach ($results as $result): ?>
                    <tr>
                        <?php foreach ($headers as $header): ?>
                            <td><?php echo isset($result[$header]) ? $result[$header] : ''; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <th>Results</th>
                </tr>
                <tr>
                    <td>Select a query above to see results</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
