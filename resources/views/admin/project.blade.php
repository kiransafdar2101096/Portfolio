<x-admin :title="$project->exists ? 'Edit project' : 'Add project'">
  <form method="post" enctype="multipart/form-data" class="card" action="{{ $project->exists ? route('projects.update', $project) : route('projects.store') }}">
    @csrf
    @if ($project->exists) @method('put') @endif
    <x-field name="title" label="Title" :value="$project->title" required maxlength="150" />
    <x-field name="tag" label="Tag, such as “E-commerce · Frontend development”" :value="$project->tag" maxlength="150" />
    <x-field name="description" label="Description" :value="$project->description" type="textarea" />
    <x-field name="url" label="Live link" :value="$project->url" type="url" required placeholder="https://" />
    <x-field name="image" label="Screenshot (best size 1440 × 960)" :value="$project->image" type="image" required />
    <x-field name="position" label="Position (1 comes first)" :value="$project->position" type="number" required min="0" max="9999" />
    <label class="check"><input type="checkbox" name="visible" value="1" @checked($errors->any() ? old('visible') : $project->visible)> Show on the site</label>
    <button>Save project</button>
    <a class="button light" href="{{ route('projects.index') }}">Cancel</a>
  </form>
</x-admin>
