<?php include 'views/header.php'; ?>
        <div class="registration-form">
            <p class="title">Register</p>
        <form action=" models/register_account.php" method="POST">
           <label for ="email">  Email </label>
            <input type="email" id="email" name="email" placeholder="czelle@gmail.com">
          <label for ="Firstname">  Firstname </label>
            <input type="text" id="firstname" name="firstname" placeholder="Czelle">
          <label for ="Lastname">  Lastname </label>
            <input type="text" id="lastname" name="lastname" placeholder="Gesite">
         <label for ="password">  Password </label>
            <input type="password" id="password" name="password" placeholder="******">
         <label for ="confirm password"> Confirm Password </label>
            <input type="password" id="cpassword" name="cpassword" placeholder="******">
            <input type="submit" value="Signup">
        </form>
                    </div>

<?php include 'views/footer.php';  