<?php
// index.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>EQ Test — Home</title>
  <style>
    /* Internal CSS — polished, modern look */
    :root{
      --bg:#0f1724; --card:#0b1220; --accent:#6ee7b7; --muted:#94a3b8; --glass: rgba(255,255,255,0.04);
      --radius:18px;
      --ff: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0; font-family:var(--ff); background:
      radial-gradient(1000px 600px at 10% 10%, rgba(110,231,183,0.06), transparent 8%),
      radial-gradient(900px 500px at 90% 90%, rgba(99,102,241,0.03), transparent 10%),
      linear-gradient(180deg,#061026 0%, #071428 100%);
      color:#e6eef6; -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
      display:flex; align-items:center; justify-content:center; padding:24px;
    }
 
    .container{
      width:100%; max-width:980px; background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:var(--radius); padding:28px; box-shadow: 0 10px 30px rgba(2,6,23,0.6);
      display:grid; grid-template-columns: 1fr 360px; gap:24px; align-items:center;
      backdrop-filter: blur(6px);
    }
 
    .left{
      padding:18px 12px;
    }
    h1{margin:0 0 8px; font-size:28px; letter-spacing:-0.3px}
    p.lead{margin:0 0 18px; color:var(--muted); line-height:1.5}
    ul.benefits{margin:12px 0 20px; padding-left:18px; color:var(--muted)}
    .btn{
      display:inline-flex; align-items:center; gap:10px;
      background:linear-gradient(90deg,var(--accent), #60a5fa); color:#052023;
      font-weight:600; padding:12px 18px; border-radius:12px; border:0; cursor:pointer;
      box-shadow: 0 6px 18px rgba(99,102,241,0.14), inset 0 -2px 0 rgba(0,0,0,0.06);
      transition:transform .14s ease, box-shadow .14s ease;
      text-decoration:none;
    }
    .btn:hover{transform:translateY(-3px); box-shadow: 0 14px 30px rgba(2,6,23,0.6)}
    .meta{font-size:13px; color:var(--muted); margin-top:12px}
 
    .card{
      background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      padding:18px; border-radius:14px; box-shadow: 0 6px 18px rgba(2,6,23,0.5);
      border: 1px solid rgba(255,255,255,0.03);
    }
 
    .right{
      display:flex; flex-direction:column; gap:14px;
    }
    .stat{
      display:flex; align-items:center; justify-content:space-between;
      gap:12px;
    }
    .stat .num{font-weight:700; font-size:20px; color:var(--accent)}
    .small{font-size:13px; color:var(--muted)}
 
    footer{grid-column:1/-1; margin-top:12px; text-align:center; color:var(--muted); font-size:13px}
 
    @media (max-width:880px){
      .container{grid-template-columns:1fr; padding:18px}
      .right{order:3}
    }
  </style>
</head>
<body>
  <main class="container" role="main">
    <section class="left">
      <h1>Emotional Intelligence (EQ) Test</h1>
      <p class="lead">Understand your emotional strengths and growth areas. This short, research-inspired quiz evaluates self-awareness, empathy, and emotional regulation — then gives practical recommendations you can use immediately.</p>
 
      <div class="card">
        <strong>Why EQ matters</strong>
        <ul class="benefits">
          <li>Helps you manage stress and make clearer decisions.</li>
          <li>Improves relationships and communication.</li>
          <li>Boosts resilience and leadership skills.</li>
        </ul>
 
        <div style="display:flex; gap:12px; align-items:center;">
          <button class="btn" id="startBtn" aria-label="Start EQ Test">
            ▶ Start Test
          </button>
          <div class="meta">~10–12 minutes • 15 questions • Private (answers stay on your device)</div>
        </div>
      </div>
 
      <p style="margin-top:14px; color:var(--muted)">Tip: Answer honestly — there's no right or wrong. The better the honesty, the better the insights.</p>
    </section>
 
    <aside class="right">
      <div class="card stat">
        <div>
          <div class="small">EQ Quick Facts</div>
          <div class="num">3 pillars</div>
        </div>
        <div style="text-align:right">
          <div class="small">Questions</div>
          <div class="num">15</div>
        </div>
      </div>
 
      <div class="card">
        <div class="small">Scoring</div>
        <div style="font-weight:700; margin-top:6px">Low • Moderate • High</div>
        <div class="small" style="margin-top:8px">Results show strengths, areas to practice, and specific actions to improve your EQ.</div>
      </div>
 
      <div class="card" style="text-align:center">
        <div style="font-weight:700">Ready to grow?</div>
        <div class="small" style="margin-top:6px">You can retake anytime. Your results are stored locally for sharing if you choose.</div>
      </div>
    </aside>
 
    <footer>Built with care • Local-only answers • No account required</footer>
  </main>
 
  <script>
    document.getElementById('startBtn').addEventListener('click', function(){
      // Use JS redirection to quiz.php (as requested)
      window.location.href = 'quiz.php';
    });
  </script>
</body>
</html>
