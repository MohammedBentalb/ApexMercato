<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/src/styles/index.css">
    <link rel="stylesheet" href="/src/styles/auth.css">
    <title>Auth</title>
</head>
<body>
    <section class="max-content section flex-column align-center justify-center gap-1">
    <div class="section-header flex-column align-center">
        <div class="logo-image-container">
            <img src="/src/public/auth.png" alt="logo">
        </div>
        <h1 class="section-title">Sign In</h1>
        <p class="section-sub-text">Enter your Details to login</p>
    </div>    
        <form action="" method="POST" class="auth-form flex-column justify-center gap-1">
            <div class="input-field">
                <div class="group-input" id="email-box" data-error="email">
                    <label for="user-email">Email</label>
                    <input type="email" name="user-email" id="user-email" placeholder="jhondoee@gmail.com">
                </div>
            </div>
            <p class="danger-zone danger-text" data-error="email"></p>
            <div class="input-field">
                <div class="group-input" data-error="password"> 
                    <label for="user-password">Password</label>
                    <input type="password" name="user-password" id="user-password" placeholder="*****">
                </div>
                <p class="danger-zone danger-text" data-error="password"></p>
            </div>
            <?php if(isset($error)){ ?>
            <div class="error-field flex-row justify-center danger-zone">
                <p class="danger-text"><?= $error ?></p>
            </div>
            <?php }?>
                <div class="options-field flex-row align-center justify-between">
                <div>
                <input type="checkbox" id="rememberMe">
                    <label for="rememberMe">Remember Me</label>
                </div>
            <a href="#" class="forgot-password">Forgot Password</a>
            </div>
            <div class="form-button-submit">
                <button type="submit" class="button  btn-primary">Sign in</button>
            </div>
            <p class="switch-auth">Don't have an account? <a href="/auth/register">Sign Up</a></p>
        </form>
    </section>
    <script  src="/src/js/auth/login.js" defer type="module"></script>
</body>
</html>