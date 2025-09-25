@extends('layouts.base')

{{-- resources/views/profile/edit.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Profile — NotFbMarketplace</title>

  {{-- Optional external assets (keep if you have them) --}}
  {{-- <link rel="stylesheet" href="{{ asset('css/profile.css') }}"> --}}
  {{-- <script src="{{ asset('js/profile.js') }}" defer></script> --}}

  <style>
    :root{
      --bg:#0c1116;--card:#0f1720;--text:#e6edf3;--muted:#a2b3c5;
      --primary:#14B8A6;--primary-600:#0D9488;--ring:#99F6E4;
      --border:rgba(255,255,255,.10);--radius:16px;
      --shadow:0 12px 30px rgba(0,0,0,.35);
      --font:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Inter,Arial,"Noto Sans",sans-serif;
      --mono:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;color:var(--text);
      background:
        radial-gradient(1200px 800px at 80% -20%,#14202b 0%,transparent 70%),
        radial-gradient(900px 700px at -10% 110%,#14242e 0%,transparent 70%),
        var(--bg);
      font:14px/1.5 var(--font)
    }

    .page{padding-top:64px}
    .page--single{max-width:1100px;margin:0 auto;padding:24px}

    .profile{
      background:color-mix(in srgb,var(--card) 92%,black 8%);
      border:1px solid var(--border);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:hidden
    }

    .cover{height:220px;position:relative;background:#0e1723 center/cover no-repeat}
    .cover--img{background-size:cover;background-position:center}
    .cover__edit{
      position:absolute;right:14px;bottom:14px;padding:8px 12px;border-radius:10px;
      border:1px solid var(--border);background:rgba(0,0,0,.35);color:#e6edf3;cursor:not-allowed;opacity:.6
    }

    .profile__head{display:grid;grid-template-columns:180px 1fr auto;gap:16px;padding:16px 18px}
    @media (max-width:720px){.profile__head{grid-template-columns:1fr;padding-top:70px}}

    .avatar{
      width:140px;height:140px;border-radius:50%;overflow:hidden;border:4px solid #0f1720;
      margin-top:-70px;position:relative;background:#0b131c;display:grid;place-items:center
    }
    .avatar img{width:100%;height:100%;object-fit:cover}
    .avatar__edit{
      position:absolute;right:8px;bottom:8px;border:1px solid var(--border);
      background:rgba(0,0,0,.5);color:#fff;border-radius:50%;width:34px;height:34px;
      cursor:not-allowed;opacity:.6
    }

    .profile__meta{display:flex;flex-direction:column;gap:6px;align-self:end}
    .profile__name{margin:0;font-size:20px}
    .profile__user{color:#cfe6dd;font-family:var(--mono);opacity:.85}

    .profile__stats{display:flex;gap:14px;flex-wrap:wrap;color:#cfe6dd;font-size:13px}
    .profile__stats strong{color:var(--text)}

    .profile__actions{display:flex;gap:10px;justify-self:end;align-self:end}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border-radius:12px;border:1px solid var(--border);cursor:pointer;font-weight:600;background:transparent;color:#cfe6dd}
    .btn-ghost{background:transparent}
    .btn-primary{background:linear-gradient(180deg,var(--primary),var(--primary-600));color:#051d1a;border-color:transparent}
    .btn[disabled], .btn[aria-disabled="true"]{cursor:not-allowed;opacity:.6}

    .tabs{display:flex;gap:10px;padding:10px 18px;border-top:1px solid var(--border);border-bottom:1px solid var(--border);background:rgba(255,255,255,.02);justify-content:center;flex-wrap:wrap}
    .tab{background:transparent;color:#cfe6dd;border:1px solid var(--border);padding:10px 14px;border-radius:999px;cursor:pointer;min-width:120px}
    .tab.is-active{background:color-mix(in srgb,var(--primary) 18%,transparent);color:#d1faf5}

    .panel{display:none;padding:18px}
    .panel.is-active{display:block}

    .cards{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
    .card{background:#0b131c;border:1px solid var(--border);border-radius:14px;padding:14px}

    .post__head{margin-bottom:10px}
    .post__author{display:flex;gap:10px;align-items:center}
    .post__avatar{width:34px;height:34px;border-radius:50%;border:1px solid var(--border);background:#0f1720}
    .post__foot{display:flex;gap:8px}

    /* --- Bio card --- */
    .bio-card{ margin:12px 18px; padding:14px; }
    .bio-card__head{ display:flex; align-items:baseline; gap:10px; margin-bottom:.25rem; }
    .bio-card__head h2{ margin:0; font-size:1rem; color:var(--text); }
    .bio-card__user{ font-family:var(--mono); font-size:.85rem; color:#cfe6dd; opacity:.9; }
    .bio-card__bio{ margin:.25rem 0 .75rem; color:var(--muted,#a2b3c5); }

    .badges{ display:flex; flex-wrap:wrap; gap:.5rem; margin:.25rem 0 .5rem }
    .badge{
      display:inline-block; padding:.25rem .5rem; border-radius:999px;
      background:rgba(20,184,166,.15);
      border:1px solid var(--border, rgba(255,255,255,.12));
      font-size:.75rem; line-height:1;
    }

    .bio__meta{
      display:flex; flex-wrap:wrap; gap:1rem; margin:.25rem 0 0; padding:0; list-style:none;
      font-size:.875rem; color:var(--muted,#a2b3c5);
    }
    .bio__meta .meta-label{ opacity:.8; margin-right:.25rem }
    .profile__website{color:#99F6E4}
  </style>
</head>
<body>
@php
  /** @var \App\Models\User $user */
  $user = $user ?? auth()->user();
@endphp

<main class="page page--single">
  <section class="profile">
    {{-- Cover (edit disabled) --}}
    <div
      class="cover {{ $user?->cover_url ? 'cover--img' : '' }}"
      id="cover"
      @if($user?->cover_url) style="background-image:url('{{ $user->cover_url }}')" @endif
    >
      <button class="cover__edit" type="button" disabled aria-disabled="true" title="Editing disabled">
        Change cover
      </button>
    </div>

    {{-- Header row --}}
    <div class="profile__head">
      <div class="avatar" id="avatarWrap">
        <img id="avatarImg"
             alt="{{ $user?->name ?? 'User avatar' }}"
             src="{{ $user?->avatar_url ?: asset('images/default-avatar.png') }}" />
        <button class="avatar__edit" id="btnEditAvatar" type="button" aria-label="Change avatar">📷</button>
        <input type="file" id="avatarInput" accept="image/png, image/jpeg" hidden>
      </div>

      <div class="profile__meta">
        <h1 class="profile__name" id="displayName">{{ $user?->name ?? 'User' }}</h1>
        <div class="profile__user">{{ '@'.($user?->username ?? 'username') }}</div>

        {{-- Note: We intentionally don't show bio/website here to avoid duplication with the bio card --}}
        <div class="profile__stats">
          <span><strong id="postCount">12</strong> Posts</span>
          <span><strong id="productCount">0</strong> Products</span>
          <span><strong id="followers">1,245</strong> Followers</span>
          <span><strong id="following">182</strong> Following</span>
        </div>
      </div>

      <div class="profile__actions">
        @guest
          <a class="btn btn-ghost" href="{{ route('login') }}">Sign in</a>
        @endguest
        <button class="btn btn-primary" type="button" disabled aria-disabled="true" title="Editing disabled">
          Edit Profile
        </button>
      </div>
    </div>
    {{-- END .profile__head --}}

    {{-- Bio / About (renders only if something to show) --}}
    @if($user && ($user->bio || $user->website || $user->location || (!empty($user->badges) && is_iterable($user->badges))))
      <section class="card bio-card" role="region" aria-labelledby="bioTitle">
        <header class="bio-card__head">
          <h2 id="bioTitle">About</h2>
          <span class="bio-card__user">{{ '@'.($user->username ?? 'username') }}</span>
        </header>

        <div class="bio-card__body">
          {{-- Bio text --}}
          @if($user->bio)
            <p class="bio-card__bio">{{ $user->bio }}</p>
          @endif

          {{-- Badges (optional JSON/array on User model) --}}
          @if(!empty($user->badges) && is_iterable($user->badges))
            <div class="badges" aria-label="User badges">
              @foreach($user->badges as $badge)
                <span class="badge">{{ $badge }}</span>
              @endforeach
            </div>
          @endif

          {{-- Meta line (location / website / joined) --}}
          <ul class="bio__meta">
            @if($user->location)
              <li><span class="meta-label">Location:</span> {{ $user->location }}</li>
            @endif

            @if($user->website)
              <li><span class="meta-label">Website:</span>
                <a class="profile__website" href="{{ $user->website }}" target="_blank" rel="noopener">
                  {{ parse_url($user->website, PHP_URL_HOST) ?: $user->website }}
                </a>
              </li>
            @endif

            @if($user->created_at)
              <li><span class="meta-label">Member since:</span> {{ $user->created_at->toFormattedDateString() }}</li>
            @endif
          </ul>
        </div>
      </section>
    @endif

    {{-- Tabs --}}
    <div class="tabs" role="tablist" aria-label="Profile sections">
      <button class="tab is-active" role="tab" aria-selected="true" aria-controls="panel-posts" id="tab-posts">Posts</button>
      <button class="tab" role="tab" aria-selected="false" aria-controls="panel-purchases" id="tab-purchases">Purchases</button>
      <button class="tab" role="tab" aria-selected="false" aria-controls="panel-market" id="tab-market">My Market</button>
    </div>

    {{-- Posts (demo) --}}
    <section class="panel is-active" id="panel-posts" role="tabpanel" aria-labelledby="tab-posts">
      <div class="cards">
        <article class="card post">
          <header class="post__head">
            <div class="post__author">
              <img src="{{ $user?->avatar_url ?? '' }}" alt="" class="post__avatar">
              <div>
                <div class="post__name">{{ $user?->name ?? 'User' }}</div>
                <div class="post__time">2h ago</div>
              </div>
            </div>
          </header>
          <div class="post__body">New drop is live ✨ Check my shop tab!</div>
          <footer class="post__foot">
            <button class="btn">👍 120</button>
            <button class="btn">💬 18</button>
          </footer>
        </article>
      </div>
    </section>

    {{-- Purchases --}}
    <section class="panel" id="panel-purchases" role="tabpanel" aria-labelledby="tab-purchases">
      <div class="cards" id="purchasesGrid">
        <article class="card">No purchases yet.</article>
      </div>
    </section>

    {{-- My Market --}}
    <section class="panel" id="panel-market" role="tabpanel" aria-labelledby="tab-market">
      <h3 class="section-title">My inventory</h3>
      <div class="cards"><article class="card">No products yet.</article></div>
    </section>
  </section>
</main>

<script>
  // Tabs only; editing is disabled
  document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.tab');
    const panels = document.querySelectorAll('.panel');

    tabs.forEach(btn => {
      btn.addEventListener('click', () => {
        const id = btn.getAttribute('aria-controls');

        tabs.forEach(b => {
          const on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
        });

        panels.forEach(p => p.classList.toggle('is-active', p.id === id));
      });
    });
  });
</script>
</body>
</html>
