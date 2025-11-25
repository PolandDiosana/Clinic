<?php
require_once 'db.php';

$message = '';
$messageType = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $docID = $_POST['docID'];
        $docFName = $_POST['docFName'];
        $docLName = $_POST['docLName'];
        $docAddress = $_POST['docAddress'];
        $docSpecial = $_POST['docSpecial'];
        
        $sql = "INSERT INTO Doctor (docID, docFName, docLName, docAddress, docSpecial) VALUES ('$docID', '$docFName', '$docLName', '$docAddress', '$docSpecial')";
        if (mysqli_query($conn, $sql)) {
            $message = 'Doctor added successfully';
            $messageType = 'success';
        } else {
            $message = 'Error adding doctor';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['update'])) {
        $docID = $_POST['docID'];
        $docFName = $_POST['docFName'];
        $docLName = $_POST['docLName'];
        $docAddress = $_POST['docAddress'];
        $docSpecial = $_POST['docSpecial'];
        
        $sql = "UPDATE Doctor SET docFName='$docFName', docLName='$docLName', docAddress='$docAddress', docSpecial='$docSpecial' WHERE docID='$docID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Doctor updated successfully';
            $messageType = 'success';
        } else {
            $message = 'Error updating doctor';
            $messageType = 'error';
        }
    }
    
    if (isset($_POST['delete'])) {
        $docID = $_POST['docID'];
        $sql = "DELETE FROM Doctor WHERE docID='$docID'";
        if (mysqli_query($conn, $sql)) {
            $message = 'Doctor deleted successfully';
            $messageType = 'success';
        } else {
            $message = 'Error deleting doctor';
            $messageType = 'error';
        }
    }
}

// Get doctors list
$search = isset($_GET['search']) ? $_GET['search'] : '';
$editID = isset($_GET['edit']) ? $_GET['edit'] : '';

if ($search != '') {
    $sql = "SELECT * FROM Doctor WHERE docID LIKE '%$search%' OR docFName LIKE '%$search%' OR docLName LIKE '%$search%' OR docSpecial LIKE '%$search%'";
} else {
    $sql = "SELECT * FROM Doctor ORDER BY docID";
}

$result = mysqli_query($conn, $sql);
$doctors = array();
while ($row = mysqli_fetch_array($result)) {
    $doctors[] = $row;
}

// Get doctor for editing
$editDoctor = null;
if ($editID != '') {
    $sql = "SELECT * FROM Doctor WHERE docID='$editID'";
    $result = mysqli_query($conn, $sql);
    $editDoctor = mysqli_fetch_array($result);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctors Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Doctors Management</h1>
        <a href="index.php" class="back-btn">Back to Menu</a>
        
        <h2>Add/Update Doctor</h2>
        <div class="form-section">
            <?php if ($message != ''): ?>
                <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <label>Doctor ID:</label>
                <input type="number" name="docID" value="<?php echo isset($editDoctor['docID']) ? $editDoctor['docID'] : ''; ?>" required <?php echo isset($editDoctor) ? 'readonly' : ''; ?>>
                
                <label>First Name:</label>
                <input type="text" name="docFName" value="<?php echo isset($editDoctor['docFName']) ? $editDoctor['docFName'] : ''; ?>" required>
                
                <label>Last Name:</label>
                <input type="text" name="docLName" value="<?php echo isset($editDoctor['docLName']) ? $editDoctor['docLName'] : ''; ?>" required>
                
                <label>Address:</label>
                <input type="text" name="docAddress" value="<?php echo isset($editDoctor['docAddress']) ? $editDoctor['docAddress'] : ''; ?>" required>
                
                <label>Specialization:</label>
                <input type="text" name="docSpecial" value="<?php echo isset($editDoctor['docSpecial']) ? $editDoctor['docSpecial'] : ''; ?>" required>
                
                <?php if (isset($editDoctor)): ?>
                    <button type="submit" name="update">Update Doctor</button>
                    <a href="doctors.php" class="btn btn-info">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add">Add Doctor</button>
                <?php endif; ?>
            </form>
        </div>
        
        <h2>Search & View Doctors</h2>
        <div class="search-box">
            <form method="GET">
                <input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">
                <button type="submit">Search</button>
                <a href="doctors.php" class="btn btn-primary">View All</a>
            </form>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Address</th>
                <th>Specialization</th>
                <th>Actions</th>
            </tr>
            <?php if (count($doctors) > 0): ?>
                <?php foreach ($doctors as $doctor): ?>
                    <tr>
                        <td><?php echo $doctor['docID']; ?></td>
                        <td><?php echo $doctor['docFName']; ?></td>
                        <td><?php echo $doctor['docLName']; ?></td>
                        <td><?php echo $doctor['docAddress']; ?></td>
                        <td><?php echo $doctor['docSpecial']; ?></td>
                        <td>
                            <a href="doctors.php?edit=<?php echo $doctor['docID']; ?>" class="btn btn-info">Edit</a>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="docID" value="<?php echo $doctor['docID']; ?>">
                                <button type="submit" name="delete" class="btn btn-danger" onclick="return confirm('Delete this doctor?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No doctors found</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
