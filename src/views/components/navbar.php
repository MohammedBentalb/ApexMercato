<div class="header max-content flex-row justify-between align-center">
    <a class="logo" href=""><img src="/src/public/letter-a.png" alt="Logo">ApexMerkato</a>
    <ul  class="navigation-links flex-row gap-1 justify-center align-center">
        <li><a class="color-transition" href="/dashboard">dashboard</a></li>
        <li><a class="color-transition" href="/players">players</a></li>
        <li><a class="color-transition" href="coaches">coaches</a></li>
        <li><a class="color-transition" href="/teams">teams</a></li>
    </ul>
    <?php if(!$authenticated){ ?>
    <div class="auth-links">
        <a class="login color-transition border-transition background-transition" href="/auth/login">sign in</a>
        <a class="register color-transition border-transition background-transition" href="/auth/register">sign up</a>
    </div>
    <div class="burger">
        <div></div>
        <div></div>
        <div></div>
    </div>
    <?php } else { ?>
        <a href="/auth/logout" class="nav-user-avatar desktop">
            <p>M</p>
        </a>
    <?php }?>
</div>

<div class="mobile-nav">
    <div class="close-menu">
        <img src="/src/public/close-menu.png" alt="">
    </div>
    <ul  class="navigation-links-mobile flex-row gap-1 justify-center align-center">
        <li><a class="color-transition" href="/dashboard">dashboard</a></li>
        <li><a class="color-transition" href="/players">players</a></li>
        <li><a class="color-transition" href="coaches">coaches</a></li>
        <li><a class="color-transition" href="/teams">teams</a></li>
    </ul>
         <div class="auth-links-mobile">
            <a class="login color-transition border-transition background-transition" href="/auth/login">sign in</a>
            <a class="register color-transition border-transition background-transition" href="/auth/register">sign up</a>
        </div>
</div>