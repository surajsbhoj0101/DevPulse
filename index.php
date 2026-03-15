<?php
    include('partials/_header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse — Developer Forums</title>
    <meta name="description" content="DevPulse — a developer community for real discussions about code, tools, and craft.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #101014;
            --surface: #18181c;
            --surface-raised: #1f1f24;
            --border: #27272e;
            --border-subtle: #1f1f26;
            --text: #ececf0;
            --text-secondary: #8a8a9a;
            --text-muted: #5a5a6a;
            --accent: #635bff;
            --accent-hover: #7a73ff;
            --accent-muted: rgba(99, 91, 255, 0.12);
            --danger: #e5484d;
            --success: #30a46c;
            --radius-sm: 4px;
            --radius-md: 6px;
            --radius-lg: 8px;
            --radius-xl: 12px;
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            line-height: 1.5;
        }

        /* === NAV === */
        .navbar {
            position: sticky; top: 0; z-index: 50;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 32px; height: 56px;
            background: rgba(16,16,20,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-subtle);
        }
        .nav-left, .nav-right { display: flex; align-items: center; gap: 16px; }
        .logo {
            font-size: 1.05rem; font-weight: 800; color: var(--text);
            text-decoration: none; letter-spacing: -0.3px;
        }
        .logo-accent { color: var(--accent); }
        .nav-links { display: flex; gap: 4px; margin-left: 20px; }
        .nav-link {
            font-size: 0.82rem; font-weight: 500; color: var(--text-secondary);
            text-decoration: none; padding: 5px 10px; border-radius: var(--radius-sm);
            transition: color 0.15s, background 0.15s;
        }
        .nav-link:hover { color: var(--text); background: var(--surface-raised); }

        /* === BUTTONS === */
        .btn {
            font-family: inherit; font-size: 0.8rem; font-weight: 600;
            padding: 6px 14px; border-radius: var(--radius-sm); cursor: pointer;
            border: 1px solid transparent; transition: all 0.15s;
            text-decoration: none; display: inline-flex; align-items: center;
        }
        .btn-ghost {
            background: transparent; color: var(--text-secondary);
            border-color: var(--border);
        }
        .btn-ghost:hover { color: var(--text); background: var(--surface-raised); }
        .btn-accent {
            background: var(--accent); color: #fff; border-color: var(--accent);
        }
        .btn-accent:hover { background: var(--accent-hover); }
        .btn-danger { color: var(--danger); border-color: rgba(229,72,77,0.2); }
        .btn-danger:hover { background: rgba(229,72,77,0.08); }
        .btn-lg { padding: 10px 22px; font-size: 0.85rem; border-radius: var(--radius-md); }

        /* === USER PILL === */
        .user-pill {
            display: flex; align-items: center; gap: 8px;
            padding: 3px 10px 3px 3px; background: var(--surface);
            border: 1px solid var(--border); border-radius: 100px;
            font-size: 0.8rem; font-weight: 500; color: var(--text-secondary);
        }
        .user-dot {
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--accent); color: #fff;
            display: grid; place-items: center;
            font-size: 0.72rem; font-weight: 700;
        }

        /* === TOASTS === */
        .toast {
            position: fixed; top: 68px; right: 20px; z-index: 100;
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; border-radius: var(--radius-md);
            font-size: 0.82rem; font-weight: 500;
            border: 1px solid; animation: toastIn 0.25s ease-out;
        }
        .toast button {
            background: none; border: none; color: inherit;
            cursor: pointer; font-size: 1rem; opacity: 0.5; padding: 0 2px;
        }
        .toast button:hover { opacity: 1; }
        .toast-ok { background: rgba(48,164,108,0.1); border-color: rgba(48,164,108,0.25); color: #3dd68c; }
        .toast-err { background: rgba(229,72,77,0.1); border-color: rgba(229,72,77,0.25); color: #ff8589; }
        @keyframes toastIn { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: translateY(0); } }

        /* === HERO === */
        .hero {
            padding: 100px 32px 64px;
            text-align: center;
            position: relative;
        }
        .hero::after {
            content: ''; position: absolute; top: 40px; left: 50%;
            width: 480px; height: 480px; transform: translateX(-50%);
            background: radial-gradient(circle, rgba(99,91,255,0.06) 0%, transparent 70%);
            pointer-events: none;
        }
        .hero-tag {
            display: inline-block; font-size: 0.72rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1.2px;
            color: var(--accent); margin-bottom: 16px;
        }
        .hero h1 {
            font-size: 2.8rem; font-weight: 800; letter-spacing: -1.2px;
            line-height: 1.15; margin-bottom: 14px; color: var(--text);
        }
        .hero h1 em {
            font-style: normal;
            color: var(--accent);
        }
        .hero p {
            font-size: 1rem; color: var(--text-secondary);
            max-width: 440px; margin: 0 auto 32px; line-height: 1.65;
        }
        .hero-actions { display: flex; gap: 10px; justify-content: center; }

        /* === CATEGORIES === */
        .categories {
            max-width: 960px; margin: 0 auto;
            padding: 0 32px 80px;
        }
        .section-label {
            font-size: 0.7rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1.5px; color: var(--text-muted);
            margin-bottom: 20px;
        }
        .cat-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1px; background: var(--border);
            border: 1px solid var(--border); border-radius: var(--radius-lg);
            overflow: hidden;
        }
        .cat-card {
            background: var(--surface);
            padding: 22px 24px; text-decoration: none;
            display: flex; flex-direction: column; gap: 6px;
            transition: background 0.15s;
        }
        .cat-card:hover {
            background: var(--surface-raised);
        }
        .cat-card-name {
            font-size: 0.92rem; font-weight: 600; color: var(--text);
            display: flex; align-items: center; justify-content: space-between;
        }
        .cat-card-name .arrow {
            font-size: 0.85rem; color: var(--text-muted);
            transition: transform 0.2s, color 0.15s;
        }
        .cat-card:hover .arrow { transform: translateX(3px); color: var(--accent); }
        .cat-card-desc {
            font-size: 0.8rem; color: var(--text-secondary);
            line-height: 1.5;
        }

        /* === MODALS === */
        .overlay {
            display: none; position: fixed; inset: 0; z-index: 200;
            background: rgba(0,0,0,0.55); backdrop-filter: blur(4px);
            justify-content: center; align-items: center;
        }
        .overlay.open { display: flex; }
        .modal {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--radius-xl); padding: 28px 28px 24px;
            width: 380px; max-width: 92vw; position: relative;
            animation: modalUp 0.2s ease-out;
        }
        @keyframes modalUp { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
        .modal-x {
            position: absolute; top: 14px; right: 14px;
            width: 28px; height: 28px; border-radius: var(--radius-sm);
            background: none; border: 1px solid var(--border); color: var(--text-muted);
            cursor: pointer; display: grid; place-items: center; font-size: 0.85rem;
            transition: all 0.15s;
        }
        .modal-x:hover { background: var(--surface-raised); color: var(--text); }
        .modal h2 { font-size: 1.1rem; font-weight: 700; margin-bottom: 4px; }
        .modal .modal-sub { font-size: 0.82rem; color: var(--text-secondary); margin-bottom: 22px; }
        .field { margin-bottom: 14px; }
        .field label {
            display: block; font-size: 0.78rem; font-weight: 600;
            color: var(--text-secondary); margin-bottom: 5px;
        }
        .field input {
            width: 100%; padding: 9px 12px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--radius-md); color: var(--text);
            font-size: 0.85rem; font-family: inherit;
            outline: none; transition: border 0.15s;
        }
        .field input:focus { border-color: var(--accent); }
        .field-check {
            display: flex; align-items: center; gap: 6px;
            margin: 14px 0 18px; font-size: 0.78rem; color: var(--text-muted);
        }
        .field-check input { accent-color: var(--accent); }
        .btn-full {
            width: 100%; padding: 10px; font-size: 0.85rem; font-weight: 700;
            background: var(--accent); color: #fff; border: none;
            border-radius: var(--radius-md); cursor: pointer; font-family: inherit;
            transition: background 0.15s;
        }
        .btn-full:hover { background: var(--accent-hover); }
        .field-err { font-size: 0.78rem; color: var(--danger); margin-bottom: 10px; display: none; }

        /* === FOOTER === */
        .footer {
            border-top: 1px solid var(--border-subtle);
            padding: 24px 32px; text-align: center;
        }
        .footer-inner {
            font-size: 0.78rem; color: var(--text-muted);
            display: flex; gap: 6px; justify-content: center; align-items: center;
        }
        .footer-brand { font-weight: 700; color: var(--text-secondary); }
        .footer-sep { opacity: 0.3; }

        /* === RESPONSIVE === */
        @media (max-width: 640px) {
            .hero h1 { font-size: 1.9rem; }
            .nav-links { display: none; }
            .cat-grid { grid-template-columns: 1fr; }
            .navbar { padding: 0 16px; }
            .hero, .categories { padding-left: 16px; padding-right: 16px; }
        }
    </style>
