
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT * FROM admin_users WHERE username = ?');
    $st->execute([$username]);

    $u = $st->fetch();

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);

        $_SESSION['admin_id'] = $u['id'];
        $_SESSION['admin_name'] = $u['username'];

        header('Location: admin/index.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

$page_title = 'Admin Login';
require __DIR__ . '/includes/header.php';
?>

<style>
.login-wrap {
    min-height: 85vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px;
    position: relative;
    isolation: isolate;
    overflow: hidden;
    background:
        linear-gradient(rgba(5, 25, 18, .72), rgba(5, 20, 15, .88)),
        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=2000&q=85')
        center/cover fixed;
}

/* Animated mist */
.login-wrap::before {
    content: "";
    position: absolute;
    inset: -20%;
    background:
        radial-gradient(ellipse at 20% 50%, rgba(190, 220, 195, .13), transparent 45%),
        radial-gradient(ellipse at 80% 40%, rgba(180, 210, 190, .10), transparent 40%);
    animation: mistMove 18s ease-in-out infinite alternate;
    pointer-events: none;
    z-index: -1;
}

@keyframes mistMove {
    from {
        transform: translateX(-5%) translateY(0);
    }
    to {
        transform: translateX(5%) translateY(-3%);
    }
}

/* Login card */
.login.panel {
    width: 100%;
    max-width: 420px;
    padding: 38px;
    position: relative;
    z-index: 2;
    background: rgba(12, 35, 26, .78);
    border: 1px solid rgba(255, 255, 255, .16);
    border-radius: 20px;
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
    animation: cardAppear .8s ease;
}

@keyframes cardAppear {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login h1 {
    color: #ffffff;
    margin-bottom: 25px;
}

.login .eyebrow {
    color: #9bc9a8;
    letter-spacing: 3px;
    font-size: 11px;
    font-weight: bold;
}

.login label {
    display: block;
    color: #e4eee7;
    margin: 15px 0 7px;
}

.login input {
    width: 100%;
    box-sizing: border-box;
    padding: 13px 15px;
    border: 1px solid rgba(255, 255, 255, .2);
    border-radius: 9px;
    background: rgba(255, 255, 255, .09);
    color: #ffffff;
    outline: none;
}

.login input:focus {
    border-color: #8fcba0;
    box-shadow: 0 0 0 3px rgba(143, 203, 160, .12);
}

.login input::placeholder {
    color: #c0cec5;
}

/* Password show/hide */
.password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper input {
    padding-right: 65px;
}

.toggle-password {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #a8d5b4;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    padding: 5px;
}

.toggle-password:hover {
    color: #ffffff;
}

.login .btn {
    width: 100%;
    margin-top: 25px;
    padding: 13px;
    border: none;
    border-radius: 9px;
    background: #397d50;
    color: #ffffff;
    font-weight: bold;
    cursor: pointer;
    transition: .3s;
}

.login .btn:hover {
    background: #4b9b64;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, .2);
}

.login .error {
    padding: 10px;
    border-radius: 8px;
    background: rgba(220, 50, 50, .16);
    color: #ffb4b4;
}

.login .muted {
    color: #c0cec5;
}

.login .small {
    font-size: 12px;
    text-align: center;
    margin-top: 18px;
}

/* Floating leaves */
.forest-leaves {
    position: absolute;
    inset: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 0;
}

.forest-leaves span {
    position: absolute;
    bottom: -60px;
    font-size: 25px;
    opacity: .35;
    animation: leafFloat 14s linear infinite;
}

.forest-leaves span:nth-child(1) {
    left: 10%;
    animation-delay: 0s;
}

.forest-leaves span:nth-child(2) {
    left: 30%;
    animation-delay: 4s;
    font-size: 35px;
}

.forest-leaves span:nth-child(3) {
    left: 65%;
    animation-delay: 2s;
}

.forest-leaves span:nth-child(4) {
    left: 85%;
    animation-delay: 7s;
    font-size: 30px;
}

@keyframes leafFloat {
    0% {
        transform: translateY(0) rotate(0deg);
        opacity: 0;
    }
    20% {
        opacity: .4;
    }
    80% {
        opacity: .3;
    }
    100% {
        transform: translateY(-110vh) rotate(300deg);
        opacity: 0;
    }
}

/* Fireflies */
.fireflies {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 0;
}

.fireflies span {
    position: absolute;
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #d8f7a5;
    box-shadow: 0 0 12px 4px rgba(216, 247, 165, .45);
    animation: firefly 5s ease-in-out infinite alternate;
}

.fireflies span:nth-child(1) {
    top: 20%;
    left: 15%;
}

.fireflies span:nth-child(2) {
    top: 70%;
    left: 80%;
    animation-delay: 2s;
}

.fireflies span:nth-child(3) {
    top: 35%;
    left: 75%;
    animation-delay: 1s;
}

.fireflies span:nth-child(4) {
    top: 80%;
    left: 25%;
    animation-delay: 3s;
}

@keyframes firefly {
    from {
        opacity: .15;
        transform: translate(0, 0);
    }
    to {
        opacity: 1;
        transform: translate(18px, -20px);
    }
}

/* Mobile */
@media (max-width: 500px) {
    .login.panel {
        padding: 27px 22px;
    }

    .login-wrap {
        min-height: 80vh;
    }
}

/* Accessibility */
@media (prefers-reduced-motion: reduce) {
    .login-wrap::before,
    .login.panel,
    .forest-leaves span,
    .fireflies span {
        animation: none !important;
    }
}
</style>

<div class="login-wrap">

    <div class="forest-leaves" aria-hidden="true">
        <span>🍃</span>
        <span>🌿</span>
        <span>🍃</span>
        <span>🌿</span>
    </div>

    <div class="fireflies" aria-hidden="true">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <form class="panel login" method="post">

        <p class="eyebrow">RESTRICTED ACCESS</p>

        <h1>Admin Login</h1>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <input
            type="hidden"
            name="csrf"
            value="<?= e(csrf_token()) ?>"
        >

        <label for="username">Username</label>

        <input
            type="text"
            name="username"
            id="username"
            placeholder="Enter your username"
            required
            autocomplete="username"
        >

        <label for="password">Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                name="password"
                id="password"
                placeholder="Enter your password"
                required
                autocomplete="current-password"
            >

            <button
                type="button"
                id="togglePassword"
                class="toggle-password"
                aria-label="Show password"
                aria-pressed="false"
            >
                Show
            </button>
        </div>

        <button class="btn" type="submit">
            Sign In
        </button>

        <p class="muted small">
            Authorized administrators only.
        </p>

    </form>
</div>

<script>
const togglePassword = document.getElementById('togglePassword');
const password = document.getElementById('password');

togglePassword.addEventListener('click', function () {
    const isHidden = password.type === 'password';

    password.type = isHidden ? 'text' : 'password';

    this.textContent = isHidden ? 'Hide' : 'Show';
    this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    this.setAttribute('aria-pressed', String(isHidden));
});
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
