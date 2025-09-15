<?php
// result.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>EQ Test — Results</title>
  <style>
    /* Internal CSS — polished result UI */
    :root{
      --bg:#071528; --card:#081826; --accent:#7ee7c2; --accent2:#7cc4ff; --muted:#9fb0c6;
      --radius:16px; --ff: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    }
    *{box-sizing:border-box}
    body{margin:0; font-family:var(--ff); background:linear-gradient(180deg,#04121c,#06202b); color:#e9fbf5;
      min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;}
    .wrap{width:100%; max-width:1000px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:20px; padding:22px; border:1px solid rgba(255,255,255,0.03); box-shadow: 0 16px 40px rgba(2,6,23,0.6)}
    header{display:flex; justify-content:space-between; align-items:center; gap:12px}
    header h2{margin:0; font-size:20px}
    .scoreBox{display:flex; gap:18px; margin-top:18px; align-items:center; flex-wrap:wrap}
    .score{
      width:220px; height:220px; border-radius:18px; background:linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.005));
      display:flex; flex-direction:column; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,0.02)
    }
    .score .num{font-size:44px; font-weight:800; color:var(--accent)}
    .panels{flex:1; display:grid; grid-template-columns:repeat(3,1fr); gap:12px}
    .panel{padding:12px; border-radius:12px; background:rgba(255,255,255,0.01); border:1px solid rgba(255,255,255,0.02)}
    .panel h4{margin:0 0 6px; font-size:14px}
    .panel .val{font-weight:800; font-size:18px}
    .recommend{margin-top:14px; padding:12px; border-radius:12px; background:linear-gradient(90deg, rgba(110,231,183,0.03), rgba(96,165,250,0.02)); border:1px solid rgba(110,231,183,0.04)}
    .actions{display:flex; gap:10px; margin-top:12px}
    .btn{padding:10px 14px; border-radius:10px; border:0; cursor:pointer; font-weight:700}
    .btn.primary{background:linear-gradient(90deg,var(--accent), var(--accent2)); color:#052023}
    .btn.ghost{background:transparent; color:var(--muted); border:1px solid rgba(255,255,255,0.03)}
    footer{margin-top:12px; color:var(--muted); font-size:13px}
    @media (max-width:800px){
      .panels{grid-template-columns:1fr}
      .scoreBox{flex-direction:column; align-items:stretch}
      .score{width:100%; height:160px}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card" id="resultCard" aria-live="polite">
      <header>
        <h2>Your EQ Results</h2>
        <div id="dateText" style="color:var(--muted);font-size:13px"></div>
      </header>
 
      <div class="scoreBox">
        <div class="score">
          <div style="font-size:13px;color:var(--muted)">Overall EQ</div>
          <div class="num" id="scoreNum">--%</div>
          <div style="font-size:13px;color:var(--muted); margin-top:6px" id="scoreLabel">Loading...</div>
        </div>
 
        <div class="panels" id="panels">
          <!-- three panels for pillars -->
        </div>
      </div>
 
      <div class="recommend" id="recommend">
        <!-- personalized feedback -->
      </div>
 
      <div class="actions">
        <button class="btn primary" id="retakeBtn">Retake Test</button>
        <button class="btn ghost" id="shareBtn">Share Result (copy)</button>
        <button class="btn ghost" id="downloadBtn">Download Report (JSON)</button>
      </div>
 
      <footer>Results stored locally on your device. You can retake or clear them anytime.</footer>
    </div>
  </div>
 
  <script>
    // Load result from localStorage
    const resultRaw = localStorage.getItem('eq_result');
    if(!resultRaw){
      // No result — redirect to quiz
      if(confirm('No test result found. Go take the test now?')) {
        window.location.href = 'quiz.php';
      } else {
        document.getElementById('resultCard').innerHTML = '<div style="padding:18px;color:var(--muted)">No results available. Use the Start Test page to begin.</div>';
      }
      throw('no result');
    }
 
    const result = JSON.parse(resultRaw);
 
    // show date
    const d = new Date(result.date);
    document.getElementById('dateText').textContent = d.toLocaleString();
 
    const percent = result.percent;
    document.getElementById('scoreNum').textContent = percent + '%';
 
    // Determine label
    let label = '';
    if(percent >= 80) label = 'High EQ — Strong';
    else if(percent >= 50) label = 'Moderate EQ — Growing';
    else label = 'Low EQ — Opportunity';
 
    document.getElementById('scoreLabel').textContent = label;
 
    // Panels for pillars
    const panelsEl = document.getElementById('panels');
    const pillars = Object.keys(result.breakdown);
    pillars.forEach(pillar => {
      const val = result.breakdown[pillar];
      const max = result.counts[pillar];
      const pct = Math.round((val / max) * 100);
      const panel = document.createElement('div');
      panel.className = 'panel';
      panel.innerHTML = `<h4>${pillar}</h4>
        <div class="val">${val} / ${max}</div>
        <div style="font-size:13px;color:var(--muted);margin-top:8px">${pct}%</div>`;
      panelsEl.appendChild(panel);
    });
 
    // Personalized feedback logic
    function feedbackFor(pillar, val, max){
      const pct = Math.round((val/max)*100);
      if(pct >= 80) return {
        title: `${pillar}: Strength`,
        text: `You're strong in ${pillar.toLowerCase()}. Keep using your awareness and strategies to support others and handle pressure.`
      };
      if(pct >= 50) return {
        title: `${pillar}: Developing`,
        text: `You show healthy skills in ${pillar.toLowerCase()}, but there's room to strengthen them. Practice small habits consistently.`
      };
      return {
        title: `${pillar}: Growth needed`,
        text: `This area could improve. Try focused exercises and small daily actions to build skills in ${pillar.toLowerCase()}.`
      };
    }
 
    // build recommendations
    const rec = document.getElementById('recommend');
    let html = `<strong style="display:block;margin-bottom:8px">Personalized feedback & recommended next steps</strong>`;
    pillars.forEach(pillar => {
      const val = result.breakdown[pillar];
      const max = result.counts[pillar];
      const fb = feedbackFor(pillar, val, max);
      html += `<div style="margin-top:8px"><strong>${fb.title}</strong><div style="color:var(--muted);margin-top:6px">${fb.text}</div></div>`;
      // concrete tip per pillar
      if(pillar === 'Self-awareness'){
        html += `<div style="color:var(--muted);font-size:13px;margin-top:6px">Try: 3-min daily reflection (name 3 feelings), keep a quick feelings journal, pause before reacting.</div>`;
      } else if(pillar === 'Empathy'){
        html += `<div style="color:var(--muted);font-size:13px;margin-top:6px">Try: Active listening (repeat back feelings), ask open questions, practice perspective-taking once daily.</div>`;
      } else if(pillar === 'Emotional Regulation'){
        html += `<div style="color:var(--muted);font-size:13px;margin-top:6px">Try: 4-4-8 breathing, brief physical movement when stressed, pre-planned coping strategies for tough days.</div>`;
      }
    });
 
    // overall suggestion
    html += `<div style="margin-top:12px; border-top:1px dashed rgba(255,255,255,0.03); padding-top:10px; color:var(--muted)">
      Overall: ${percent}% — ${label}. Small daily actions (5–10 minutes) compound into meaningful change over weeks.
    </div>`;
 
    rec.innerHTML = html;
 
    // Actions
    document.getElementById('retakeBtn').addEventListener('click', () => {
      // clear result and go to quiz
      if(confirm('Retake the test? This will replace the stored result.')){
        localStorage.removeItem('eq_result');
        localStorage.removeItem('eq_answers');
        window.location.href = 'quiz.php';
      }
    });
 
    document.getElementById('shareBtn').addEventListener('click', () => {
      const shareText = `My EQ Test result: ${percent}% — ${label}. (Self-awareness ${result.breakdown['Self-awareness']}/${result.counts['Self-awareness']}, Empathy ${result.breakdown['Empathy']}/${result.counts['Empathy']}, Regulation ${result.breakdown['Emotional Regulation']}/${result.counts['Emotional Regulation']})`;
      navigator.clipboard.writeText(shareText).then(() => {
        alert('Result copied to clipboard. You can paste it anywhere to share.');
      }, ()=> {
        prompt('Copy this text to share:', shareText);
      });
    });
 
    // Download JSON
    document.getElementById('downloadBtn').addEventListener('click', () => {
      const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(result, null, 2));
      const dl = document.createElement('a');
      dl.setAttribute('href', dataStr);
      dl.setAttribute('download', 'eq-result.json');
      document.body.appendChild(dl);
      dl.click();
      dl.remove();
    });
 
    // Optionally show a visual confetti for high score (lightweight)
    if(percent >= 85){
      // small celebration effect using DOM
      const celebrate = () => {
        for(let i=0;i<18;i++){
          const el = document.createElement('div');
          el.textContent = '🎉';
          el.style.position='fixed';
          el.style.left = (10 + Math.random()*80)+'%';
          el.style.top = (10 + Math.random()*40)+'%';
          el.style.fontSize = (12 + Math.random()*36)+'px';
          el.style.opacity = '0.95';
          el.style.transform = `rotate(${Math.random()*360}deg)`;
          el.style.transition = 'transform 1.6s ease, opacity 1.6s ease, top 1.6s ease';
          document.body.appendChild(el);
          setTimeout(()=> { el.style.top = (80 + Math.random()*10)+'%'; el.style.opacity='0'; }, 60);
          setTimeout(()=> el.remove(), 1800);
        }
      };
      setTimeout(celebrate, 400);
    }
  </script>
</body>
</html>
