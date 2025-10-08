<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<?php
if (isset($_POST['submit'])) {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['mobile']);
    $gender = $_POST['gender'];
    $state    = $_POST['state'];
    $district = $_POST['district'];
    $file     = $_FILES['document'];

    if (empty($name) || empty($email) || empty($mobile) || empty($state) || empty($district) || empty($file['name'])) {
        echo "<div class='alert alert-danger'>All fields are required</div>";
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        echo "<div class='alert alert-danger'>Mobile must be 10 digits</div>";
    } elseif ($file['type'] != "application/pdf") {
        echo "<div class='alert alert-danger'>Only PDF files allowed</div>";
    } else {
        $docName = time() . "_" . basename($file["name"]);
        $target  = "uploads/" . $docName;
        move_uploaded_file($file["tmp_name"], $target);

        $sql = "INSERT INTO users (name,email,mobile,gender,state_id,district_id,document) 
                VALUES ('$name','$email','$mobile','$gender','$state','$district','$docName')";
        if ($conn->query($sql)) {
            header("Location: index.php?msg=User Added Successfully");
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
  if (!file) {
    alert("Please upload a document");
    return false;
  }
  if (file.type !== "application/pdf") {
    alert("Only PDF files are allowed");
    return false;
  }
  if (file.size > 1 * 1024 * 1024) { // 5 MB in bytes
    alert("File size must be less than or equal to 5 MB");
    return false;
  }
  return true;
}

    </script>
<div class="card p-4">
  <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <!-- <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" id="name" class="form-control" >
    </div> -->
    <div class="mb-3">
  <label for="name" class="form-label">Name</label>
  <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"
   autocomplete="off" >
  <div id="nameList" class="list-group"></div>
</div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" id="email" class="form-control" >
    </div>
    <div class="mb-3">
      <label>Mobile</label>
      <input type="text" id="mobile" name="mobile" maxlength="10" pattern="[0-9]*"
       oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="form-control">

    </div>
    <div class="mb-3">
  <label>Gender</label><br>
  <input type="radio" name="gender" value="Male" > Male
  <input type="radio" name="gender" value="Female" > Female
</div>

    <div class="mb-3">
      <label>State</label>
      <select name="state" id="state" class="form-select" >
        <option value="">Select State</option>
        <?php
          $states = $conn->query("SELECT * FROM state");
          while($s = $states->fetch_assoc()) {
            echo "<option value='{$s['id']}'>{$s['name']}</option>";
          }
        ?>
      </select>
    </div>
    <div class="mb-3">
      <label>District</label>
      <select name="district" id="district" class="form-select" >
        <option value="">Select District</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Upload Document (PDF)</label>
      <input type="file" name="document" id="document" 
      class="form-control" accept="application/pdf" >
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Add User</button>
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

$('#name').keyup(function(){
  var query = $(this).val();
  if(query != '') {
    $.post("fetch_names.php", { query: query }, function(data){
      $('#nameList').fadeIn();
      $('#nameList').html(data);
    });
  } else {
    $('#nameList').fadeOut();
    $('#nameList').html("");
  }
});

// When user clicks a suggestion
$(document).on('click', '.nameItem', function(e){
  e.preventDefault(); // prevent link reload if using <a>
  $('#name').val($(this).text()); // set textbox value
  $('#nameList').fadeOut();       // hide suggestion box
});


</script>

<?php include 'footer.php'; ?>
