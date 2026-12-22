<?php
/**
 * Notice Board Page
 * Displays notices from database
 */

require_once 'config/database.php';

// Fetch active notices
$pdo = getDBConnection();
$notices = $pdo->query("
    SELECT * FROM notices
    WHERE is_active = 1
    ORDER BY publish_date DESC, created_at DESC
")->fetchAll();

include 'head-layout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notice Board | Govt. ITI</title>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root{
  --primary:#0f4c81;
  --accent:#1fa67a;
  --light:#f4f8fb;
  --text:#1f2933;
}

/* RESET */
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Segoe UI',Arial,sans-serif;
  background:var(--light);
  color:var(--text);
}

/* HEADER */
.notice-header{
  background:linear-gradient(135deg,var(--primary),var(--accent));
  color:#fff;
  padding:40px 20px;
  text-align:center;
}
.notice-header h1{
  font-size:32px;
  margin-bottom:10px;
}
.notice-header p{
  opacity:.9;
}

/* CONTAINER */
.container{
  max-width:1100px;
  margin:40px auto;
  padding:0 20px;
}

/* NOTICE CARD */
.notice-card{
  background:#fff;
  border-left:6px solid var(--accent);
  border-radius:10px;
  padding:20px 25px;
  margin-bottom:25px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:20px;

  opacity:0;
  transform:translateY(30px);
  animation:fadeSlide .6s ease forwards;
}
.notice-card:nth-child(2){animation-delay:.1s;}
.notice-card:nth-child(3){animation-delay:.2s;}
.notice-card:nth-child(4){animation-delay:.3s;}
.notice-card:nth-child(5){animation-delay:.4s;}
.notice-card:nth-child(6){animation-delay:.5s;}

@keyframes fadeSlide{
  to{opacity:1;transform:translateY(0);}
}

/* LEFT */
.notice-left{
  flex:1;
}
.notice-title{
  font-size:18px;
  font-weight:800;
  color:var(--primary);
  margin-bottom:6px;
}
.notice-content{
  font-size:14px;
  color:#666;
  margin-bottom:8px;
  line-height:1.5;
}
.notice-meta{
  font-size:13px;
  color:#555;
}
.notice-meta i{
  color:var(--accent);
  margin-right:6px;
}

/* BADGE */
.badge-new{
  background:#dc2626;
  color:#fff;
  font-size:11px;
  font-weight:700;
  padding:4px 8px;
  border-radius:20px;
  margin-left:10px;
  animation:blink 1s infinite;
}
.badge-attachment{
  background:#3b82f6;
  color:#fff;
  font-size:10px;
  font-weight:600;
  padding:3px 8px;
  border-radius:20px;
  margin-left:8px;
}
.badge-attachment.pdf{
  background:#ef4444;
}
.badge-attachment.image{
  background:#10b981;
}
@keyframes blink{
  50%{opacity:.4;}
}

/* RIGHT */
.notice-actions a{
  display:inline-block;
  margin-left:10px;
  padding:8px 14px;
  font-size:13px;
  font-weight:700;
  border-radius:6px;
  text-decoration:none;
  transition:.25s;
}
.btn-view{
  background:#e0f2fe;
  color:#0369a1;
}
.btn-view:hover{
  background:#0369a1;
  color:#fff;
}
.btn-download{
  background:#ecfdf5;
  color:#047857;
}
.btn-download:hover{
  background:#047857;
  color:#fff;
}

/* EMPTY STATE */
.empty-state{
  text-align:center;
  padding:60px 20px;
  color:#666;
}
.empty-state i{
  font-size:60px;
  color:#ddd;
  margin-bottom:20px;
}

/* MOBILE */
@media(max-width:768px){
  .notice-card{
    flex-direction:column;
    align-items:flex-start;
  }
  .notice-actions{
    width:100%;
    margin-top:10px;
  }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="notice-header">
  <h1><i class="fas fa-bullhorn"></i> Notice Board</h1>
  <p>Government Industrial Training Institute</p>
</div>

<!-- CONTENT -->
<div class="container">

<?php if (empty($notices)): ?>
  <div class="empty-state">
    <i class="fas fa-bell-slash"></i>
    <h3>No Notices Available</h3>
    <p>Check back later for updates and announcements.</p>
  </div>
<?php else: ?>

<?php foreach ($notices as $notice): ?>
  <div class="notice-card">
    <div class="notice-left">
      <div class="notice-title">
        <?= htmlspecialchars($notice['title']) ?>
        <?php if ($notice['is_new']): ?>
          <span class="badge-new">NEW</span>
        <?php endif; ?>
        <?php if ($notice['attachment_type'] === 'pdf'): ?>
          <span class="badge-attachment pdf"><i class="fas fa-file-pdf"></i> PDF</span>
        <?php elseif ($notice['attachment_type'] === 'image'): ?>
          <span class="badge-attachment image"><i class="fas fa-image"></i> Image</span>
        <?php endif; ?>
      </div>
      <?php if ($notice['content']): ?>
      <div class="notice-content">
        <?= htmlspecialchars($notice['content']) ?>
      </div>
      <?php endif; ?>
      <div class="notice-meta">
        <i class="fas fa-calendar"></i> Published: <?= date('d M Y', strtotime($notice['publish_date'])) ?>
      </div>
    </div>
    <div class="notice-actions">
      <?php if ($notice['attachment_path']): ?>
        <a href="/<?= htmlspecialchars($notice['attachment_path']) ?>" class="btn-view" target="_blank">
          <i class="fas fa-eye"></i> View
        </a>
        <a href="/<?= htmlspecialchars($notice['attachment_path']) ?>" class="btn-download" download>
          <i class="fas fa-download"></i> Download
        </a>
      <?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>

<?php endif; ?>

</div>

</body>
</html>
<?php include 'footer.php'; ?>
