<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>GYM registration form</title>
    <style>

    </style>
    <script>
        function validateForm(){
            let name=document.forms["gymForm"]["name"].value;
            let email=document.forms["gymForm"]["email"].value;
            let age=document.forms["gymForm"]["age"].value;
            let mobile=document.forms["gymForm"]["mobile"].value;

            if(name==""||email==""||age==""){
                alert("Please enter the empty details");
                return false;
            }

            let emailPattern=/^[^]+@[^]+\.[a-z]{2,3}$/;

            if(!email.match(emailPattern)){
                alert("Please enter valid email");
                return false;
            }

            if mobilePattern=/^[0-9]{10}$/;

            if(!mobile.match(mobilePattern)){
                alert("please enter 10 digit mobile number");
                return false;
            }

            return true;

        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Gym registration form</h2>
        <form name="gymForm" method="POST" onsubmit="validateForm()">
        name:<input type="text" name="name" ><br><br>
        email:<input type="text" name="email" ><br><br>
        mobile:<input type="number" name="mobile" ><br><br>
        age:<input type="number" name="age" ><br><br>

        <input type="submit" value="Register">
        </form>

    <div class="box">
        <?php
        echo"Membership plans!!!";
        $menu=array(
            "1 month membership=10% off",
            "3 month membership=20% off",
            "6 month membership=30% off",
            "1 year membership=50% off",
            
        );

        echo"<ul>";
        foreach($menu as $item){
        echo"<li>$item</li>";
        }
        echo"/<ul>";

       if($_SERVER["REQUEST_METHOD"]=="POST"){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $mobile=$_POST['mobile'];
        $age=$_POST['age'];

        echo"<div class='result'>";
        echo"<h2>registration details</h2> ";
        echo"name:$name<br>";
        echo"email:$email<br>";
        echo"mobile:$mobile<br>";
        echo" age:$age";
       }
       echo"</div>";

      ?>
</div>
</div>
</body>
</html>