</head>

<body>
    <?php
    ini_set('display_errors', 1);
    include('partials/_dbconnect.php');
    ?>

    <section class="hero">
        <div class="hero-tag">Developer Community</div>
        <h1>Talk code with people<br>who <em>actually ship</em></h1>
        <p>A focused forum for developers who want real conversations about programming — no noise, no fluff.</p>
        <div class="hero-actions">
            <button class="btn btn-accent btn-lg" onclick="document.getElementById('categories').scrollIntoView({behavior:'smooth'})">Browse topics</button>
            <button class="btn btn-ghost btn-lg" onclick="openModal('signup-modal')">Create account</button>
        </div>
    </section>

    <section class="categories" id="categories">
        <div class="section-label">Categories</div>
        <div class="cat-grid">
            <?php
                $sql = "SELECT c.*, (SELECT COUNT(*) FROM `Threads` WHERE `category_id`=c.category_id) as thread_count FROM `ca` c;";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)){
                    echo '<a href="Thread_list.php?category_id='.$row['category_id'].'" class="cat-card">
                            <div class="cat-card-name">
                                <span>'.htmlspecialchars($row['category_name']).'</span>
                                <span class="arrow">→</span>
                            </div>
                            <div class="cat-card-desc">'.htmlspecialchars($row['category_description']).'</div>
                            <div style="font-size:0.72rem;color:var(--text-muted);margin-top:4px">'.$row['thread_count'].' thread'.($row['thread_count']!=1?'s':'').'</div>
                          </a>';
                }
            ?>
        </div>
    </section>

    <!-- Login -->
    <div class="overlay" id="login-modal">
        <div class="modal">
            <button class="modal-x" onclick="closeModal('login-modal')">×</button>
            <h2>Log in</h2>
            <p class="modal-sub">Welcome back to DevPulse</p>
            <form action="partials/_handle_login.php" method="post">
                <div class="field"><label>Email</label><input type="email" name="username" required></div>
                <div class="field"><label>Password</label><input type="password" name="password" id="lp" required></div>
                <div class="field-check"><input type="checkbox" id="sl" onchange="document.getElementById('lp').type=this.checked?'text':'password'"><label for="sl">Show password</label></div>
                <button type="submit" class="btn-full">Log in</button>
            </form>
        </div>
    </div>

    <!-- Signup -->
    <div class="overlay" id="signup-modal">
        <div class="modal">
            <button class="modal-x" onclick="closeModal('signup-modal')">×</button>
            <h2>Create account</h2>
            <p class="modal-sub">Join the DevPulse community</p>
            <form action="partials/_handle_signin.php" method="POST" id="sf">
                <div class="field"><label>Email</label><input type="email" name="username" required></div>
                <div class="field"><label>Password</label><input type="password" name="password" id="sp" required></div>
                <div class="field"><label>Confirm password</label><input type="password" name="sign_cpassword" id="sc" required></div>
                <div class="field-err" id="fe">Passwords don't match</div>
                <div class="field-check"><input type="checkbox" id="ss" onchange="var t=this.checked?'text':'password';document.getElementById('sp').type=t;document.getElementById('sc').type=t"><label for="ss">Show passwords</label></div>
                <button type="submit" class="btn-full">Create account</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden'}
        function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow=''}
        document.querySelectorAll('.overlay').forEach(o=>o.addEventListener('click',e=>{if(e.target===o){o.classList.remove('open');document.body.style.overflow=''}}));
        document.getElementById('sf').addEventListener('submit',function(e){if(document.getElementById('sp').value!==document.getElementById('sc').value){e.preventDefault();document.getElementById('fe').style.display='block'}else{document.getElementById('fe').style.display='none'}});
        setTimeout(()=>{var t=document.getElementById('toast');if(t)t.remove()},4000);
    </script>

    <?php include('partials/_footer.php'); ?>
</body>
</html>