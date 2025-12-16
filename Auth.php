
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <?php

    include("DBConnection.php");

    if(isset($_POST['register'])){
        // ?? is called nullish operator
        $name = $_POST['name'] ?? "";
        $email = $_POST['email'] ?? "";
        $password = $_POST['password'] ?? "";

        try{
            // SQL Injection
            $statement = $pdo->prepare("INSERT INTO user(name,email,password) VALUES (?,?,?)");
            $statement->execute([$name,$email,$password]);

            header("Refresh:3; url=about.php");
            echo "<div class='text-green-500 text-4xl'>Register Successful </div>";
            exit();
        }               
        catch(PDOException $e){
            echo "Error".$e;
        }
    }

    if(isset($_POST['login'])){
        $email = $_POST['email'] ?? "";
        $password = $_POST['password'] ?? "";

         try{
            // SQL Injection
            $statement = $pdo->prepare("SELECT * FROM user WHERE email='$email' and password='$password'");
            $statement->execute();
            $result = $statement->fetchAll();

            if($result){
                header("Refresh:3; url=about.php");
                echo "<div class='text-green-500 text-4xl'>Login Successful </div>";
                exit();
            }
            else{
                echo "<div class='text-green-500 text-4xl'>Login Unsuccessful </div>";
            }

        }               
        catch(PDOException $e){
            echo "Error".$e;
        }

    }
?>
</body>
</html>