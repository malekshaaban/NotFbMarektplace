{{-- resources/views/profile-min.blade.php --}}
@php
  /** Optionally pass a $user model; these fallbacks keep the demo working */
  $displayName = $user->name ?? 'Sara Ali';
  $username    = $user->username ?? 'sara.ali';
  $bio         = $user->bio ?? '—';
  $stats = [
    'posts'     => $user->posts_count ?? 12,
    'products'  => 0,
    'followers' => 1245,
    'following' => 182,
  ];
@endphp
<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Profile — {{ config('app.name','NotFbMarketplace') }}</title>
  <style>
    :root{
      --bg:#0c1116; --card:#0f1720; --text:#e6edf3; --muted:#a2b3c5;
      --primary:#14B8A6; --primary-600:#0D9488; --ring:#99F6E4;
      --border:rgba(255,255,255,.10); --radius:16px; --shadow:0 12px 30px rgba(0,0,0,.35);
      --font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Inter,Arial,"Noto Sans",sans-serif;
      --mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace;
    }
    *{ box-sizing:border-box } html,body{ height:100% }
    body{
      margin:0; color:var(--text);
      background:
        radial-gradient(1200px 800px at 80% -20%, #14202b 0%, transparent 70%),
        radial-gradient(900px 700px at -10% 110%, #14242e 0%, transparent 70%),
        var(--bg);
      font:14px/1.5 var(--font);
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
    }
    .page{ max-width:1100px; margin:24px auto; padding:0 24px }
    .profile{
      background: color-mix(in srgb, var(--card) 92%, black 8%);
      border:1px solid var(--border); border-radius:var(--radius);
      box-shadow:var(--shadow); overflow:hidden;
    }
    .cover{
      height:220px;
      background:
        linear-gradient(180deg, rgba(255,255,255,.04), transparent),
        radial-gradient(800px 400px at 80% 20%, color-mix(in srgb, var(--primary) 20%, transparent), transparent 70%),
        #0e1723;
      position:relative;
    }
    .cover--img{ background-size:cover; background-position:center }
    .cover__edit{
      position:absolute; right:14px; bottom:14px;
      padding:8px 12px; border-radius:10px; border:1px solid var(--border);
      background:rgba(0,0,0,.35); color:#e6edf3; cursor:pointer;
    }
    .profile__head{ display:grid; grid-template-columns: 180px 1fr auto; gap:16px; padding:16px 18px }
    @media (max-width:720px){ .profile__head{ grid-template-columns: 1fr; padding-top:70px } }
    .avatar{
      width:140px; height:140px; border-radius:50%; overflow:hidden;
      border:4px solid #0f1720; margin-top:-70px; position:relative;
      background:#0b131c; display:grid; place-items:center;
    }
    .avatar img{ width:100%; height:100%; object-fit:cover }
    .avatar__edit{
      position:absolute; right:8px; bottom:8px;
      border:1px solid var(--border);
      background:rgba(0,0,0,.5); color:#fff;
      border-radius:50%; width:34px; height:34px; cursor:pointer;
    }
    .profile__meta{ display:flex; flex-direction:column; gap:4px; align-self:end }
    .profile__name{ margin:0; font-size:20px }
    .profile__user{ color:#cfe6dd; font-family:var(--mono); opacity:.85 }
    .profile__bio{
      margin: 6px 0 0;
      color: var(--muted);
      font-size: 13px;
      line-height: 1.45;
      max-width: 60ch;
      overflow: hidden;
      text-overflow: ellipsis;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
    }
    .profile__stats{ display:flex; gap:14px; flex-wrap:wrap; color:#cfe6dd; font-size:13px }
    .profile__stats strong{ color:#e6edf3 }
    .profile__actions{ display:flex; gap:10px; justify-self:end; align-self:end }
    .btn{ display:inline-flex; align-items:center; justify-content:center; gap:8px;
      padding:10px 14px; border-radius:12px; border:1px solid transparent;
      cursor:pointer; font-weight:600; user-select:none;
      transition:transform .04s, background .2s, border-color .2s, box-shadow .2s;
    }
    .btn:active{ transform:translateY(1px) }
    .btn-ghost{ background:transparent; color:#cfe6dd; border-color:var(--border) }
    .btn-ghost:hover{ background:rgba(255,255,255,.06) }
    .btn-primary{
      background:linear-gradient(180deg, var(--primary), var(--primary-600));
      color:#051d1a; box-shadow:0 10px 24px color-mix(in srgb, var(--primary) 30%, transparent);
    }
    .btn-primary:hover{ background:linear-gradient(180deg, var(--primary-600), #0b7a6f) }
    .btn-sm{ padding:8px 10px; border-radius:10px; font-size:13px }
    .tabs{
      display:flex; gap:10px; padding:10px 18px;
      border-top:1px solid var(--border); border-bottom:1px solid var(--border);
      background:rgba(255,255,255,.02); justify-content:center; flex-wrap:wrap;
    }
    .tab{
      background:transparent; color:#cfe6dd; border:1px solid var(--border);
      padding:10px 14px; border-radius:999px; cursor:pointer; font-weight:600; min-width:120px;
    }
    .tab.is-active{ background: color-mix(in srgb, var(--primary) 18%, transparent); color:#d1faf5 }
    .panel{ display:none; padding:18px } .panel.is-active{ display:block }
    .hint{ font-size:12px; color:#a2b3c5 }
    .drawer{ position:fixed; inset:0; display:none; background: rgba(0,0,0,.4); z-index:60 }
    .drawer.is-open{ display:block }
    .drawer__card{ position:absolute; right:0; top:0; height:100%; width:min(520px, 96vw);
      background: color-mix(in srgb, var(--card) 92%, black 8%); border-left:1px solid var(--border); box-shadow: var(--shadow); overflow:auto; }
    .drawer__head{ display:flex; justify-content:space-between; align-items:center; padding:14px 16px; border-bottom:1px solid var(--border) }
    .drawer__actions{ display:flex; gap:10px; justify-content:flex-start; padding:16px 10px 16px 0 }
    .form-grid{ display:grid; grid-template-columns: 160px 1fr; gap:12px 14px; padding:14px 16px }
    @media (max-width:640px){ .form-grid{ grid-template-columns:1fr } }
    label{ font-size:12px; color:#cfe6dd }
    .field{ background:#0b131c; border:1px solid var(--border); border-radius:12px; padding:10px 12px; display:flex; gap:8px; align-items:center;
      transition:border-color .2s, box-shadow .2s, background .2s; }
    .field:focus-within{ border-color:var(--primary); box-shadow:0 0 0 3px color-mix(in srgb, var(--ring) 60%, transparent); background:#0d1822 }
    .field input, .field select{ flex:1; background:transparent; border:0; outline:0; color:var(--text); font:14px/1.2 var(--font) }
    .at{ font-family:var(--mono); opacity:.8 }
    .error{ display:none; color:#ff7a85; font-size:12px; margin-top:4px }
    .is-invalid .field{ border-color:#ff7a85 } .is-invalid .error{ display:block }
    @media (prefers-reduced-motion:reduce){ *{ transition:none !important; animation:none !important } }
  </style>
</head>
<body>
  <main class="page">
    <section class="profile">
      <div class="cover" id="cover">
        <button class="cover__edit" id="btnEditCover" type="button" aria-label="Change cover">Change cover</button>
        <input type="file" id="coverInput" accept="image/*" hidden>
      </div>

      <div class="profile__head">
        <div class="avatar" id="avatarWrap">
        <img src="{{ $user->avatar_url }}" alt="User avatar">
          <button class="avatar__edit" id="btnEditAvatar" type="button" aria-label="Change avatar">📷</button>
          <input type="file" id="avatarInput" accept="image/png, image/jpeg" hidden>
        </div>

        <div class="profile__meta">
          <h1 class="profile__name" id="displayName">{{ $displayName }}</h1>
          <div class="profile__user">@{{ $username }}</div>
          <p class="profile__bio" id="displayBio">{{ $bio }}</p>
          <div class="profile__stats">
            <span><strong id="postCount">{{ $stats['posts'] }}</strong> Posts</span>
            <span><strong id="productCount">{{ $stats['products'] }}</strong> Products</span>
            <span><strong id="followers">{{ number_format($stats['followers']) }}</strong> Followers</span>
            <span><strong id="following">{{ number_format($stats['following']) }}</strong> Following</span>
          </div>
        </div>

        <div class="profile__actions">
          <button class="btn btn-primary" id="btnEditProfile" type="button">Edit Profile</button>
        </div>
      </div>

      {{-- Tabs remain, panels are empty placeholders --}}
      <div class="tabs" role="tablist" aria-label="Profile sections">
        <button class="tab is-active" role="tab" aria-selected="true" aria-controls="panel-posts" id="tab-posts">Posts</button>
        <button class="tab" role="tab" aria-selected="false" aria-controls="panel-purchases" id="tab-purchases">Purchases</button>
        <button class="tab" role="tab" aria-selected="false" aria-controls="panel-market" id="tab-market">My Market</button>
      </div>

      <section class="panel is-active" id="panel-posts" role="tabpanel" aria-labelledby="tab-posts">
        <p class="hint">No content here yet.</p>
      </section>

      <section class="panel" id="panel-purchases" role="tabpanel" aria-labelledby="tab-purchases">
        <p class="hint">No content here yet.</p>
      </section>

      <section class="panel" id="panel-market" role="tabpanel" aria-labelledby="tab-market">
        <p class="hint">No content here yet.</p>
      </section>
    </section>

    {{-- Edit Profile Drawer --}}
    <aside class="drawer" id="drawer" aria-hidden="true" aria-labelledby="drawerTitle" role="dialog">
      <div class="drawer__card">
        <header class="drawer__head">
          <h2 id="drawerTitle">Edit Profile</h2>
          <button class="iconbtn" id="drawerClose" aria-label="Close">✕</button>
        </header>

        <form id="editForm" class="form-grid" novalidate>
          <label for="first">First name</label>
          <div>
            <div class="field"><input id="first" name="first" type="text" placeholder="Sara" required></div>
            <p class="error">Enter first name</p>
          </div>

          <label for="last">Last name</label>
          <div>
            <div class="field"><input id="last" name="last" type="text" placeholder="Ali" required></div>
            <p class="error">Enter last name</p>
          </div>

          <label for="uname">Username</label>
          <div>
            <div class="field">
              <span class="at">@</span>
              <input id="uname" name="username" type="text" pattern="^[a-z0-9_.]{3,18}$" placeholder="sara.ali" required>
            </div>
            <p class="error">Invalid username</p>
          </div>

          <label for="bio">Bio</label>
          <div>
            <div class="field"><input id="bio" name="bio" type="text" placeholder="Short bio"></div>
          </div>

          <label for="current_password">Current password</label>
          <div>
            <div class="field">
              <input id="current_password" name="current_password" type="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            <p class="error">Enter your current password</p>
          </div>

          <label for="new_password">New password</label>
          <div>
            <div class="field">
              <input id="new_password" name="new_password" type="password" placeholder="At least 8 characters" autocomplete="new-password" required>
            </div>
            <p class="error">New password is too weak</p>
          </div>

          <label for="new_password_confirmation">Confirm new password</label>
          <div>
            <div class="field">
              <input id="new_password_confirmation" name="new_password_confirmation" type="password" placeholder="Repeat new password" autocomplete="new-password" required>
            </div>
            <p class="error">Passwords don’t match</p>
          </div>

          <div class="drawer__actions">
            <button class="btn btn-ghost" type="button" id="cancelEdit">Cancel</button>
            <button class="btn btn-primary" type="submit" id="saveEdit">Save changes</button>
          </div>
        </form>
      </div>
    </aside>
  </main>

  <script>
    (() => {
      const $ = (sel, el = document) => el.querySelector(sel);
      const $$ = (sel, el = document) => Array.from(el.querySelectorAll(sel));

      /* Tabs */
      const tabs = $$('.tab'); const panels = $$('.panel');
      function activateTabByPanelId(panelId){
        tabs.forEach(t=>{
          const on = t.getAttribute('aria-controls') === panelId;
          t.classList.toggle('is-active', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(p=> p.classList.toggle('is-active', p.id === panelId));
      }
      tabs.forEach(tab=>{
        tab.addEventListener('click', ()=>{
          const id = tab.getAttribute('aria-controls'); if (!id) return;
          activateTabByPanelId(id);
          history.replaceState(null, '', `#${id}`);
        });
      });
      const initialPanel = location.hash?.replace('#','') || 'panel-posts';
      activateTabByPanelId(document.getElementById(initialPanel) ? initialPanel : 'panel-posts');

      /* Drawers: Profile */
      const drawer = $('#drawer'), btnEditProfile = $('#btnEditProfile');
      const drawerClose = $('#drawerClose'), cancelEdit = $('#cancelEdit');
      let lastFocusDrawerOpener = null;
      function openDrawer(){ lastFocusDrawerOpener = document.activeElement; drawer.classList.add('is-open'); drawer.setAttribute('aria-hidden','false'); $('#first')?.focus(); }
      function closeDrawer(){ drawer.classList.remove('is-open'); drawer.setAttribute('aria-hidden','true'); lastFocusDrawerOpener?.focus?.(); }
      btnEditProfile?.addEventListener('click', openDrawer);
      drawerClose?.addEventListener('click', closeDrawer);
      cancelEdit?.addEventListener('click', closeDrawer);
      drawer?.addEventListener('click', (e)=>{ if (e.target === drawer) closeDrawer(); });
      document.addEventListener('keydown', (e)=>{ if (e.key === 'Escape' && drawer?.classList.contains('is-open')) closeDrawer(); });

      /* Avatar & Cover */
      const btnEditAvatar = $('#btnEditAvatar'), avatarInput = $('#avatarInput'), avatarImg = $('#avatarImg');
      btnEditAvatar?.addEventListener('click', ()=> avatarInput?.click());
      avatarInput?.addEventListener('change', ()=>{
        const f = avatarInput.files?.[0]; if (!f) return;
        if (!/image\/(jpeg|png)/.test(f.type) || f.size > 2*1024*1024){ alert('Avatar must be JPG/PNG ≤ 2MB'); return; }
        const r = new FileReader(); r.onload = e => { if (avatarImg) avatarImg.src = e.target.result; }; r.readAsDataURL(f);
      });
      const btnEditCover = $('#btnEditCover'), coverInput = $('#coverInput'), cover = $('#cover');
      btnEditCover?.addEventListener('click', ()=> coverInput?.click());
      coverInput?.addEventListener('change', ()=>{
        const f = coverInput.files?.[0]; if (!f) return;
        if (!f.type.startsWith('image/') || f.size > 3*1024*1024){ alert('Cover must be an image ≤ 3MB'); return; }
        const r = new FileReader(); r.onload = e => { cover?.classList.add('cover--img'); if (cover) cover.style.backgroundImage = `url('${e.target.result}')`; }; r.readAsDataURL(f);
      });

      /* Edit Profile form */
      const editForm = $('#editForm');
      const first = $('#first'), last = $('#last'), uname = $('#uname'), displayName = $('#displayName');
      const bioInput = $('#bio'), displayBio = $('#displayBio');
      const curPass = $('#current_password'), newPass = $('#new_password'), newPass2 = $('#new_password_confirmation');

      function seedDemo(){
        if (!displayName) return;
        const [fn, ln] = displayName.textContent.split(' ');
        if (first) first.value = fn || '';
        if (last)  last.value  = ln || '';
        const userEl = $('.profile__user');
        if (uname && userEl) uname.value = userEl.textContent.replace('@','').toLowerCase();
        if (bioInput && displayBio) bioInput.value = (displayBio.textContent || '').trim().replace(/^—$/, '');
      }
      seedDemo();

      const mark = (el) => { el?.closest('div')?.classList.add('is-invalid'); };
      const unmarkAll = (form) => form?.querySelectorAll('.is-invalid').forEach(el=>el.classList.remove('is-invalid'));

      editForm?.addEventListener('submit', (e)=>{
        e.preventDefault(); unmarkAll(editForm);

        if (uname) uname.value = uname.value.toLowerCase().replace(/[^a-z0-9_.]/g,'').slice(0,18);

        let invalid = false;
        if (first && !first.value.trim()) { mark(first); invalid = true; }
        if (last  && !last.value.trim())  { mark(last);  invalid = true; }
        if (uname && !uname.checkValidity()) { mark(uname); invalid = true; }

        // Password checks (frontend demo)
        const hasNum = (s)=> /\d/.test(s||'');
        const hasLetter = (s)=> /[A-Za-z]/.test(s||'');

        if (curPass && !curPass.value) { mark(curPass); invalid = true; }
        if (newPass) {
          const v = newPass.value || '';
          if (v.length < 8 || !hasNum(v) || !hasLetter(v)) { mark(newPass); invalid = true; }
        }
        if (newPass2 && newPass && (newPass2.value !== newPass.value)) { mark(newPass2); invalid = true; }

        if (invalid) return;

        // Demo-only UI updates
        if (displayName) displayName.textContent = `${first?.value.trim()||''} ${last?.value.trim()||''}`.trim();
        const userEl = $('.profile__user'); if (userEl && uname) userEl.textContent = `@${uname.value || ''}`;
        if (displayBio && bioInput) displayBio.textContent = bioInput.value.trim() || '—';

        // NOTE: In production, POST these fields to your backend and handle success/error.
        closeDrawer();
      });

      /* Demo avatars placeholders */
      const postAv1 = $('#postAvatar1'); const postAv2 = $('#postAvatar2');
      if (postAv1) postAv1.src = ''; if (postAv2) postAv2.src = '';
    })();
  </script>
</body>
</html>
