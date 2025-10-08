<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<?php
// Get user ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?msg=Invalid User ID");
    exit;
}
$id = intval($_GET['id']);

// Fetch user details
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if (!$user) {
    header("Location: index.php?msg=User not found");
    exit;
}

// Handle form submission
if (isset($_POST['update'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['mobile']);
    $state    = $_POST['state'];
    $district = $_POST['district'];
    $file     = $_FILES['document'];
$gender = $_POST['gender'];
    if (empty($name) || empty($email) || empty($mobile) || empty($state) || empty($district)) {
        echo "<div class='alert alert-danger'>All fields are required</div>";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        echo "<div class='alert alert-danger'>Mobile must be 10 digits</div>";
    } else {
        $docName = $user['document']; // keep old file by default

        // Check if new file uploaded
        if (!empty($file['name'])) {
            if ($file['type'] != "application/pdf") {
                echo "<div class='alert alert-danger'>Only PDF files allowed</div>";
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                echo "<div class='alert alert-danger'>File size must be <= 5MB</div>";
            } else {
                $docName = time() . "_" . basename($file["name"]);
                $target  = "uploads/" . $docName;
                move_uploaded_file($file["tmp_name"], $target);

                // Delete old file if exists
                if (!empty($user['document']) && file_exists("uploads/" . $user['document'])) {
                    unlink("uploads/" . $user['document']);
                }
            }
        }

        $sql = "UPDATE users 
                SET name='$name', email='$email', mobile='$mobile', gender='$gender',
                    state_id='$state', district_id='$district', document='$docName' 
                WHERE id=$id";

        if ($conn->query($sql)) {
            header("Location: index.php?msg=User Updated Successfully");
            exit;
        } else {
            echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<script>
function validateForm() {
  let name = document.getElementById("name").value.trim();
  let email = document.getElementById("email").value.trim();
  let mobile = document.getElementById("mobile").value.trim();
  let state = document.getElementById("state").value;
  let district = document.getElementById("district").value;
  let file = document.getElementById("document").files[0];

  if (name === "") {
    alert("Name is required");
    return false;
  }
  if (email === "") {
    alert("Email is required");
    return false;
  }
  if (mobile === "") {
    alert("Mobile number is required");
    return false;
  }
  if (!/^[0-9]{10}$/.test(mobile)) {
    alert("Mobile number must be 10 digits");
    return false;
  }
  if (state === "") {
    alert("Please select a state");
    return false;
  }
  if (district === "") {
    alert("Please select a district");
    return false;
  }
  if (file) {
    if (file.type !== "application/pdf") {
      alert("Only PDF files are allowed");
      return false;
    }
    if (file.size > 5 * 1024 * 1024) {
      alert("File size must be less than or equal to 5 MB");
      return false;
    }
  }
  return true;
}
</script>

<div class="card p-4">
  <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>">
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>">
    </div>
    <div class="mb-3">
      <label>Mobile</label>
      <input type="text" id="mobile" name="mobile" maxlength="10" pattern="[0-9]*"
       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
       class="form-control" value="<?= htmlspecialchars($user['mobile']) ?>">
    </div>
    <div class="mb-3">
  <label>Gender</label><br>
  <input type="radio" name="gender" value="Male" <?= ($user['gender'] == 'Male') ? 'checked' : '' ?>> Male
  <input type="radio" name="gender" value="Female" <?= ($user['gender'] == 'Female') ? 'checked' : '' ?>> Female
</div>

    <div class="mb-3">
      <label>State</label>
      <select name="state" id="state" class="form-select">
        <option value="">Select State</option>
        <?php
          $states = $conn->query("SELECT * FROM state");
          while($s = $states->fetch_assoc()) {
            $selected = ($s['id'] == $user['state_id']) ? "selected" : "";
            echo "<option value='{$s['id']}' $selected>{$s['name']}</option>";
          }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>District</label>
      <select name="district" id="district" class="form-select">
        <option value="">Select District</option>
        <?php
           $districts = $conn->query("SELECT * FROM districts WHERE state_id=" . intval($user['state_id']));
          while($d = $districts->fetch_assoc()) {
            $selected = ($d['id'] == $user['district_id']) ? "selected" : "";
            echo "<option value='{$d['id']}' $selected>{$d['name']}</option>";
          }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>Upload Document (PDF)</label>
      <input type="file" name="document" id="document" class="form-control" accept="application/pdf">
      <?php if (!empty($user['document'])): ?>
        <p class="mt-2">Current: <a href="uploads/<?= $user['document'] ?>" target="_blank"><?= $user['document'] ?></a></p>
      <?php endif; ?>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update User</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
  </form>
</div>

<script>
  $("#state").on("change", function() {
    var state_id = $(this).val();
    $.post("get_districts.php", {state_id: state_id}, function(data) {
      $("#district").html(data);
    });
  });
</script>

<?php include 'footer.php'; ?>
