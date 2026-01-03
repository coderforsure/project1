let questions = [
  {q:"Capital of Nepal?", opts:["Kathmandu","Pokhara","Biratnagar","Lalitpur"], ans:"Kathmandu"},
  {q:"2 + 2 = ?", opts:["3","4","5","6"], ans:"4"},
  // add medium & hard questions here or fetch from PHP
];

let current=0, score=0, time=20;
const qText=document.getElementById("question-text");
const optsDiv=document.querySelector(".options");
const progress=document.getElementById("progress-bar");
const timerEl=document.getElementById("timer");

function showQuestion(){
  let q = questions[current];
  qText.innerText = q.q;
  optsDiv.innerHTML="";
  q.opts.forEach(opt=>{
    let btn=document.createElement("button");
    btn.className="option-btn";
    btn.innerText=opt;
    btn.onclick=()=> checkAnswer(btn,opt);
    optsDiv.appendChild(btn);
  });
  progress.style.width = (current/questions.length*100)+"%";
  time=20;
  timerEl.innerText="Time Left: 20s";
  startTimer();
}

function startTimer(){
  clearInterval(window.timerInterval);
  window.timerInterval = setInterval(()=>{
    time--;
    timerEl.innerText="Time Left: "+time+"s";
    if(time<=0){
      clearInterval(window.timerInterval);
      current++;
      if(current<questions.length) showQuestion();
      else endQuiz();
    }
  },1000);
}

function checkAnswer(btn,opt){
  if(opt==questions[current].ans){ btn.classList.add("correct"); score++; }
  else{ btn.classList.add("wrong"); }
  clearInterval(window.timerInterval);
  setTimeout(()=>{
    current++;
    if(current<questions.length) showQuestion();
    else endQuiz();
  },800);
}

function endQuiz(){
  qText.innerText="Quiz Finished! Score: "+score+"/"+questions.length;
  optsDiv.innerHTML="";
  progress.style.width="100%";
}

showQuestion();
