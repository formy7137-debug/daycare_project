<?php
require "config.php";

function go($msg, $type = "success") {
    $from = $_SERVER['HTTP_REFERER'];

    // إذا الرابط يحتوي على ?
    if (strpos($from, '?') !== false) {
        $url = $from . "&msg=" . urlencode($msg) . "&type=" . $type;
    } else {
        $url = $from . "?msg=" . urlencode($msg) . "&type=" . $type;
    }

    header("Location: $url");
    exit;
}

/* 1 — إضافة */
if (isset($_POST['create'])) {
    $sql = "INSERT INTO children (child_name, birth_date, parent_name, contact_phone, address, vaccination_status, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        $_POST['child_name'], $_POST['birth_date'], $_POST['parent_name'],
        $_POST['contact_phone'], $_POST['address'], $_POST['vaccination_status'], $_POST['notes']
    ])) {
        go("Child added successfully ✔", "success");
    } else {
        go("Failed to add record ✖", "error");
    }
}

/* 2 — تعديل */
if (isset($_POST['update'])) {
    $sql = "UPDATE children SET child_name=?, birth_date=?, parent_name=?, contact_phone=?, address=?, vaccination_status=?, notes=? WHERE id=?";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([
        $_POST['child_name'], $_POST['birth_date'], $_POST['parent_name'],
        $_POST['contact_phone'], $_POST['address'], $_POST['vaccination_status'],
        $_POST['notes'], $_POST['id']
    ])) {
        go("Data updated successfully ✔", "success");
    } else {
        go("Failed to update record ✖", "error");
    }
}

/* 3 — حذف */
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM children WHERE id=?");

    if ($stmt->execute([$_GET['delete']])) {
        go("Record deleted ✔", "success");
    } else {
        go("Failed to delete record ✖", "error");
    }
}
