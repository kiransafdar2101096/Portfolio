<x-admin title="Create your login">
  <form method="post" class="card">
    @csrf
    <x-field name="setup_key" label="Setup key (SETUP_KEY in .env)" type="password" required autocomplete="off" />
    <x-field name="email" label="Email" type="email" required autocomplete="username" />
    <x-field name="password" label="Password (at least 10 characters)" type="password" required autocomplete="new-password" />
    <x-field name="password_confirmation" label="Repeat password" type="password" required autocomplete="new-password" />
    <button>Create login</button>
  </form>
</x-admin>
