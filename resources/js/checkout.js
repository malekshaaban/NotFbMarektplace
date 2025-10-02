// ---- Card field helpers ----
function onlyDigits(str){ return (str||'').replace(/\D+/g,''); }

function luhnOk(numStr){
  let sum = 0, alt = false;
  for (let i = numStr.length - 1; i >= 0; i--){
    let n = Number(numStr[i]);
    if (alt){ n *= 2; if (n > 9) n -= 9; }
    sum += n; alt = !alt;
  }
  return sum % 10 === 0;
}

function isVisa(numStr){
  return /^4\d{12,18}$/.test(numStr);
}

function formatCardValue(raw){
  const d = onlyDigits(raw).slice(0,19);
  return d.replace(/(\d{4})(?=\d)/g, '$1 ').trim();
}

function formatExpValue(raw){
  const d = onlyDigits(raw).slice(0,4);
  if (d.length <= 2) return d;
  return d.slice(0,2) + '/' + d.slice(2);
}

function expValid(mmYY){
  const m = mmYY.match(/^(\d{2})\/(\d{2})$/);
  if (!m) return false;
  const mm = Number(m[1]), yy = Number(m[2]);
  if (mm < 1 || mm > 12) return false;
  const year = 2000 + yy;
  const now = new Date();
  const expEnd = new Date(year, mm, 0, 23, 59, 59, 999);
  return expEnd >= now;
}

// ---- Form logic ----
const form = document.getElementById('payForm');
const nameI = document.getElementById('name');
const cvvI  = document.getElementById('cvv');
const emailI= document.getElementById('email');
const payBtn = document.getElementById('payBtn');

// Simple submit handler: remove old card/expiry validation
form.addEventListener('submit', (e)=>{
  // Prevent double submission
  payBtn.disabled = true;
  payBtn.textContent = 'Processing…';

  // Basic required checks
  let bad = false;
  const mark = el => { el.closest('label').classList.add('is-invalid'); bad = true; };

  if (!nameI.value.trim()) mark(nameI);
  if (!/^\d{3}$/.test(cvvI.value)) mark(cvvI);
  if (!emailI.checkValidity()) mark(emailI);

  if (bad) {
    payBtn.disabled = false;
    payBtn.textContent = `Pay €${payBtn.textContent.replace(/\D/g,'')}`;
    return;
  }

  // Submit to backend
  form.submit();
});


// Utility
function escapeHtml(s){
  return String(s).replace(/[&<>"']/g, m => ({
    '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;'
  }[m]));
}
