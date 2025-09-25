{{-- resources/views/profile/profile.blade.php --}}
@php
  /** Expect an authenticated $user (e.g. Auth::user()) */
  $user        = $user ?? auth()->user();
  $displayName = $user->name ?? 'Sara Ali';
  $username    = $user->username ?? 'sara.ali';
  $bio         = $user->bio ?? '—';

  $nameParts   = preg_split('/\s+/', (string) $displayName, 2);
  $firstDefault = $nameParts[0] ?? '';
  $lastDefault  = $nameParts[1] ?? '';

  $avatarUrl = $user->avatar_url ?? null;  // add accessor on model (see earlier message)
  $coverUrl  = $user->cover_url  ?? null;

  $stats = [
    'posts'     => $user->posts_count     ?? 12,
    'products'  => $user->products_count  ?? 0,
    'followers' => $user->followers_count ?? 1245,
    'following' => $user->following_count ?? 182,
  ];
@endphp
<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Profile — {{ config('app.name','NotFbMarketplace') }}</title>

  {{-- Vite (Laravel 9+) --}}
  @vite(['resources/css/profile.css','resources/js/profile.js'])
  {{-- If you use Mix instead, use: <link rel="stylesheet" href="{{ mix('css/profile.css') }}"> and <script src="{{ mix('js/profile.js') }}" defer></script> --}}
</head>
<body>
  <main class="page">
    <section class="profile">

      @if (session('status'))
        <div class="status">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="status status--error">
          <ul class="status__list">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Cover (click → choose, then auto-submit hidden cover form) --}}
      <div class="cover {{ $coverUrl ? 'cover--img' : '' }}"
           @if($coverUrl) style="background-image:url('{{ $coverUrl }}')" @endif
           id="cover">
        <button class="cover__edit" id="btnEditCover" type="button" aria-label="Change cover">Change cover</button>
      </div>
      <form id="coverForm" action="{{ route('profile.cover') }}" method="POST" enctype="multipart/form-data" class="sr-only">
        @csrf @method('PUT')
        <input type="file" id="coverInput" name="cover" accept="image/*">
      </form>

      {{-- Header --}}
      <div class="profile__head">
        <div class="avatar" id="avatarWrap">
          @if($avatarUrl) <img id="avatarImg" alt="User avatar" src="{{ $avatarUrl }}"/> @else <img id="avatarImg" alt="User avatar" src=""/> @endif
          <button class="avatar__edit" id="btnEditAvatar" type="button" aria-label="Change avatar">📷</button>
        </div>
        <form id="avatarForm" action="{{ route('profile.avatar') }}" method="POST" enctype="multipart/form-data" class="sr-only">
          @csrf @method('PUT')
          <input type="file" id="avatarInput" name="avatar" accept="image/png, image/jpeg">
        </form>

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

      {{-- Tabs (empty placeholders) --}}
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

    {{-- Edit Profile Drawer (posts to backend; requires current password to confirm) --}}
    <aside class="drawer" id="drawer" aria-hidden="true" aria-labelledby="drawerTitle" role="dialog">
      <div class="drawer__card">
        <header class="drawer__head">
          <h2 id="drawerTitle">Edit Profile</h2>
          <button class="iconbtn" id="drawerClose" aria-label="Close">✕</button>
        </header>

        <form id="editForm" class="form-grid" action="{{ route('profile.update') }}" method="POST">
          @csrf @method('PUT')

          <label for="first">First name</label>
          <div>
            <div class="field"><input id="first" name="first" type="text" value="{{ old('first', $firstDefault) }}" placeholder="Sara" required></div>
            @error('first') <p class="error">{{ $message }}</p> @enderror
          </div>

          <label for="last">Last name</label>
          <div>
            <div class="field"><input id="last" name="last" type="text" value="{{ old('last', $lastDefault) }}" placeholder="Ali" required></div>
            @error('last') <p class="error">{{ $message }}</p> @enderror
          </div>

          <label for="username">Username</label>
          <div>
            <div class="field">
              <span class="at">@</span>
              <input id="username" name="username" type="text" pattern="^[a-z0-9_.]{3,18}$" value="{{ old('username', $username) }}" placeholder="sara.ali" required>
            </div>
            <p class="hint">3–18 lowercase letters, numbers, _ or .</p>
            @error('username') <p class="error">{{ $message }}</p> @enderror
          </div>

          <label for="bio">Bio</label>
          <div>
            <div class="field"><input id="bio" name="bio" type="text" value="{{ old('bio', $bio === '—' ? '' : $bio) }}" placeholder="Short bio"></div>
            @error('bio') <p class="error">{{ $message }}</p> @enderror
          </div>

          <div style="grid-column: 1 / -1; height: 6px"></div>

          <label for="current_password">Confirm with password</label>
          <div>
            <div class="field">
              <input id="current_password" name="current_password" type="password" placeholder="••••••••" autocomplete="current-password" required>
            </div>
            @error('current_password') <p class="error">{{ $message }}</p> @enderror
          </div>

          <label for="password">New password</label>
          <div>
            <div class="field">
              <input id="password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password">
            </div>
            @error('password') <p class="error">{{ $message }}</p> @enderror
          </div>

          <label for="password_confirmation">Confirm new password</label>
          <div>
            <div class="field">
              <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repeat new password" autocomplete="new-password">
            </div>
          </div>

          <div class="drawer__actions">
            <button class="btn btn-ghost" type="button" id="cancelEdit">Cancel</button>
            <button class="btn btn-primary" type="submit" id="saveEdit">Save changes</button>
          </div>
        </form>
      </div>
    </aside>
  </main>
</body>
</html>