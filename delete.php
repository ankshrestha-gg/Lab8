<?php
require_once './includes/header.php';
require_once './db/conn.php';

$deleted = null;
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = trim($_POST['client_id'] ?? '');
    if ($raw === '' || !ctype_digit($raw)) {
        $deleted = false;
        $message = 'Please provide a valid numeric client_id.';
    } else {
        $client_id = (int)$raw;

        // prepared delete
        $stmt = $conn->prepare('DELETE FROM client_info WHERE client_id = ?');
        if (!$stmt) {
            $deleted = false;
            $message = 'Prepare failed: ' . htmlspecialchars($conn->error);
        } else {
            $stmt->bind_param('i', $client_id);
            $stmt->execute();
            if ($stmt->affected_rows > 0) {
                $deleted = true;
                $message = "Record with client_id {$client_id} was deleted.";
            } else {
                $deleted = false;
                $message = "No record found with client_id {$client_id}.";
            }
            $stmt->close();
        }
    }
}
?>
<div class="container mt-4">
  <?php if ($deleted === true): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
  <?php elseif ($deleted === false): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
  <?php else: ?>
    <div class="alert alert-info">Use the form on the previous page to delete a record by client_id.</div>
  <?php endif; ?>

  <a href="index.php" class="btn btn-secondary me-2">Back</a>
  <a href="viewrecords.php" class="btn btn-info">View Records</a>
</div>
<?php require_once './includes/footer.php'; ?>