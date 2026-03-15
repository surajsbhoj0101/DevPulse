<?php
include('partials/_header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse — Thread</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #101014; --surface: #18181c; --surface-raised: #1f1f24;
            --border: #27272e; --border-subtle: #1f1f26;
            --text: #ececf0; --text-secondary: #8a8a9a; --text-muted: #5a5a6a;
            --accent: #635bff; --accent-hover: #7a73ff; --accent-muted: rgba(99,91,255,0.12);
            --danger: #e5484d; --success: #30a46c;
            --radius-sm: 4px; --radius-md: 6px; --radius-lg: 8px; --radius-xl: 12px;
        }
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Inter',-apple-system,system-ui,sans-serif;background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased;line-height:1.5}

        /* NAV */
        .navbar{position:sticky;top:0;z-index:50;display:flex;justify-content:space-between;align-items:center;padding:0 32px;height:56px;background:rgba(16,16,20,0.92);backdrop-filter:blur(12px);border-bottom:1px solid var(--border-subtle)}
        .nav-left,.nav-right{display:flex;align-items:center;gap:16px}
        .logo{font-size:1.05rem;font-weight:800;color:var(--text);text-decoration:none;letter-spacing:-0.3px}
        .logo-accent{color:var(--accent)}
        .nav-links{display:flex;gap:4px;margin-left:20px}
        .nav-link{font-size:0.82rem;font-weight:500;color:var(--text-secondary);text-decoration:none;padding:5px 10px;border-radius:var(--radius-sm);transition:color 0.15s,background 0.15s}
        .nav-link:hover{color:var(--text);background:var(--surface-raised)}
        .btn{font-family:inherit;font-size:0.8rem;font-weight:600;padding:6px 14px;border-radius:var(--radius-sm);cursor:pointer;border:1px solid transparent;transition:all 0.15s;text-decoration:none;display:inline-flex;align-items:center}
        .btn-ghost{background:transparent;color:var(--text-secondary);border-color:var(--border)}
        .btn-ghost:hover{color:var(--text);background:var(--surface-raised)}
        .btn-accent{background:var(--accent);color:#fff;border-color:var(--accent)}
        .btn-accent:hover{background:var(--accent-hover)}
        .btn-danger{color:var(--danger);border-color:rgba(229,72,77,0.2)}
        .btn-danger:hover{background:rgba(229,72,77,0.08)}
        .user-pill{display:flex;align-items:center;gap:8px;padding:3px 10px 3px 3px;background:var(--surface);border:1px solid var(--border);border-radius:100px;font-size:0.8rem;font-weight:500;color:var(--text-secondary)}
        .user-dot{width:26px;height:26px;border-radius:50%;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:0.72rem;font-weight:700}

        /* TOAST */
        .toast{position:fixed;top:68px;right:20px;z-index:100;display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:var(--radius-md);font-size:0.82rem;font-weight:500;border:1px solid;animation:toastIn 0.25s ease-out}
        .toast button{background:none;border:none;color:inherit;cursor:pointer;font-size:1rem;opacity:0.5;padding:0 2px}
        .toast button:hover{opacity:1}
        .toast-ok{background:rgba(48,164,108,0.1);border-color:rgba(48,164,108,0.25);color:#3dd68c}
        .toast-err{background:rgba(229,72,77,0.1);border-color:rgba(229,72,77,0.25);color:#ff8589}
        @keyframes toastIn{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}

        /* PAGE */
        .page{max-width:720px;margin:0 auto;padding:80px 24px 60px}
        .crumbs{display:flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted);margin-bottom:24px}
        .crumbs a{color:var(--accent);text-decoration:none}
        .crumbs a:hover{text-decoration:underline}

        /* THREAD DETAIL */
        .thread-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:24px}
        .thread-top{padding:24px 28px 20px;border-bottom:1px solid var(--border)}
        .thread-top h1{font-size:1.35rem;font-weight:800;letter-spacing:-0.3px;line-height:1.35;margin-bottom:10px}
        .thread-author{display:inline-flex;align-items:center;gap:8px;font-size:0.78rem;color:var(--text-muted)}
        .thread-author .dot{width:22px;height:22px;border-radius:50%;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:0.65rem;font-weight:700}
        .thread-author strong{color:var(--text-secondary);font-weight:600}
        .thread-body{padding:20px 28px 24px;font-size:0.88rem;line-height:1.75;color:var(--text-secondary)}
        .thread-footer{padding:12px 28px;border-top:1px solid var(--border);display:flex;align-items:center;gap:16px;font-size:0.75rem;color:var(--text-muted)}
        .thread-footer .stat{display:flex;align-items:center;gap:4px}

        /* COMMENT FORM */
        .compose{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;margin-bottom:28px}
        .compose h2{font-size:0.92rem;font-weight:700;margin-bottom:14px}
        .compose form{display:flex;flex-direction:column;gap:12px}
        .field{display:flex;flex-direction:column;gap:4px}
        .field label{font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px}
        .field textarea{width:100%;padding:10px 12px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-md);color:var(--text);font-size:0.85rem;font-family:inherit;outline:none;transition:border 0.15s;min-height:90px;resize:vertical}
        .field textarea:focus{border-color:var(--accent)}
        .field input{width:100%;padding:9px 12px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-md);color:var(--text);font-size:0.85rem;font-family:inherit;outline:none;transition:border 0.15s}
        .field input:focus{border-color:var(--accent)}
        .btn-submit{align-self:flex-start;padding:8px 20px;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);font-size:0.82rem;font-weight:700;cursor:pointer;font-family:inherit;transition:background 0.15s}
        .btn-submit:hover{background:var(--accent-hover)}
        .login-warn{background:rgba(229,72,77,0.08);border:1px solid rgba(229,72,77,0.15);border-radius:var(--radius-md);padding:10px 14px;color:#ff8589;font-size:0.82rem;font-weight:500;margin-bottom:16px}

        /* COMMENTS */
        .comments-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:14px}
        .comments-head h2{font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--text-muted)}
        .comments-head span{font-size:0.75rem;color:var(--text-muted)}
        .c-list{border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden}
        .c-item{display:flex;gap:12px;padding:16px 20px;background:var(--surface);border-bottom:1px solid var(--border);transition:background 0.12s}
        .c-item:last-child{border-bottom:none}
        .c-item:hover{background:var(--surface-raised)}
        .c-avatar{width:30px;height:30px;border-radius:50%;background:var(--surface-raised);border:1px solid var(--border);display:grid;place-items:center;font-size:0.7rem;font-weight:700;color:var(--text-secondary);flex-shrink:0}
        .c-body{flex:1;min-width:0}
        .c-head{display:flex;align-items:center;gap:8px;margin-bottom:4px}
        .c-name{font-size:0.82rem;font-weight:600;color:var(--text)}
        .c-time{font-size:0.72rem;color:var(--text-muted)}
        .c-text{font-size:0.84rem;color:var(--text-secondary);line-height:1.6}
        .empty{text-align:center;padding:40px 24px;background:var(--surface);border:1px dashed var(--border);border-radius:var(--radius-lg)}
        .empty h3{font-size:0.95rem;font-weight:700;margin-bottom:4px}
        .empty p{font-size:0.82rem;color:var(--text-muted)}

        /* MODALS */
        .overlay{display:none;position:fixed;inset:0;z-index:200;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px);justify-content:center;align-items:center}
        .overlay.open{display:flex}
        .modal{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-xl);padding:28px;width:380px;max-width:92vw;position:relative;animation:modalUp 0.2s ease-out}
        @keyframes modalUp{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}
        .modal-x{position:absolute;top:14px;right:14px;width:28px;height:28px;border-radius:var(--radius-sm);background:none;border:1px solid var(--border);color:var(--text-muted);cursor:pointer;display:grid;place-items:center;font-size:0.85rem;transition:all 0.15s}
        .modal-x:hover{background:var(--surface-raised);color:var(--text)}
        .modal h2{font-size:1.1rem;font-weight:700;margin-bottom:4px}
        .modal .modal-sub{font-size:0.82rem;color:var(--text-secondary);margin-bottom:22px}
        .field-check{display:flex;align-items:center;gap:6px;margin:14px 0 18px;font-size:0.78rem;color:var(--text-muted)}
        .field-check input{accent-color:var(--accent)}
        .btn-full{width:100%;padding:10px;font-size:0.85rem;font-weight:700;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-md);cursor:pointer;font-family:inherit;transition:background 0.15s}
        .btn-full:hover{background:var(--accent-hover)}
        .field-err{font-size:0.78rem;color:var(--danger);margin-bottom:10px;display:none}

        /* FOOTER */
        .footer{border-top:1px solid var(--border-subtle);padding:24px 32px;text-align:center}
        .footer-inner{font-size:0.78rem;color:var(--text-muted);display:flex;gap:6px;justify-content:center;align-items:center}
        .footer-brand{font-weight:700;color:var(--text-secondary)}
        .footer-sep{opacity:0.3}

        @media(max-width:640px){.nav-links{display:none}.navbar,.page{padding-left:16px;padding-right:16px}}
    </style>
