<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalSecurityAndFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_and_sitemap_are_accessible(): void
    {
        $category = Category::first();
        $article = Article::published()->first();

        $this->get('/')->assertStatus(200)->assertSee('BM3 Newsroom');
        $this->get('/berita')->assertStatus(200);
        $this->get('/kategori/' . $category->slug)->assertStatus(200);
        $this->get('/berita/' . $article->slug)->assertStatus(200);
        $this->get('/agenda')->assertStatus(200);
        $this->get('/sitemap.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/xml; charset=utf-8');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/articles')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_access_all_admin_features(): void
    {
        $response = $this->post('/admin/login', [
            'username' => 'admin26',
            'password' => '26admin',
        ]);

        $response->assertRedirect('/admin');
        $this->assertAuthenticated();

        $this->get('/admin')->assertStatus(200)
            ->assertSee('Sekilas')
            ->assertSee('Aktivitas')
            ->assertSee('Draf Cepat');

        $this->get('/admin/categories')->assertStatus(200);
        $this->get('/admin/agendas')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/settings')->assertStatus(200);
    }

    public function test_editor_is_blocked_from_admin_only_routes_and_other_users_articles(): void
    {
        $this->post('/admin/login', [
            'username' => '26editor',
            'password' => 'editor26',
        ]);

        $editor = User::where('username', '26editor')->first();
        $adminArticle = Article::where('user_id', '!=', $editor->id)->first();

        $this->get('/admin')->assertStatus(200);
        $this->get('/admin/articles')->assertStatus(200);

        $this->get('/admin/categories')->assertStatus(403);
        $this->get('/admin/agendas')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);
        $this->get('/admin/settings')->assertStatus(403);

        $this->get('/admin/articles/' . $adminArticle->id . '/edit')->assertStatus(403);
    }

    public function test_editor_can_create_quick_draft_from_dashboard(): void
    {
        $editor = User::where('username', '26editor')->first();
        $category = Category::first();

        $this->actingAs($editor)
            ->post('/admin/quick-draft', [
                'title' => 'Liputan Uji Kompetensi Keahlian BM3',
                'category_id' => $category->id,
                'content' => 'Catatan awal liputan kegiatan siswa di laboratorium multimedia.',
            ])
            ->assertRedirect('/admin');

        $this->assertDatabaseHas('articles', [
            'title' => 'Liputan Uji Kompetensi Keahlian BM3',
            'user_id' => $editor->id,
            'status' => 'draft',
        ]);
    }
}
