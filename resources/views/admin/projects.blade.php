<x-admin title="Projects">
  <p><a class="button" href="{{ route('projects.create') }}">Add project</a></p>
  @forelse ($projects as $project)
  <article class="card row">
    <img class="thumb" src="{{ asset($project->image) }}" alt="">
    <div>
      <h2>{{ $project->title }}</h2>
      <p>{{ $project->tag }}{{ $project->visible ? '' : ' (hidden)' }}</p>
    </div>
    <a class="button light" href="{{ route('projects.edit', $project) }}">Edit</a>
    <form method="post" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project? This cannot be undone.')">
      @csrf
      @method('delete')
      <button class="plain danger">Delete</button>
    </form>
  </article>
  @empty
  <p>No projects yet. Add one to show it on your site.</p>
  @endforelse
</x-admin>
