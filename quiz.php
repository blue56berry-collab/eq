<?php
// quiz.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>EQ Test — Quiz</title>
  <style>
    /* Internal CSS — attractive, readable test UI */
    :root{
      --bg:#071227; --card:#071827; --accent:#7ee7c2; --muted:#9fb0c6; --glass: rgba(255,255,255,0.03);
      --radius:14px; --ff: Inter, system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    }
    *{box-sizing:border-box}
    body{
      margin:0; font-family:var(--ff); background:linear-gradient(180deg,#051222,#071427); color:#eaf6f1;
      min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px;
    }
 
    .wrap{width:100%; max-width:960px}
    .card{
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border-radius:18px; padding:18px; box-shadow:0 12px 30px rgba(2,6,23,0.6);
      border:1px solid rgba(255,255,255,0.03);
    }
 
    header{display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px}
    header h2{margin:0; font-size:20px}
    .progress{font-size:13px; color:var(--muted)}
 
    .question{
      padding:14px; border-radius:12px; background:rgba(255,255,255,0.01); margin-bottom:14px;
      border:1px solid rgba(255,255,255,0.02)
    }
    .qtext{font-weight:700; margin-bottom:10px}
    .opts{display:grid; gap:10px}
    .opt{
      display:flex; align-items:center; gap:12px; padding:10px; border-radius:10px; cursor:pointer;
      border:1px solid rgba(255,255,255,0.02); user-select:none;
      transition: transform .12s ease, box-shadow .12s ease;
      background:linear-gradient(180deg, rgba(255,255,255,0.006), transparent);
    }
    .opt:hover{transform:translateY(-4px)}
    .opt input{appearance:none; width:18px; height:18px; border-radius:6px; border:2px solid rgba(255,255,255,0.06)}
    .opt.selected{box-shadow: 0 10px 24px rgba(2,6,23,0.5); border:1px solid rgba(110,231,183,0.08); background: linear-gradient(90deg, rgba(110,231,183,0.05), rgba(96,165,250,0.03));}
    .nav{display:flex; gap:10px; justify-content:space-between; margin-top:12px; align-items:center}
    .btn{padding:10px 14px; border-radius:10px; border:0; cursor:pointer; font-weight:700}
    .btn.secondary{background:transparent; color:var(--muted);}
    .btn.primary{background:linear-gradient(90deg,var(--accent), #60a5fa); color:#052023; box-shadow: 0 8px 22px rgba(96,165,250,0.12) }
 
    .summary{color:var(--muted); font-size:14px; margin-top:8px}
 
    footer{margin-top:14px; text-align:center; color:var(--muted); font-size:13px}
 
    @media (max-width:700px){
      .opt{font-size:14px}
      header h2{font-size:16px}
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card" role="application" aria-labelledby="testTitle">
      <header>
        <h2 id="testTitle">EQ Test — Questions</h2>
        <div class="progress" id="progress">Question 1 / 15</div>
      </header>
 
      <main id="quizArea">
        <!-- Questions loaded by JS -->
      </main>
 
      <div class="nav">
        <div>
          <button class="btn secondary" id="prevBtn" aria-label="Previous question">◀ Previous</button>
        </div>
        <div style="display:flex; gap:10px;">
          <button class="btn secondary" id="saveBtn">Save & Continue</button>
          <button class="btn primary" id="nextBtn">Next ▶</button>
        </div>
      </div>
 
      <div class="summary" id="summaryText">Tip: Choose the option that most closely reflects how you usually behave.</div>
    </div>
 
    <footer>Answers are kept only on your device. You may retake the test anytime.</footer>
  </div>
 
  <script>
    // ======= Questions (15) =======
    const QUESTIONS = [
      { id:1, pillar:'Self-awareness', q: "I notice how my emotions affect my decisions.", opts:[
        {t:"Strongly disagree", v:0},{t:"Disagree", v:1},{t:"Agree", v:2},{t:"Strongly agree", v:3}
      ]},
      { id:2, pillar:'Self-awareness', q: "I can name the feeling I have (e.g., frustrated, anxious) when it arises.", opts:[
        {t:"Strongly disagree", v:0},{t:"Disagree", v:1},{t:"Agree", v:2},{t:"Strongly agree", v:3}
      ]},
      { id:3, pillar:'Self-awareness', q: "I reflect on past actions to understand why I reacted a certain way.", opts:[
        {t:"Never", v:0},{t:"Sometimes", v:1},{t:"Often", v:2},{t:"Almost always", v:3}
      ]},
      { id:4, pillar:'Empathy', q: "I try to understand how other people feel before responding.", opts:[
        {t:"Strongly disagree", v:0},{t:"Disagree", v:1},{t:"Agree", v:2},{t:"Strongly agree", v:3}
      ]},
      { id:5, pillar:'Empathy', q: "When someone is upset, I can tell whether they want advice or just want to vent.", opts:[
        {t:"Never", v:0},{t:"Sometimes", v:1},{t:"Often", v:2},{t:"Usually", v:3}
      ]},
      { id:6, pillar:'Empathy', q: "I adapt my communication style depending on who I’m talking to.", opts:[
        {t:"Rarely", v:0},{t:"Occasionally", v:1},{t:"Most times", v:2},{t:"Always", v:3}
      ]},
      { id:7, pillar:'Emotional Regulation', q: "When I feel angry, I can calm down before I act.", opts:[
        {t:"Never", v:0},{t:"Rarely", v:1},{t:"Sometimes", v:2},{t:"Usually", v:3}
      ]},
      { id:8, pillar:'Emotional Regulation', q: "I find healthy ways to manage stress (exercise, talk, breathing).", opts:[
        {t:"No", v:0},{t:"Not really", v:1},{t:"Sometimes", v:2},{t:"Yes, regularly", v:3}
      ]},
      { id:9, pillar:'Emotional Regulation', q: "I can keep focused and productive even when upset.", opts:[
        {t:"Strongly disagree", v:0},{t:"Disagree", v:1},{t:"Agree", v:2},{t:"Strongly agree", v:3}
      ]},
      { id:10, pillar:'Self-awareness', q: "I know my biggest emotional triggers.", opts:[
        {t:"No idea", v:0},{t:"A little", v:1},{t:"Mostly", v:2},{t:"Absolutely", v:3}
      ]},
      { id:11, pillar:'Empathy', q: "I can tell when someone is pretending they're OK.", opts:[
        {t:"Never", v:0},{t:"Sometimes", v:1},{t:"Often", v:2},{t:"Usually", v:3}
      ]},
      { id:12, pillar:'Emotional Regulation', q: "I apologize or fix things quickly when my emotions caused harm.", opts:[
        {t:"Never", v:0},{t:"Rarely", v:1},{t:"Sometimes", v:2},{t:"Usually", v:3}
      ]},
      { id:13, pillar:'Empathy', q: "I consider others’ perspectives even if I disagree.", opts:[
        {t:"Never", v:0},{t:"Sometimes", v:1},{t:"Often", v:2},{t:"Always", v:3}
      ]},
      { id:14, pillar:'Self-awareness', q: "I value feedback about how my emotions affect others.", opts:[
        {t:"Strongly disagree", v:0},{t:"Disagree", v:1},{t:"Agree", v:2},{t:"Strongly agree", v:3}
      ]},
      { id:15, pillar:'Emotional Regulation', q: "I plan ahead to prevent emotional overload during stressful times.", opts:[
        {t:"Never", v:0},{t:"Sometimes", v:1},{t:"Often", v:2},{t:"Usually", v:3}
      ]}
    ];
 
    // ======= state =======
    let current = 0;
    const answers = new Array(QUESTIONS.length).fill(null); // store v values
 
    const quizArea = document.getElementById('quizArea');
    const progress = document.getElementById('progress');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const saveBtn = document.getElementById('saveBtn');
 
    function renderQuestion(idx){
      const q = QUESTIONS[idx];
      progress.textContent = `Question ${idx+1} / ${QUESTIONS.length}`;
 
      let html = `<div class="question" aria-live="polite">
        <div class="qtext">${q.q}</div>
        <div class="opts" role="list">`;
      q.opts.forEach((opt, i) => {
        const selected = (answers[idx] === opt.v) ? 'selected' : '';
        html += `<div class="opt ${selected}" role="listitem" data-opt="${i}">
            <label style="display:flex;align-items:center;gap:10px;width:100%;cursor:pointer">
              <input type="radio" name="q${q.id}" ${answers[idx]===opt.v ? 'checked':''} value="${opt.v}" aria-label="${opt.t}" />
              <div style="flex:1">
                <div style="font-weight:600">${opt.t}</div>
              </div>
            </label>
          </div>`;
      });
      html += `</div></div>`;
 
      quizArea.innerHTML = html;
 
      // attach listeners for selection
      document.querySelectorAll('.opt').forEach((el, i) => {
        el.addEventListener('click', () => {
          const v = q.opts[i].v;
          answers[idx] = v;
          // Visual selection
          document.querySelectorAll('.opt').forEach(x=> x.classList.remove('selected'));
          el.classList.add('selected');
          // set radio as checked
          const input = el.querySelector('input');
          if(input) input.checked = true;
        });
      });
 
      // auto-focus first option for accessibility
      const firstInput = quizArea.querySelector('input');
      if(firstInput) firstInput.focus();
    }
 
    // navigation
    prevBtn.addEventListener('click', () => {
      if(current > 0){ current--; renderQuestion(current); }
    });
 
    nextBtn.addEventListener('click', () => {
      // if not answered, encourage to choose but allow skipping
      if(answers[current] === null){
        if(!confirm('You did not select an answer for this question. Continue anyway?')) return;
      }
      if(current < QUESTIONS.length - 1){
        current++; renderQuestion(current);
      } else {
        // finish -> calculate score and redirect to results
        finishAndRedirect();
      }
    });
 
    saveBtn.addEventListener('click', () => {
      // Save state to localStorage to allow continuation later
      localStorage.setItem('eq_answers', JSON.stringify(answers));
      alert('Progress saved locally. You can continue anytime on this device.');
    });
 
    // load saved if any
    (function tryLoad(){
      const saved = localStorage.getItem('eq_answers');
      if(saved){
        if(confirm('Found a saved attempt on this device. Load it?')){
          const arr = JSON.parse(saved);
          for(let i=0;i<Math.min(arr.length, answers.length);i++) answers[i]=arr[i];
        } else {
          localStorage.removeItem('eq_answers');
        }
      }
      renderQuestion(current);
    })();
 
    // Calculation + redirection (JS-based)
    function finishAndRedirect(){
      // Ensure user wants to finish
      if(!confirm('Submit your answers and view results?')) return;
 
      // compute totals
      let total = 0;
      const breakdown = { 'Self-awareness':0, 'Empathy':0, 'Emotional Regulation':0 };
      const counts = { 'Self-awareness':0, 'Empathy':0, 'Emotional Regulation':0 };
 
      QUESTIONS.forEach((q,i) => {
        const v = (answers[i] === null) ? 0 : answers[i];
        total += v;
        breakdown[q.pillar] += v;
        counts[q.pillar] += 3; // maximum per question is 3
      });
 
      const maxTotal = QUESTIONS.length * 3;
      const percent = Math.round((total / maxTotal) * 100);
 
      // prepare result object
      const result = {
        total, maxTotal, percent, breakdown, counts, answers, date: new Date().toISOString()
      };
 
      // Save to localStorage for result.php to read
      localStorage.setItem('eq_result', JSON.stringify(result));
      // Also clear saved answers (optional)
      localStorage.removeItem('eq_answers');
 
      // JS redirect to result.php (no PHP redirect)
      window.location.href = 'result.php';
    }
 
    // keyboard navigation: left/right
    document.addEventListener('keydown', (e) => {
      if(e.key === 'ArrowRight') nextBtn.click();
      if(e.key === 'ArrowLeft') prevBtn.click();
    });
 
  </script>
</body>
</html>
