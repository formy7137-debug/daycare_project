<?php
require "config.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM children WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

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
    <title>Edit Child Data</title>

 
</head>

<body>

    <!-- Popup الرسالة -->
    <div id="messageModal" class="<?= $type ?>">
        <?= $message ?>
    </div>

    <header>Edit Child Information</header>

    <div class="form-container">
        <form action="process.php" method="POST">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <label>Child Name</label>
            <input type="text" name="child_name" value="<?= $data['child_name'] ?>" required>

            <label>Birth Date</label>
            <input type="date" name="birth_date" value="<?= $data['birth_date'] ?>">

            <label>Parent Name</label>
            <input type="text" name="parent_name" value="<?= $data['parent_name'] ?>">

            <label>Contact Phone</label>
            <input type="text" name="contact_phone" value="<?= $data['contact_phone'] ?>">

            <label>Address</label>
            <textarea name="address"><?= $data['address'] ?></textarea>

            <label>Vaccination Status</label>
            <select name="vaccination_status">
                <option <?= $data['vaccination_status'] == "Vaccinated" ? "selected" : "" ?>>Vaccinated</option>
                <option <?= $data['vaccination_status'] == "Not Vaccinated" ? "selected" : "" ?>>Not Vaccinated</option>
            </select>

            <label>Notes</label>
            <textarea name="notes"><?= $data['notes'] ?></textarea>

            <button type="submit" name="update" class="save-btn">Update</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modal = document.getElementById("messageModal");

            if (modal.innerText.trim() !== "") {
                modal.style.display = "block";
                setTimeout(function() {
                    modal.style.display = "none";
                    window.location.href = "index.php";
                }, 2500);
            }
        });
    </script>

</body>

</html>