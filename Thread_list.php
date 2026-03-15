<?php
include('partials/_header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevPulse — Threads</title>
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

        /* BANNER */
        .banner{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px 28px 24px;margin-bottom:24px}
        .banner h1{font-size:1.5rem;font-weight:800;letter-spacing:-0.5px;margin-bottom:6px}
        .banner h1 span{color:var(--accent)}
        .banner p{font-size:0.85rem;color:var(--text-secondary);line-height:1.6;margin-bottom:12px}
        .banner-rules{font-size:0.75rem;color:var(--text-muted);padding-top:12px;border-top:1px solid var(--border);line-height:1.6}

        /* NEW THREAD FORM */
        .compose{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;margin-bottom:32px}
        .compose-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
        .compose-header h2{font-size:0.92rem;font-weight:700}
        .compose form{display:flex;flex-direction:column;gap:12px}
        .field{display:flex;flex-direction:column;gap:4px}
        .field label{font-size:0.75rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px}
        .field input,.field textarea{width:100%;padding:9px 12px;background:var(--bg);border:1px solid var(--border);border-radius:var(--radius-md);color:var(--text);font-size:0.85rem;font-family:inherit;outline:none;transition:border 0.15s}
        .field input:focus,.field textarea:focus{border-color:var(--accent)}
        .field textarea{min-height:100px;resize:vertical}
        .btn-submit{align-self:flex-start;padding:8px 20px;background:var(--accent);color:#fff;border:none;border-radius:var(--radius-sm);font-size:0.82rem;font-weight:700;cursor:pointer;font-family:inherit;transition:background 0.15s}
        .btn-submit:hover{background:var(--accent-hover)}
        .login-warn{background:rgba(229,72,77,0.08);border:1px solid rgba(229,72,77,0.15);border-radius:var(--radius-md);padding:10px 14px;color:#ff8589;font-size:0.82rem;font-weight:500;margin-bottom:16px}

        /* THREAD LIST */
        .threads-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:14px}
        .threads-head h2{font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--text-muted)}
        .threads-head span{font-size:0.75rem;color:var(--text-muted)}
        .t-list{border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden}
        .t-item{display:flex;align-items:flex-start;gap:14px;padding:16px 20px;background:var(--surface);border-bottom:1px solid var(--border);transition:background 0.12s}
        .t-item:last-child{border-bottom:none}
        .t-item:hover{background:var(--surface-raised)}
        .t-vote{display:flex;flex-direction:column;align-items:center;gap:2px;min-width:36px;padding-top:2px}
        .t-vote-btn{background:none;border:1px solid var(--border);border-radius:var(--radius-sm);width:30px;height:26px;display:grid;place-items:center;cursor:pointer;color:var(--text-muted);font-size:0.85rem;transition:all 0.15s}
        .t-vote-btn:hover{border-color:var(--accent);color:var(--accent);background:var(--accent-muted)}
        .t-vote-btn.voted{border-color:var(--accent);color:var(--accent);background:var(--accent-muted)}
        .t-vote-count{font-size:0.75rem;font-weight:700;color:var(--text-secondary)}
        .t-body{flex:1;min-width:0}
        .t-title{font-size:0.9rem;font-weight:600;margin-bottom:3px}
        .t-title a{color:var(--text);text-decoration:none;transition:color 0.12s}
        .t-title a:hover{color:var(--accent)}
        .t-excerpt{font-size:0.8rem;color:var(--text-muted);line-height:1.5;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .t-meta{display:flex;gap:8px;margin-top:6px;font-size:0.72rem;color:var(--text-muted)}
        .t-meta span{display:flex;align-items:center;gap:3px}
        .empty{text-align:center;padding:48px 24px;background:var(--surface);border:1px dashed var(--border);border-radius:var(--radius-lg)}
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

    // Handle upvote action
    if (isset($_GET['upvote']) && isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
        $tid = intval($_GET['upvote']);
        $u = mysqli_real_escape_string($conn, $_SESSION['username']);
        // Toggle: insert or delete
        $check = mysqli_query($conn, "SELECT id FROM `thread_upvotes` WHERE `thread_id`=$tid AND `user`='$u'");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "DELETE FROM `thread_upvotes` WHERE `thread_id`=$tid AND `user`='$u'");
        } else {
            mysqli_query($conn, "INSERT INTO `thread_upvotes` (`thread_id`,`user`) VALUES ($tid,'$u')");
        }
        header("Location: Thread_list.php?category_id=" . intval($_GET['category_id']));
        exit;
    }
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
            <a href="index.php">Home</a><span>›</span><span>Category</span>
        </div>

        <?php
        $id = null;
        if (isset($_GET['category_id'])) {
            $id = intval($_GET['category_id']);
            $sql = "SELECT * FROM `ca` WHERE `category_id` = $id;";
            $result = mysqli_query($conn, $sql);
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="banner">
                    <h1><span>' . htmlspecialchars($row['category_name']) . '</span> Forum</h1>
                    <p>' . htmlspecialchars($row['category_description']) . '</p>
                    <div class="banner-rules">Be civil and respectful · No spam or self-promotion · Stay on topic</div>
                </div>';
            }
        }
        ?>

        <div class="compose">
            <div class="compose-header"><h2>New thread</h2></div>
            <form action="Thread_list.php?category_id=<?php echo $id; ?>" method="post">
                <div class="field"><label>Title</label><input type="text" name="title" placeholder="What's your question?" required></div>
                <div class="field"><label>Description</label><textarea name="desc" placeholder="Add details, code snippets, or context..."></textarea></div>
                <button type="submit" class="btn-submit">Post thread</button>
            </form>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
                echo '<div class="login-warn">Log in to post a thread.</div>';
            } else {
                $user = mysqli_real_escape_string($conn, $_SESSION['username']);
                $title = mysqli_real_escape_string($conn, $_POST['title']);
                $desc = mysqli_real_escape_string($conn, $_POST['desc']);
                $sql = "INSERT INTO `Threads` (`thread_title`,`thread_desc`,`category_id`,`thread_user_id`,`thread_time`) VALUES ('$title','$desc',$id,'$user',current_timestamp());";
                mysqli_query($conn, $sql);
            }
        }
        ?>

        <?php
        $noResult = true;
        if (isset($_GET['category_id'])) {
            $id = intval($_GET['category_id']);
            // Get threads with upvote count and comment count
            $sql = "SELECT t.*,
                        (SELECT COUNT(*) FROM `thread_upvotes` WHERE `thread_id`=t.thread_id) as votes,
                        (SELECT COUNT(*) FROM `commments` WHERE `thread_id`=t.thread_id) as replies
                    FROM `Threads` t WHERE t.`category_id`=$id ORDER BY t.`thread_time` DESC";
            $result = mysqli_query($conn, $sql);
            $count = mysqli_num_rows($result);

            echo '<div class="threads-head"><h2>Threads</h2><span>' . $count . ' thread' . ($count != 1 ? 's' : '') . '</span></div>';

            if ($count > 0) {
                echo '<div class="t-list">';
                while ($row = mysqli_fetch_assoc($result)) {
                    $noResult = false;
                    $voted = '';
                    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin']) {
                        $vu = mysqli_real_escape_string($conn, $_SESSION['username']);
                        $vc = mysqli_query($conn, "SELECT id FROM `thread_upvotes` WHERE `thread_id`=" . $row['thread_id'] . " AND `user`='$vu'");
                        if (mysqli_num_rows($vc) > 0) $voted = ' voted';
                    }
                    echo '<div class="t-item">
                        <div class="t-vote">
                            <a href="Thread_list.php?category_id=' . $id . '&upvote=' . $row['thread_id'] . '" class="t-vote-btn' . $voted . '" title="Upvote">▲</a>
                            <span class="t-vote-count">' . $row['votes'] . '</span>
                        </div>
                        <div class="t-body">
                            <div class="t-title"><a href="thread.php?threadid=' . $row['thread_id'] . '">' . htmlspecialchars($row['thread_title']) . '</a></div>
                            <div class="t-excerpt">' . htmlspecialchars(substr($row['thread_desc'], 0, 120)) . '</div>
                            <div class="t-meta">
                                <span>' . htmlspecialchars($row['thread_user_id']) . '</span>
                                <span>·</span>
                                <span>' . timeAgo($row['thread_time']) . '</span>
                                <span>·</span>
                                <span>' . $row['replies'] . ' repl' . ($row['replies'] != 1 ? 'ies' : 'y') . '</span>
                            </div>
                        </div>
                    </div>';
                }
                echo '</div>';
            }
        }

        if ($noResult) {
            echo '<div class="empty"><h3>No threads yet</h3><p>Start the first conversation.</p></div>';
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