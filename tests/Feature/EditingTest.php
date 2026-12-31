<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use App\Support\Content;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EditingTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'me@example.com', 'password' => 'a-long-password']));
    }

    private function picture(): UploadedFile
    {
        return new UploadedFile(public_path('images/hotel-management.png'), 'shot.png', null, null, true);
    }

    private function content(array $changes = []): array
    {
        return array_merge(array_diff_key(Content::all(), ['photo' => 1, 'resume' => 1]), $changes);
    }

    public function test_every_text_field_reaches_the_site(): void
    {
        $changes = [];
        foreach (Content::fields() as $name => $field) {
            if (! in_array($field['type'] ?? '', ['image', 'pdf'])) {
                $changes[$name] = match ($field['type'] ?? '') {
                    'email' => 'edited@example.com', 'url' => 'https://github.com/edited', default => "Edited-$name",
                };
            }
        }
        $this->put('/admin', $changes)->assertSessionHasNoErrors()->assertRedirect('/admin');
        $page = $this->get('/');
        foreach ($changes as $value) {
            $page->assertSee($value);
        }
    }

    public function test_headings_are_styled_and_html_is_escaped(): void
    {
        $this->put('/admin', $this->content(['hero_heading' => "One <script>\n*two*."]))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('One &lt;script&gt;<br><em>two</em><span class="period">.</span>', false);
    }

    public function test_photo_and_resume_are_replaced_and_old_uploads_removed(): void
    {
        $pdf = fn () => new UploadedFile(public_path('KiranSafdar.pdf'), 'cv.pdf', null, null, true);
        $this->put('/admin', $this->content(['photo' => $this->picture(), 'resume' => $pdf()]))->assertSessionHasNoErrors();
        $photo = Setting::find('photo')->value;
        $this->get('/')->assertSee($photo)->assertSee(Setting::find('resume')->value);

        $this->put('/admin', $this->content(['photo' => $this->picture()]))->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing(basename($photo));
        $this->assertCount(2, Storage::disk('uploads')->files());

        // Saving without choosing files keeps them.
        $this->put('/admin', $this->content())->assertSessionHasNoErrors();
        $this->assertCount(2, Storage::disk('uploads')->files());
    }

    public function test_scripts_disguised_as_files_are_refused(): void
    {
        // Real files on disk: UploadedFile::fake() would report the type from the name.
        $fake = function (string $name) {
            $path = tempnam(sys_get_temp_dir(), 'up');
            file_put_contents($path, '<?php echo 1;');

            return new UploadedFile($path, $name, null, null, true);
        };
        $this->put('/admin', $this->content(['photo' => $fake('a.jpg'), 'resume' => $fake('a.pdf')]))
            ->assertSessionHasErrors(['photo', 'resume']);
        $this->assertCount(0, Storage::disk('uploads')->files());
    }

    public function test_projects_can_be_added_edited_hidden_and_deleted(): void
    {
        $form = ['title' => 'Fourth', 'tag' => '', 'description' => 'Text', 'url' => 'https://example.com', 'position' => 4, 'visible' => 1];

        $this->post('/admin/projects', $form)->assertSessionHasErrors('image');
        $this->post('/admin/projects', ['url' => 'javascript:alert(1)', 'image' => $this->picture()] + $form)->assertSessionHasErrors('url');
        $this->post('/admin/projects', $form + ['image' => $this->picture()])->assertSessionHasNoErrors();
        $project = Project::firstWhere('title', 'Fourth');
        $this->get('/')->assertSee('Fourth')->assertSee($project->image);

        $this->put("/admin/projects/{$project->id}", ['title' => 'Renamed'] + $form)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Renamed');

        unset($form['visible']);
        $this->put("/admin/projects/{$project->id}", ['title' => 'Renamed'] + $form)->assertSessionHasNoErrors();
        $this->get('/')->assertDontSee('Renamed');

        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');
        $this->assertCount(0, Storage::disk('uploads')->files());
    }

    public function test_dashboard_pages_open(): void
    {
        foreach (['/admin', '/admin/projects', '/admin/projects/create', '/admin/projects/1/edit', '/admin/account'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
