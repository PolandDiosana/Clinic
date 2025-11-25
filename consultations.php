<?php
require_once 'db.php';

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $patID = $_POST['patID'];
        $docID = $_POST['docID'];
        $consultDate = $_POST['consultDate'];
        $diagnosis = $_POST['diagnosis'];
        $prescription = $_POST['prescription'];
        
        $sql = "INSERT INTO Consultation (patID, docID, consultDate, diagnosis, prescription) VALUES ('$patID', '$docID', '$consultDate', '$diagnosis', '$prescription')";
        if (mysqli_query($conn, $sql)) {
            $message = 'Consultation added successfully';
            $messageType = 'success';
        } else {
            $message = 'Error adding consultation';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['update'])) {
        $consultID = $_POST['consultID'];
        $patID = $_POST['patID'];
        $docID = $_POST['docID'];
        $consultDate = $_POST['consultDate'];
        $diagnosis = $_POST['diagnosis'];
        $prescription = $_POST['prescription'];
        
        $sql = "UPDATE Consultation SET patID='$patID', docID='$docID', consultDate='$consultDate', diagnosis='$diagnosis', prescription='$prescription' WHERE consultID='$consultID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Consultation updated successfully';
            $messageType = 'success';
        } else {
            $message = 'Error updating consultation';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['delete'])) {
        $consultID = $_POST['consultID'];
        $sql = "DELETE FROM Consultation WHERE consultID='$consultID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Consultation deleted successfully';
            $messageType = 'success';
        } else {
            $message = 'Error deleting consultation';
            $messageType = 'error';
        }
    }
}

// Get consultations list
$search = isset($_GET['search']) ? $_GET['search'] : '';
$editID = isset($_GET['edit']) ? $_GET['edit'] : '';

if ($search != '') {
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName 
            FROM Consultation c 
            LEFT JOIN Patient p ON c.patID = p.patID 
            LEFT JOIN Doctor d ON c.docID = d.docID 
            WHERE c.consultID LIKE '%$search%' OR p.patFName LIKE '%$search%' OR p.patLName LIKE '%$search%' OR d.docFName LIKE '%$search%' OR d.docLName LIKE '%$search%'";
} else {
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName 
            FROM Consultation c 
            LEFT JOIN Patient p ON c.patID = p.patID 
            LEFT JOIN Doctor d ON c.docID = d.docID 
            ORDER BY c.consultDate DESC";
}

$result = mysqli_query($conn, $sql);
$consultations = array();
while ($row = mysqli_fetch_array($result)) {
    $consultations[] = $row;
}

// Get consultation for editing
$editConsultation = null;
if ($editID != '') {
    $sql = "SELECT c.*, p.patFName, p.patLName, d.docFName, d.docLName 
            FROM Consultation c 
            LEFT JOIN Patient p ON c.patID = p.patID 
            LEFT JOIN Doctor d ON c.docID = d.docID 
            WHERE c.consultID='$editID'";
    $result = mysqli_query($conn, $sql);
    $editConsultation = mysqli_fetch_array($result);
    if ($editConsultation) {
        $editConsultation['consultDate'] = date('Y-m-d\TH:i', strtotime($editConsultation['consultDate']));
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Consultations Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Consultations Management</h1>
        <a href="index.php" class="back-btn">Back to Menu</a>
        
        <h2>Add/Update Consultation</h2>
        <div class="form-section">
            <?php if ($message != ''): ?>
                <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <label>Consultation ID (Auto):</label>
                <input type="number" name="consultID" value="<?php echo isset($editConsultation['consultID']) ? $editConsultation['consultID'] : ''; ?>" readonly>
                
                <label>Patient ID:</label>
                <input type="number" name="patID" value="<?php echo isset($editConsultation['patID']) ? $editConsultation['patID'] : ''; ?>" required>
                
                <label>Doctor ID:</label>
                <input type="number" name="docID" value="<?php echo isset($editConsultation['docID']) ? $editConsultation['docID'] : ''; ?>" required>
                
                <label>Consultation Date/Time:</label>
                <input type="datetime-local" name="consultDate" value="<?php echo isset($editConsultation['consultDate']) ? $editConsultation['consultDate'] : ''; ?>" required>
                
                <label>Diagnosis:</label>
                <textarea name="diagnosis" rows="3" required><?php echo isset($editConsultation['diagnosis']) ? $editConsultation['diagnosis'] : ''; ?></textarea>
                
                <label>Prescription:</label>
                <textarea name="prescription" rows="3" required><?php echo isset($editConsultation['prescription']) ? $editConsultation['prescription'] : ''; ?></textarea>
                
                <?php if (isset($editConsultation)): ?>
                    <input type="hidden" name="consultID" value="<?php echo $editConsultation['consultID']; ?>">
                    <button type="submit" name="update">Update Consultation</button>
                    <a href="consultations.php" class="btn btn-info">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add">Add Consultation</button>
                <?php endif; ?>
            </form>
        </div>
        
        <h2>Search & View Consultations</h2>
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">
                <button type="submit">Search</button>
                <a href="consultations.php" class="btn btn-primary">View All</a>
            </form>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date/Time</th>
                <th>Diagnosis</th>
                <th>Prescription</th>
                <th>Actions</th>
            </tr>
            <?php if (count($consultations) > 0): ?>
                <?php foreach ($consultations as $consult): ?>
                    <tr>
                        <td><?php echo $consult['consultID']; ?></td>
                        <td><?php echo $consult['patFName'] . ' ' . $consult['patLName'] . ' (' . $consult['patID'] . ')'; ?></td>
                        <td><?php echo 'Dr. ' . $consult['docFName'] . ' ' . $consult['docLName'] . ' (' . $consult['docID'] . ')'; ?></td>
                        <td><?php echo $consult['consultDate']; ?></td>
                        <td><?php echo $consult['diagnosis']; ?></td>
                        <td><?php echo $consult['prescription']; ?></td>
                        <td>
                            <a href="consultations.php?edit=<?php echo $consult['consultID']; ?>" class="btn btn-info">Edit</a>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="consultID" value="<?php echo $consult['consultID']; ?>">
                                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Delete this consultation?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">No consultations found</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
