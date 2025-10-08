<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><?= $_GET['msg']; ?></div>
<?php endif; ?>

<a href="create.php" class="btn btn-success mb-3">+ Add New User</a>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Mobile</th>
      <th>Gender</th>
      <th>State</th>
      <th>District</th>
      <th>Document</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php
  $sql = "SELECT u.*, s.name AS state_name, d.name AS district_name 
          FROM users u
          JOIN state s ON u.state_id = s.id
          JOIN districts d ON u.district_id = d.id
          ORDER BY u.id DESC";
  $result = $conn->query($sql);

  while ($row = $result->fetch_assoc()):
  ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['mobile'] ?></td>
      <td><?= $row['gender'] ?></td>
      <td><?= $row['state_name'] ?></td>
      <td><?= $row['district_name'] ?></td>
      <td><a href="uploads/<?= $row['document'] ?>" target="_blank">View PDF</a></td>
      <td>
        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user?')">Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>

<?php include 'footer.php'; ?>
