<x-admin title="Content">
  <form method="post" enctype="multipart/form-data">
    @csrf
    @method('put')
    @foreach (config('portfolio.sections') as $title => $fields)
    <section class="card">
      <h2>{{ $title }}</h2>
      @foreach ($fields as $name => $field)
      <x-field :name="$name" :label="$field['label']" :value="$content[$name]" :type="$field['type'] ?? 'text'" :required="$field['required'] ?? false" />
      @endforeach
    </section>
    @endforeach
    <div class="save"><button>Save changes</button></div>
  </form>
</x-admin>
