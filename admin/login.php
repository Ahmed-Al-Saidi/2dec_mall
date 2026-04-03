<?php
session_start();
require "../config/db.php";

if(isset($_POST['login'])){
 $email = $_POST['email'];
 $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

 $stmt = $pdo->prepare(
   "SELECT * FROM users WHERE email=? AND password=? AND role='admin'"
 );
 $stmt->execute([$email,$pass]);
 $admin = $stmt->fetch();

    if(password_hash($pass, PASSWORD_DEFAULT)){
        echo "<p style='color:red'>كلمة المرور صحيحة</p>";
    }
    else{
        if(htmlspecialchars($pass)){
        echo "<p style='color:red'>كلمة المرور تحتوي على أحرف غير مسموح بها</p>";
    }else{
        echo "<p style='color:red'>كلمة المرور غير صحيحة</p>";
    }

    }
    if($email == filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo "<p style='color:red'>البريد صحيح</p>";
        }
    else{
        if(empty($email)){
        echo "<p style='color:red'>يرجى إدخال البريد</p>";
    }elseif(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)){
        echo "<p style='color:red'>يرجى إدخال بريد صحيح</p>";
    }elseif(!htmlspecialchars($email)){
        echo "<p style='color:red'>البريد يحتوي على أحرف غير مسموح بها</p>";
    }else{
        echo "<p style='color:red'>البريد غير صحيح</p>";
    }   
    }
 if($admin){
   $_SESSION['admin'] = true;
   header("location: add_product.php");
 }else{
    if(empty($email) || empty($pass)){
        $error = "يرجى ملء جميع الحقول";
 }else{
    $error = "بيانات غير صحيحة";
}
    }
    }   
?>

<link rel="stylesheet" href="../css/style.css">

<header>تسجيل دخول المدير</header>

<div class="container">
 <form method="post">
  <input type="email" name="email" placeholder="البريد" ><br><br>
  <input type="password" name="password" placeholder="كلمة المرور" ><br><br>
  <button name="login">دخول</button>
 </form>

 <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
 <br>
    <a href="../index.php">الصفحة الرئيسية</a>
</div>