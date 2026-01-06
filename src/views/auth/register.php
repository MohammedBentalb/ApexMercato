<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/auth.css">
    <title>Sign in</title>
</head>
<body>
    <section class="max-content section flex-column align-center justify-center gap-1">
    <div class="section-header flex-column align-center">
        <div class="logo-image-container">
            <img src="/src/public/auth.png" alt="logo">
        </div>
        <h1 class="section-title">Sign Up</h1>
        <p class="section-sub-text">Enter your Details to login</p>
    </div>    
        <form action="" method="POST" class="auth-form flex-column justify-center gap-1">
            <div class="input-field">
                <div class="group-input" id="email-box">
                    <label for="user-name">name</label>
                    <input type="text" name="user-name" id="user-name" placeholder="jhon doe">
                </div>
                <p class="danger-zone danger-text" data-error="email"></p>
            </div>
            <div class="input-field">
                <div class="group-input" id="email-box">
                    <label for="user-email">Email</label>
                    <input type="email" name="user-email" id="user-email" placeholder="jhondoee@gmail.com">
                </div>
                <p class="danger-zone danger-text" data-error="email"></p>
            </div>
            <div class="input-field">
                <div class="group-input"> 
                    <label for="user-password">Password</label>
                    <input type="password" name="user-password" id="user-password" placeholder="*****">
                </div>
                <p class="danger-zone danger-text" data-error="password"></p>
            </div>
            <div class="input-field">
                <div class="group-input"> 
                    <label for="password-match">Confirm Password</label>
                    <input type="password" name="password-match" id="password-match" placeholder="*****">
                </div>
                <p class="danger-zone danger-text" data-error="match"></p>
            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field flex-row justify-center danger-zone">
                <p class="danger-text"><?= $error ?></p>
            </div>
            <?php }?>
            <div class="form-button-submit">
                <button type="submit" class="button  btn-primary">Sign Up</button>
            </div>
            <p class="switch-auth">Already have an account? <a href="/auth/login">Sign In</a></p>
        </form>
    </section>
</body>
</html>