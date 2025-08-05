<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Form</title>
  <style>
    body {
      background-color: ;
      font-family: Tahoma;
    }
    label {
      font-size: medium;
    }
    input {
      border: 1px solid black;
      border-radius: 40px;
      padding: 6px;
      width: 90%;
      margin-bottom: 10px;
    }
    input:hover{ border:2px solid blue}
    aside {
      background-color: silver;
      border: 4px solid black;
      padding: 10px;
      width: 300px;
      margin: auto;
      text-align: center;
      font-size: 18px;
      border-radius: 12px;
    }
    table {
      background-color: silver;
      margin: 20px auto;
      border-collapse: collapse;
      width: 90%;
    }
    table, th, td {
      border: 1px solid black;
      padding: 8px;
      text-align: center;
    }
    #g{ background-color:gray; border-radius:40px}
  </style>
</head>
<body>

<?php
// الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$db = "aad";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}

// استقبال القيم
$A = $_POST['A'] ?? '';
$B = $_POST['B'] ?? '';
$C = $_POST['C'] ?? '';
$D = $_POST['D'] ?? '';

// حفظ البيانات
if (isset($_POST['save'])) {
    $sql = "INSERT INTO jop (name,number,location,extra) VALUES ('$A', '$B', '$C', '$D')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('تم الحفظ بنجاح');</script>";
    } else {

        echo "<script>alert('فشل في الإدخال');</script>";}
    }?>
<?php
// حذف البيانات
if (isset($_POST['delete']) && isset($_POST['delete_id'])) {
  $delete_id = intval($_POST['delete_id']);
  $sql = "DELETE FROM jop WHERE id = $delete_id";
  if (mysqli_query($conn, $sql)) {
    echo "<script>
      alert('تم الحذف بنجاح');
      window.location.href = window.location.href;
          </script>";
  } else {
    echo "<script>alert('فشل الحذف: " . mysqli_error($conn) . "');</script>";
  }
}
    


// استعلام لعرض البيانات
$p = mysqli_query($conn, "SELECT * FROM jop");
?>

<!-- نموذج الإدخال -->
<form method="POST">
  <aside>
    <img src="Studentlogin.png" alt="" width='300px' id='l' >
    
    <label>Student Name:</label><br>
    <input type="text" name="A"><br>

    <label>Student Number:</label><br>
    <input type="text" name="B"><br>

    <label>Student Location:</label><br>
    <input type="text" name="C"><br>

    <label>Extra Info:</label><br>
    <input type="text" name="D"><br>

    <button name="save">Save</button>
    <button name="delete">Delete</button>
  </aside>
</form> 

<!-- عرض البيانات -->
<?php if( $p && mysqli_num_rows($p)>0):?>
  
  
      
   
  <center><a href=" https://ali100840.github.io/Study5/"><button  id='g'> <h1>Next</h1></button></a></center>
<?php else: ?>
  <p style="text-align:center; color:white;">لا توجد بيانات لعرضها.</p>
<?php endif; ?>



</body>
</html>