</head>
<body>
    <?php
    ini_set('display_errors', 1);
    include('partials/_dbconnect.php');
    ?>

    <!-- Login Modal -->
    <div class="overlay" id="login-modal"><div class="modal">
        <button class="modal-x" onclick="closeModal('login-modal')">×</button>
        <h2>Log in</h2><p class="modal-sub">Welcome back to DevPulse</p>
        <form action="partials/_handle_login.php" method="post">
            <div class="field"><label>Email</label><input type="email" name="username" required></div>
            <div class="field"><label>Password</label><input type="password" name="password" id="lp" required></div>
            <div class="field-check"><input type="checkbox" id="sl" onchange="document.getElementById('lp').type=this.checked?'text':'password'"><label for="sl">Show password</label></div>
            <button type="submit" class="btn-full">Log in</button>
        </form>
    </div></div>

    <!-- Signup Modal -->
    <div class="overlay" id="signup-modal"><div class="modal">
        <button class="modal-x" onclick="closeModal('signup-modal')">×</button>
        <h2>Create account</h2><p class="modal-sub">Join DevPulse</p>
        <form action="partials/_handle_signin.php" method="POST" id="sf">
            <div class="field"><label>Email</label><input type="email" name="username" required></div>
            <div class="field"><label>Password</label><input type="password" name="password" id="sp" required></div>
            <div class="field"><label>Confirm</label><input type="password" name="sign_cpassword" id="sc" required></div>
            <div class="field-err" id="fe">Passwords don't match</div>
            <div class="field-check"><input type="checkbox" id="ss" onchange="var t=this.checked?'text':'password';document.getElementById('sp').type=t;document.getElementById('sc').type=t"><label for="ss">Show</label></div>
            <button type="submit" class="btn-full">Create account</button>
        </form>
    </div></div>

    <div class="page">
        <div class="crumbs">
            <a href="index.php">Home</a><span>›</span><span>Thread</span>
        </div>

        <?php
        $id = null;
        $catId = null;
        if (isset($_GET['threadid'])) {
            $id = intval($_GET['threadid']);
            $sql = "SELECT t.*, 
                        (SELECT COUNT(*) FROM `thread_upvotes` WHERE `thread_id`=t.thread_id) as votes,
                        (SELECT COUNT(*) FROM `commments` WHERE `thread_id`=t.thread_id) as replies
                    FROM `Threads` t WHERE t.`thread_id` = $id;";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $initial = strtoupper(substr($row['thread_user_id'], 0, 1));
                $catId = $row['category_id'];
                echo '<div class="thread-card">
                    <div class="thread-top">
                        <h1>' . htmlspecialchars($row['thread_title']) . '</h1>
                        <div class="thread-author">
                            <span class="dot">' . $initial . '</span>
                            <strong>' . htmlspecialchars($row['thread_user_id']) . '</strong>
                            <span>·</span>
                            <span>' . timeAgo($row['thread_time']) . '</span>
                        </div>
                    </div>
                    <div class="thread-body">' . nl2br(htmlspecialchars($row['thread_desc'])) . '</div>
                    <div class="thread-footer">
                        <span class="stat">▲ ' . $row['votes'] . ' upvotes</span>
                        <span class="stat">💬 ' . $row['replies'] . ' replies</span>
                    </div>
                </div>';
            }
        }
        ?>

        <div class="compose">
            <h2>Reply</h2>
            <form action="thread.php?threadid=<?php echo $id; ?>" method="post">
                <div class="field">
                    <label>Your comment</label>
                    <textarea name="desc" placeholder="Share your thoughts..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Post comment</button>
            </form>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
                echo '<div class="login-warn">Log in to post a comment.</div>';
            } else {
                $user = mysqli_real_escape_string($conn, $_SESSION['username']);
                $desc = mysqli_real_escape_string($conn, $_POST['desc']);
                $sql = "INSERT INTO `commments` (`comment_content`,`thread_id`,`comment_by`,`comment_time`) VALUES ('$desc','$id','$user',current_timestamp());";
                mysqli_query($conn, $sql);
            }
        }
        ?>

        <?php
        $noResult = true;
        if (isset($_GET['threadid'])) {
            $id = intval($_GET['threadid']);
            $sql = "SELECT * FROM `commments` WHERE `thread_id` = $id ORDER BY `comment_time` DESC;";
            $result = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($result);

            echo '<div class="comments-head"><h2>Comments</h2><span>' . $count . '</span></div>';

            if ($count > 0) {
                $noResult = false;
                echo '<div class="c-list">';
                while ($row = mysqli_fetch_assoc($result)) {
                    $initial = strtoupper(substr($row['comment_by'], 0, 1));
                    echo '<div class="c-item">
                        <div class="c-avatar">' . $initial . '</div>
                        <div class="c-body">
                            <div class="c-head">
                                <span class="c-name">' . htmlspecialchars($row['comment_by']) . '</span>
                                <span class="c-time">' . timeAgo($row['comment_time']) . '</span>
                            </div>
                            <div class="c-text">' . nl2br(htmlspecialchars($row['comment_content'])) . '</div>
                        </div>
                    </div>';
                }
                echo '</div>';
            }
        }

        if ($noResult) {
            echo '<div class="empty"><h3>No comments yet</h3><p>Start the conversation.</p></div>';
        }
        ?>
    </div>

    <script>
        function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden'}
        function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow=''}
        document.querySelectorAll('.overlay').forEach(o=>o.addEventListener('click',e=>{if(e.target===o){o.classList.remove('open');document.body.style.overflow=''}}));
        document.getElementById('sf').addEventListener('submit',function(e){if(document.getElementById('sp').value!==document.getElementById('sc').value){e.preventDefault();document.getElementById('fe').style.display='block'}});
        setTimeout(()=>{var t=document.getElementById('toast');if(t)t.remove()},4000);
    </script>

    <?php include('partials/_footer.php'); ?>
</body>
</html>