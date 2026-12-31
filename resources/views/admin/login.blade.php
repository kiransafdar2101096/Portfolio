<x-admin title="Log in">
  <form method="post" class="card">
    @csrf
    <x-field name="email" label="Email" type="email" required autocomplete="username" />
    <x-field name="password" label="Password" type="password" required autocomplete="current-password" />
    <button>Log in</button>
  </form>
</x-admin>
