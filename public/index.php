<?php
    include('../templates/header.php');
?>
<form method="POST" action="index.php">
    <div class="mb-3">
        <label class="form-label">Your Name</label>
        <input type="text" class="form-control" name="creator" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Title for the meeting</label>
        <input type="text" class="form-control" name="title" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description (optional)</label>
        <textarea class="form-control" name="description" placeholder="Briefly describe the meeting goal"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Location (optional)</label>
        <input type="text" class="form-control" name="location">
    </div>
    <div class="mb-3">
        <label class="form-label">Date and time for the meeting</label>
        <input type="datetime-local" class="form-control" name="date" required>
    </div>
    <button type="submit" class="btn btn-primary">Create</button>
</form>

<?php
include('../templates/footer.php');
?>

