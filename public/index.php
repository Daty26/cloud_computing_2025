<?php
    include('../templates/header.php');
?>
<form method="POST" action="index.php">
    <h2>Create Group poll</h2>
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
        <label for="duration" class="form-label">Expected Duration</label>
        <div class="row">
            <div class="col-md-6 mb-2">
                <div class="input-group">
                    <input type="number" class="form-control" id="duration_hours" name="duration_hours" min="0" max="12" value="1" required>
                    <span class="input-group-text">hours</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" min="0" max="59" value="0" required>
                    <span class="input-group-text">minutes</span>
                </div>
            </div>
        </div>
        <div class="form-text text-muted">Specify how long the meeting is expected to last.</div>
    </div>
    <div class="mb-3">
        <label for="option1" class="form-label">Suggested Time Option 1</label>
        <input type="datetime-local" class="form-control" id="option1" name="option1" required>
        <div class="form-text text-muted">Required</div>
    </div>

    <div class="mb-3">
        <label for="option2" class="form-label">Suggested Time Option 2 (optional)</label>
        <input type="datetime-local" class="form-control" id="option2" name="option2">
    </div>

    <div class="mb-3">
        <label for="option3" class="form-label">Suggested Time Option 3 (optional)</label>
        <input type="datetime-local" class="form-control" id="option3" name="option3">
    </div>
    <div class="button-cont">
        <button type="submit" class="btn btn-primary">Create</button>
    </div>
</form>

<?php
include('../templates/footer.php');
?>

