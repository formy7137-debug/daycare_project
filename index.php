<?php
require "config.php";

// Display records
$stmt = $pdo->query("SELECT * FROM children ORDER BY id DESC");
$children = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Age calculation function
function calcAge($birth_date) {
    if (!$birth_date) return "Not specified";
    $today = new DateTime();
    $dob   = new DateTime($birth_date);
    $age   = $today->diff($dob);
    return $age->y . " years and " . $age->m . " months";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Children List</title>
</head>
<body>

<header>  List of Children Registered in the Nursery </header>

<a href="add.php" class="add-btn">+ Add New Child</a>

<div class="table-container">
<table>
    <tr>
        <th>ID</th>
        <th>Child Name</th>
        <th>Age</th>
        <th>Parent Name</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Vaccination</th>
        <th>Actions</th>
    </tr>

 <?php foreach ($children as $i => $c): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= $c['child_name'] ?></td>
    <td><?= calcAge($c['birth_date']) ?></td>
    <td><?= $c['parent_name'] ?></td>
    <td><?= $c['contact_phone'] ?></td>
    <td><?= $c['address'] ?></td>
    <td><?= $c['vaccination_status'] ?></td>
    <td>
        <a class="edit-btn" href="edit.php?id=<?= $c['id'] ?>">Edit</a>
        <a class="delete-btn" href="process.php?delete=<?= $c['id'] ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>



</body>
</html>
