<?php
require_once 'db.php';

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $patID = $_POST['patID'];
        $patFName = $_POST['patFName'];
        $patLName = $_POST['patLName'];
        $patBDate = $_POST['patBDate'];
        $patTelNo = $_POST['patTelNo'];
        
        $sql = "INSERT INTO Patient (patID, patFName, patLName, patBDate, patTelNo) VALUES ('$patID', '$patFName', '$patLName', '$patBDate', '$patTelNo')";
        if (mysqli_query($conn, $sql)) {
            $message = 'Patient added successfully';
            $messageType = 'success';
        } else {
            $message = 'Error adding patient';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['update'])) {
        $patID = $_POST['patID'];
        $patFName = $_POST['patFName'];
        $patLName = $_POST['patLName'];
        $patBDate = $_POST['patBDate'];
        $patTelNo = $_POST['patTelNo'];
        
        $sql = "UPDATE Patient SET patFName='$patFName', patLName='$patLName', patBDate='$patBDate', patTelNo='$patTelNo' WHERE patID='$patID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Patient updated successfully';
            $messageType = 'success';
        } else {
            $message = 'Error updating patient';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['delete'])) {
        $patID = $_POST['patID'];
        $sql = "DELETE FROM Patient WHERE patID='$patID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Patient deleted successfully';
            $messageType = 'success';
        } else {
            $message = 'Error deleting patient';
            $messageType = 'error';
        }
    }
}

// Get patients list
$search = isset($_GET['search']) ? $_GET['search'] : '';
$editID = isset($_GET['edit']) ? $_GET['edit'] : '';

if ($search != '') {
    $sql = "SELECT * FROM Patient WHERE patID LIKE '%$search%' OR patFName LIKE '%$search%' OR patLName LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM Patient ORDER BY patID";
}

$result = mysqli_query($conn, $sql);
$patients = array();
while ($row = mysqli_fetch_array($result)) {
    $patients[] = $row;
}

// Get patient for editing
$editPatient = null;
if ($editID != '') {
    $sql = "SELECT * FROM Patient WHERE patID='$editID'";
    $result = mysqli_query($conn, $sql);
    $editPatient = mysqli_fetch_array($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patients Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Patients Management</h1>
        <a href="index.php" class="back-btn">Back to Menu</a>
        
        <h2>Add/Update Patient</h2>
        <div class="form-section">
            <?php if ($message != ''): ?>
                <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <label>Patient ID:</label>
                <input type="number" name="patID" value="<?php echo isset($editPatient['patID']) ? $editPatient['patID'] : ''; ?>" required <?php echo isset($editPatient) ? 'readonly' : ''; ?>>
                
                <label>First Name:</label>
                <input type="text" name="patFName" value="<?php echo isset($editPatient['patFName']) ? $editPatient['patFName'] : ''; ?>" required>
                
                <label>Last Name:</label>
                <input type="text" name="patLName" value="<?php echo isset($editPatient['patLName']) ? $editPatient['patLName'] : ''; ?>" required>
                
                <label>Birth Date:</label>
                <input type="date" name="patBDate" value="<?php echo isset($editPatient['patBDate']) ? $editPatient['patBDate'] : ''; ?>" required>
                
                <label>Telephone Number:</label>
                <input type="text" name="patTelNo" value="<?php echo isset($editPatient['patTelNo']) ? $editPatient['patTelNo'] : ''; ?>" required>
                
                <?php if (isset($editPatient)): ?>
                    <button type="submit" name="update">Update Patient</button>
                    <a href="patients.php" class="btn btn-info">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add">Add Patient</button>
                <?php endif; ?>
            </form>
        </div>
        
        <h2>Search & View Patients</h2>
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">
                <button type="submit">Search</button>
                <a href="patients.php" class="btn btn-primary">View All</a>
            </form>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Birth Date</th>
                <th>Telephone</th>
                <th>Actions</th>
            </tr>
            <?php if (count($patients) > 0): ?>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?php echo $patient['patID']; ?></td>
                        <td><?php echo $patient['patFName']; ?></td>
                        <td><?php echo $patient['patLName']; ?></td>
                        <td><?php echo $patient['patBDate']; ?></td>
                        <td><?php echo $patient['patTelNo']; ?></td>
                        <td>
                            <a href="patients.php?edit=<?php echo $patient['patID']; ?>" class="btn btn-info">Edit</a>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="patID" value="<?php echo $patient['patID']; ?>">
                                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Delete this patient?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No patients found</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
