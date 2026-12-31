<x-admin title="Account">
  <form method="post" class="card">
    @csrf
    @method('put')
    <x-field name="email" label="Login email" :value="auth()->user()->email" type="email" required autocomplete="username" />
    <x-field name="password" label="New password (leave empty to keep the old one)" type="password" autocomplete="new-password" />
    <x-field name="password_confirmation" label="Repeat new password" type="password" autocomplete="new-password" />
    <x-field name="current_password" label="Current password" type="password" required autocomplete="current-password" />
    <button>Save login details</button>
  </form>
</x-admin>
