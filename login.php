<?php
/** /login.php — UI-only makeover; logic unchanged */
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($email === "" || $password === "") {
        $error = "Please enter email and password.";
    } else {
        $sql = "SELECT u.user_id, u.full_name, u.password_hash, r.role_name
                FROM users u
                JOIN roles r ON u.role_id = r.role_id
                WHERE u.email = ? AND u.is_active = 1
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();

            // preserve original plain comparison (demo/project)
            if ($password === $user["password_hash"]) {
                $_SESSION["user_id"]   = $user["user_id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["role"]      = $user["role_name"];
                $_SESSION["email"]     = $email;

                header("Location: index.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "User not found or inactive.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" dir="auto">
<head>
  <meta charset="UTF-8" />
  <title>SFEMS Login</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/style.css"><!-- kept as-is -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: linear-gradient(135deg, #0f1419 0%, #1a1f26 100%);
      --panel: #1a1f26;
      --panel-hover: #20262e;
      --text: #ffffff;
      --muted: #a0a8b0;
      --accent: #4a90e2;
      --accent-hover: #357abd;
      --accent-glow: rgba(74, 144, 226, 0.3);
      --error-bg: #2d1b1b;
      --error-border: #5c2b2b;
      --error-text: #e6a5a5;
      --border: #2a3441;
      --shadow: 0 12px 32px rgba(0, 0, 0, 0.6);
    }
    * {
      box-sizing: border-box;
    }
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    body {
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Ubuntu, Arial, sans-serif;
      color: var(--text);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: var(--bg);
      background-attachment: fixed;
    }
    .card {
      width: 100%;
      max-width: 420px;
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 40px;
      box-shadow: var(--shadow);
      position: relative;
      overflow: hidden;
      animation: fadeInUp 0.6s ease-out;
    }
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--accent), var(--accent-hover));
      border-radius: 12px 12px 0 0;
    }
    .logo {
      width: 72px;
      height: 72px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 24px;
      background: linear-gradient(135deg, var(--panel-hover), var(--panel));
      border: 2px solid var(--accent);
      box-shadow: 0 8px 20px var(--accent-glow);
      position: relative;
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0%, 100% {
        box-shadow: 0 8px 20px var(--accent-glow);
      }
      50% {
        box-shadow: 0 8px 30px rgba(74, 144, 226, 0.5);
      }
    }
    .logo svg {
      width: 36px;
      height: 36px;
      color: var(--accent);
    }
    h1 {
      margin: 0 0 8px;
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      color: var(--text);
      letter-spacing: -0.02em;
    }
    .subtitle {
      color: var(--muted);
      text-align: center;
      margin: 0 0 32px;
      font-size: 16px;
      font-weight: 400;
      opacity: 0.9;
    }
    .form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .field {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    label {
      font-size: 14px;
      font-weight: 500;
      color: var(--text);
    }
    .input-wrap {
      position: relative;
    }
    .input-wrap svg {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      width: 18px;
      height: 18px;
      color: var(--muted);
      transition: color 0.2s ease;
    }
    input[type="text"], input[type="password"] {
      height: 48px;
      width: 100%;
      padding: 0 16px 0 44px;
      font-size: 16px;
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      background: var(--panel-hover);
      outline: none;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    input::placeholder {
      color: var(--muted);
      opacity: 0.7;
    }
    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-glow);
    }
    input:focus + .input-wrap svg {
      color: var(--accent);
    }
    .btn {
      height: 48px;
      appearance: none;
      border: none;
      cursor: pointer;
      background: linear-gradient(135deg, var(--accent), var(--accent-hover));
      color: var(--text);
      font-weight: 600;
      padding: 0 20px;
      border-radius: 8px;
      font-size: 16px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 4px 16px var(--accent-glow);
    }
    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(74, 144, 226, 0.4);
    }
    .btn:active {
      transform: translateY(0);
    }
    .btn svg {
      width: 18px;
      height: 18px;
      stroke: var(--text);
    }
    .alert-error {
      background: var(--error-bg);
      border: 1px solid var(--error-border);
      color: var(--error-text);
      border-radius: 8px;
      padding: 14px 16px;
      display: flex;
      gap: 10px;
      align-items: center;
      margin-bottom: 20px;
      animation: slideIn 0.4s ease-out;
    }
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-10px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    .divider {
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--border), transparent);
      margin: 28px 0 14px;
    }
    .foot {
      color: var(--muted);
      text-align: center;
      font-size: 13px;
      margin-top: 16px;
      font-weight: 400;
    }
    :focus-visible {
      outline: 2px solid var(--accent);
      outline-offset: 2px;
    }
    @media (max-width: 480px) {
      .card {
        padding: 28px;
        max-width: 90vw;
      }
      h1 {
        font-size: 24px;
      }
      .logo {
        width: 64px;
        height: 64px;
      }
      .logo svg {
        width: 32px;
        height: 32px;
      }
    }
  </style>
</head>
<body>
  <div class="card" role="region" aria-labelledby="sfems-title">
    <div class="logo" aria-hidden="true" title="Forensic Investigation">
      <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/>
        <path d="m21 21-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
    </div>

    <h1 id="sfems-title">SFEMS Login</h1>
    <p class="subtitle">Forensic Evidence Management System</p>

    <?php if ($error): ?>
      <div class="alert-error" role="alert" aria-live="assertive">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle cx="12" cy="12" r="9" stroke="#e6a5a5" stroke-width="1.6"/>
          <path d="M12 7v7m0 3v.5" stroke="#e6a5a5" stroke-width="1.8" stroke-linecap="round"/>
        </svg>
        <div><?= htmlspecialchars($error) ?></div>
      </div>
    <?php endif; ?>

    <form class="form" method="POST" novalidate>
      <div class="field">
        <label for="email">Email</label>
        <div class="input-wrap">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="1.6"/>
            <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          </svg>
          <input
            type="text"
            id="email"
            name="email"
            required
            inputmode="email"
            autocomplete="username"
            placeholder="you@example.com"
          >
        </div>
      </div>

      <div class="field">
        <label for="password">Password</label>
        <div class="input-wrap">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="4" y="10" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.6"/>
            <path d="M8 10V8a4 4 0 0 1 8 0v2" stroke="currentColor" stroke-width="1.6"/>
          </svg>
          <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="••••••••"
          >
        </div>
      </div>

      <button class="btn" type="submit" title="Login">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <path d="M12 3l7 3v6c0 5-3 8-7 9-4-1-7-4-7-9V6l7-3z" stroke="currentColor" stroke-width="1.7"/>
          <path d="M9 13a3 3 0 0 1 6 0v2H9v-2z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
        </svg>
        Login
      </button>

      <div class="divider" aria-hidden="true"></div>
      <div class="foot">Secure Access • Authorized Personnel Only</div>
    </form>
  </div>
</body>
</html>
