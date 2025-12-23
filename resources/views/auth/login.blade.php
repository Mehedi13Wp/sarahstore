<x-guest-layout>
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <div class="fw-bold">Log in</div>
      <div class="muted" style="font-size:12px;">Secure admin access only</div>
    </div>
    <a href="/" class="btn btn-sm btn-outline-secondary">Back</a>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger">
      <div class="fw-semibold mb-1">Login failed</div>
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control" required>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" name="remember" id="remember">
        <label class="form-check-label" for="remember">Remember me</label>
      </div>
      <a class="muted" style="font-size:12px;" href="/">Home</a>
    </div>

    <button class="btn btn-dark w-100" type="submit">Login</button>
  </form>
</x-guest-layout>
