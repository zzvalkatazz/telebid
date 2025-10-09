<?php
session_start();
require_once("./db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: user_login.php");
    exit();
}

$stmt=$conn->prepare("SELECT Username,Email FROM users Where id=:id");
$stmt->bindParam(":id",$_SESSION['user_id'],PDO::PARAM_INT);
$stmt->execute();
$user=$stmt->fetch(PDO::FETCH_ASSOC);

$errors=[];
$success="";

if($_SERVER["REQUEST_METHOD"]=="POST")
{
    function secure_input($data)
    {
         $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $newUsername = secure_input($_POST['newUsername']?? '');
    $currentPassword = $_POST['currentPassword']?? '';
    $newPassword = $_POST['newPassword']?? '';
    $confirmPassword = $_POST['confirmPassword']?? '';

    if(empty($currentPassword))
    {
        $errors[]="Моля въведете настоящата си парола.";
    }
    else
    {
        $stmt=$conn->prepare("SELECT Password FROM users WHERE id=:id");
        $stmt->bindParam(':id',$_SESSION['user_id'],PDO::PARAM_INT);
        $stmt->execute();
        $row=$stmt->fetch(PDO::FETCH_ASSOC);

        if(!$row || !password_verify($currentPassword,$row['Password']))
        {
            $errors[]="Текущата парола е грешна.";
        }
    }

    if(!empty($newUsername))
    {
        if(mb_strlen($newUsername)<3 || mb_strlen($newUsername)>40)
        {
            $errors[] ="Потребителското име трябва да е между 3 и 40 символа.";
        }
        else
        {
            $stmt=$conn->prepare("SELECT id FROM users WHERE Username=:username AND id <> :id");
            $stmt->execute([':username'=>$newUsername,':id' =>$_SESSION['user_id']]);
            
            if($stmt->rowCount()>0)
            {
                $errors[]="Потребителското име вече се използва.";
            }
            
        }
    }
    if(!empty($newPassword) || !empty($confirmPassword))
    {
        if(mb_strlen($newPassword)<6)
        {
            $errors[]="Паролата трябва да е поне с 6 символа.";
        }
        if($newPassword !==$confirmPassword)
        {
            $errors[]="Новата парола и потвърждемието не съвпадат.";
        }
    }
    if(empty($errors))
    {
        $updateFields=[];
        $params=[':id'=>$_SESSION['user_id']];
    

     if(!empty($newUsername) && $newUsername != $user['Username'])
     {
        $updateFields[]="Username=:username";
        $params[":username"] = $newUsername;
     }

     if(!empty($newPassword))
     {
        $updateFields[]="Password=:password";
        $params[':password'] = password_hash($newPassword,PASSWORD_DEFAULT);
     }

     if(!empty($updateFields))
     {
        $sql = "UPDATE users SET " . implode(", ",$updateFields) . " WHERE id = :id";
         $stmt = $conn->prepare($sql);
         $stmt->execute($params);

        $success="Промените са запазени.";

        if(isset($params[':username']))
        {
            $_SESSION['username']=$newUsername;
        }
     }
        else
        {
            $success = "Няма промени за запазване.";
        }
     }
}
?>
 <!DOCTYPE html>
    <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/login_and_registration.css">
    <title>Промяна на парола</title>
        <?php if($errors): ?>
     <ul style="color:#8B0000; padding-left:18px;">
        <?php foreach($errors as $e) echo "<li>$e</li>"; ?>
     </ul>
    <?php endif; ?>

    <?php if($success): ?>
     <p style="color:#2e7d32;"><?=$success ?></p>
    <?php endif; ?>
    <style>
        body {
            background-color: #FFFFFF; 
            background-image: url('./2076f4df-b05a-40d6-a0ac-fdb9f3edc526.jpg'); 
            background-size: 47%; 
            background-position: center center; 
            background-repeat: no-repeat;
            background-attachment: fixed;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif; 
        }

        .login-container {
            background-color:rgba(255, 255, 255, 0.9); 
            padding: 20px;
            border-radius: 10px;
            max-width: 400px;
            margin: 50px auto; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
        }
    </style>
    </head>
    <body>
<div class="login-container">
            <h2>Промяна</h2>

 
 <form method = "post" action="">
    <label>Текущ имейл:</label>
    <input type="text" value="<?=htmlspecialchars($user['Email']) ?>" disabled>

    <label>Текущo име:</label>
    <input type="text" value="<?=htmlspecialchars($user['Username']) ?>" disabled>

    <label>Ново потребителско име(по желание):</label>
    <input type="text" name="newUsername" placeholder="Ново име">

    <label>Текуща парола<span style="color:red">*</span>:</label>
    <input type="password" name="currentPassword" required>

   <label>Нова парола (по желание):</label>
   <input type ="password" name="newPassword" placeholder="Нова парола">

   <label>Потвърди новата парола:</label>
   <input type = "password" name="confirmPassword" placeholder="Потвърди">

   <input type="submit" value="Запази промените"> 
  </form>

   <p><a href="user_login.php"> Назад</a></p>
   <p><a href="user_logout.php">Изход</a></p>
  </div>
 </body>
</html>


