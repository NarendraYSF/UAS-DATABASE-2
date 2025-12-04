<?php
/**
 * Member Form (Add/Edit)
 * Library Management System
 */

$pageTitle = 'Member Form';
require_once '../config/database.php';
require_once '../includes/header.php';

$isEdit = isset($_GET['id']);
$memberId = $_GET['id'] ?? null;
$member = null;

// Get member data for edit
if ($isEdit) {
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("SELECT * FROM members WHERE member_id = :id");
        $stmt->bindParam(':id', $memberId);
        $stmt->execute();
        $member = $stmt->fetch();
        
        if (!$member) {
            setFlashMessage('danger', 'Member not found.');
            header('Location: members.php');
            exit();
        }
    } catch (PDOException $e) {
        setFlashMessage('danger', 'Error: ' . $e->getMessage());
    }
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberCode = trim($_POST['member_code']);
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $dateOfBirth = $_POST['date_of_birth'];
    $gender = $_POST['gender'];
    $joinDate = $_POST['join_date'];
    $expiryDate = $_POST['expiry_date'];
    $status = $_POST['status'];
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        if ($isEdit) {
            // Update existing member
            $stmt = $conn->prepare("
                UPDATE members SET 
                    member_code = :member_code,
                    full_name = :full_name,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    date_of_birth = :date_of_birth,
                    gender = :gender,
                    join_date = :join_date,
                    expiry_date = :expiry_date,
                    status = :status
                WHERE member_id = :id
            ");
            $stmt->bindParam(':id', $memberId);
        } else {
            // Insert new member
            $stmt = $conn->prepare("
                INSERT INTO members (member_code, full_name, email, phone, address, date_of_birth, gender, join_date, expiry_date, status)
                VALUES (:member_code, :full_name, :email, :phone, :address, :date_of_birth, :gender, :join_date, :expiry_date, :status)
            ");
        }
        
        $stmt->bindParam(':member_code', $memberCode);
        $stmt->bindParam(':full_name', $fullName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':date_of_birth', $dateOfBirth);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':join_date', $joinDate);
        $stmt->bindParam(':expiry_date', $expiryDate);
        $stmt->bindParam(':status', $status);
        
        if ($stmt->execute()) {
            $message = $isEdit ? 'Member updated successfully!' : 'Member added successfully!';
            setFlashMessage('success', $message);
            header('Location: members.php');
            exit();
        }
    } catch (PDOException $e) {
        setFlashMessage('danger', 'Error: ' . $e->getMessage());
    }
}
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person-plus"></i> <?php echo $isEdit ? 'Edit Member' : 'Add New Member'; ?></h2>
            <a href="members.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-earmark-text"></i> Member Information
            </div>
            <div class="card-body">
                <form method="POST" action="" data-validation="true">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="member_code" class="form-label">Member Code <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="member_code" name="member_code" 
                                       value="<?php echo $member['member_code'] ?? ''; ?>" required
                                       <?php echo $isEdit ? 'readonly' : ''; ?>>
                                <?php if (!$isEdit): ?>
                                <button type="button" class="btn btn-outline-secondary" id="generateMemberCode">
                                    <i class="bi bi-arrow-clockwise"></i> Generate
                                </button>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted">Unique member identification code</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo $member['full_name'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?php echo $member['email'] ?? ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" 
                                   value="<?php echo $member['phone'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="3"><?php echo $member['address'] ?? ''; ?></textarea>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                   value="<?php echo $member['date_of_birth'] ?? ''; ?>">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="Male" <?php echo ($member['gender'] ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($member['gender'] ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($member['gender'] ?? 'Other') === 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="join_date" class="form-label">Join Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="join_date" name="join_date" 
                                   value="<?php echo $member['join_date'] ?? date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="expiry_date" class="form-label">Expiry Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="expiry_date" name="expiry_date" 
                                   value="<?php echo $member['expiry_date'] ?? date('Y-m-d', strtotime('+1 year')); ?>" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="active" <?php echo ($member['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($member['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                <option value="suspended" <?php echo ($member['status'] ?? '') === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                            </select>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <a href="members.php" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> <?php echo $isEdit ? 'Update' : 'Save'; ?> Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>



