<?php
// ...existing code...
<?php
$brand = 'gkb';
$title = 'Simple Homepage';
$features = ['Responsive design','Reusable components','Small, readable CSS'];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  // very basic validation
  if ($name === '' || $email === '') {
    $notice = 'Please provide your name and email.';
  } else {
    $notice = 'Thanks, ' . htmlspecialchars($name) . ' — we received your message.';
    // here you could send email or save to DB
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <style>
    :root { --accent: #2563eb; --muted:#6b7280; --bg:#f8fafc; }
    body { font-family: Inter, system-ui, Arial, sans-serif; margin:0; background:var(--bg); color:#111; }
    header { background:white; border-bottom:1px solid #e6e9ee; padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; }
    .brand { font-weight:700; color:var(--accent); }
    nav a { margin-left:1rem; color:var(--muted); text-decoration:none; }
    .container { max-width:900px; margin:2.5rem auto; padding:0 1rem; }
    .hero { background:white; border-radius:8px; padding:2rem; box-shadow:0 6px 18px rgba(16,24,40,0.06); }
    h1 { margin:0 0 .5rem 0; }
    p.lead { margin:0 0 1.25rem 0; color:var(--muted); }
    .btn { display:inline-block; background:var(--accent); color:white; padding:.6rem .9rem; border-radius:6px; text-decoration:none; }
    footer { text-align:center; color:var(--muted); font-size:.9rem; margin:3rem 0; }
    .notice { margin:1rem 0; padding:.6rem 1rem; background:#e6f0ff; border:1px solid #cfe0ff; border-radius:6px; color:#013a87; }
    form { margin-top:1rem; display:grid; gap:.5rem; max-width:420px; }
    input, textarea { padding:.5rem; border:1px solid #e6e9ee; border-radius:6px; }
    @media (max-width:520px){ header{padding:0.75rem 1rem} .container{margin:1.25rem auto} }
  </style>
</head>
<body>
  <header>
    <div class="brand"><?= htmlspecialchars($brand) ?></div>
    <nav>
      <a href="#about">About</a>
      <a href="#features">Features</a>
      <a href="#contact">Contact</a>
    </nav>
  </header>

  <main class="container">
    <section class="hero" id="home">
      <h1>Welcome to <?= htmlspecialchars($brand) ?></h1>
      <p class="lead">A minimal, responsive homepage template — powered by PHP.</p>
      <a class="btn" href="#about">Learn more</a>
    </section>

    <section id="about" style="margin-top:1.5rem">
      <h2>About</h2>
      <p style="color:var(--muted)">This page is rendered with PHP. Edit variables at the top of index.php to customize content.</p>
    </section>

    <section id="features" style="margin-top:1rem">
      <h2>Features</h2>
      <ul style="color:var(--muted)">
        <?php foreach ($features as $f): ?>
          <li><?= htmlspecialchars($f) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section id="contact" style="margin-top:1rem">
      <h2>Contact</h2>
      <?php if ($notice): ?>
        <div class="notice"><?= $notice ?></div>
      <?php endif; ?>
      <form method="post" action="#contact" novalidate>
        <input type="text" name="name" placeholder="Your name" />
        <input type="email" name="email" placeholder="Your email" />
        <textarea name="message" rows="4" placeholder="Message (optional)"></textarea>
        <button class="btn" type="submit">Send</button>
      </form>
    </section>
  </main>

  <footer>
    © <?= date('Y') ?> <?= htmlspecialchars($brand) ?> · Built with PHP, HTML & CSS
  </footer>
</body>
</html>
// ...existing code...