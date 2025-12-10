<?php
require "config.php";

$message = "";
$type = "";

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
    $type = $_GET['type'] ?? "success";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Add New Child</title>

</head>

<body>

<!-- Popup الرسالة -->
<div id="messageModal" class="<?= $type ?>">
    <?= $message ?>
</div>

<header> Add New Child</header>

<div class="form-container">
    <form action="process.php" method="POST">

        <label>Child Name</label>
        <input type="text" name="child_name" required>

        <label>Birth Date</label>
        <input type="date" name="birth_date">

        <label>Parent Name</label>
        <input type="text" name="parent_name">

        <label>Contact Phone</label>
        <input type="text" name="contact_phone">

        <label>Address</label>
        <textarea name="address"></textarea>

        <label>Vaccination Status</label>
        <select name="vaccination_status">
            <option>Vaccinated</option>
            <option>Not Vaccinated</option>
        </select>

        <label>Notes</label>
        <textarea name="notes"></textarea>

        <button type="submit" name="create" class="save-btn">Save</button>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("messageModal");

    if (modal.innerText.trim() !== "") {
        modal.style.display = "block";
        setTimeout(function () {
            modal.style.display = "none";
            window.location.href = "index.php";
        }, 2500);
    }
});
</script>

</body>
</html>
