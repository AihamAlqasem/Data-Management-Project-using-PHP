<?php
session_start();
if (isset($_SESSION['Sessionid'])) {
    header('Location:dashboard.php');
}
 $navBar="";
include 'init.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $phone = $_POST['phones'];
    $pass = $_POST['password'];
    $hashpass = sha1($pass);
    //check users from database
    $stmt = $con->prepare("SELECT 
                                   *
                                 From 
                                 users
                                 WHERE   
                                 phone=?  
                                 AND 
                                    password=? 
                                     
                                   LIMIT 1
                                 ");

    $stmt->execute(array($phone, $hashpass));
    $rowarry = $stmt->fetch();
    $count = $stmt->rowCount();
    
    if ($count > 0) {
        // $_SESSION['User']=$user; //register session username
      
        $_SESSION['Sessionid'] = $rowarry['user_id'];
        $_SESSION['SessionEmail'] = $rowarry['email'];
        header('Location:dashboard.php'); توجيه
        exit();
    } else {
        echo '<script>';
        echo 'alert("Invalid phone number or password!");';
        echo '</script>';
    }
}
?>
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container" style="direction: rtl;">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="card shadow-lg border-0 rounded-lg mt-5">
                            <div class="card-header">
                                <h3 class="text-center font-weight-light my-4">تسجيل الدخول</h3>
                            </div>
                            <div class="card-body">
                                <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="inputEmail" autocomplete="off" type="phone" placeholder="+967*********" name="phones" />
                                        <label for="inputEmail">رقم الهاتف</label>
                                    </div>
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="inputPassword" autocomplete="off" type="password" placeholder="Password" name="password" />
                                        <label for="inputPassword">كلمة السر</label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                        <label class="form-check-label" for="inputRememberPassword">تذكر كلمة السر</label>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">

                                        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>