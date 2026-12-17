<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('BM3 Newsroom')
            ->assertSee('Kategori Kami')
            ->assertSee('Aksesibilitas')
            ->assertSee('Hak cipta © 2016 - ' . date('Y') . ' Semua hak dilindungi');
        $this->get('/berita')->assertStatus(200);
        $this->get('/news')->assertStatus(200);
        $this->get('/kategori/' . $category->slug)->assertStatus(200);
        $this->get('/news/' . $category->slug)->assertStatus(200);
        $this->get('/berita/' . $article->slug)
            ->assertStatus(200)
            ->assertSee('menit baca')
            ->assertSee('Bacakan Berita')
            ->assertSee('Bagikan Berita')
            ->assertSee('Salin Tautan');
        $this->get('/agenda')->assertStatus(200);
        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('/news/' . $category->slug)
            ->assertSee('/editor/26editor');
        $this->get('/feed.xml')->assertStatus(200)->assertHeader('Content-Type', 'application/rss+xml; charset=utf-8');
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

    public function test_public_editor_profile_page_displays_editor_and_category_articles(): void
    {
        $editor = User::where('username', '26editor')->first();
        $publishedArticle = Article::published()->where('category_id', $editor->category_id)->first();
        $otherCategoryArticle = Article::published()->where('category_id', '!=', $editor->category_id)->first();

        $response = $this->get('/editor/' . $editor->username)
            ->assertStatus(200)
            ->assertSee($editor->name)
            ->assertSee($publishedArticle->title)
            ->assertSee('menit baca');

        if ($otherCategoryArticle) {
            $response->assertDontSee($otherCategoryArticle->title);
        }
    }

    public function test_editor_and_admin_can_access_and_update_own_profile(): void
    {
        $this->get('/admin/profile')->assertRedirect('/admin/login');

        $editor = User::where('username', '26editor')->first();

        $this->actingAs($editor)
            ->get('/admin/profile')
            ->assertStatus(200)
            ->assertSee('Profil Saya');

        $this->actingAs($editor)
            ->put('/admin/profile', [
                'name' => 'Raka Pratama Putra',
                'email' => 'raka.baru@bm3newsroom.sch.id',
                'bio' => 'Editor senior liputan prestasi dan teknologi siswa.',
                'current_password' => 'editor26',
                'password' => 'editorbaru26',
                'password_confirmation' => 'editorbaru26',
            ])
            ->assertRedirect('/admin/profile');

        $editor->refresh();
        $this->assertSame('Raka Pratama Putra', $editor->name);
        $this->assertSame('raka.baru@bm3newsroom.sch.id', $editor->email);
        $this->assertTrue(Hash::check('editorbaru26', $editor->password));

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $editor->id,
            'action' => 'update_profile',
        ]);
    }

    public function test_custom_branded_404_and_403_error_pages_are_rendered(): void
    {
        $this->get('/halaman-tidak-ditemukan-404')
            ->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertSee('BM3 Newsroom');

        $editor = User::where('username', '26editor')->first();

        $this->actingAs($editor)
            ->get('/admin/settings')
            ->assertStatus(403)
            ->assertSee('Akses Ditolak')
            ->assertSee('BM3 Newsroom');
    }

    public function test_login_displays_editor_logos_and_draft_preview_respects_authorization(): void
    {
        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('Logo Tim Redaksi')
            ->assertSee('Raka Pratama');

        $author = User::where('username', '26editor')->first();
        $otherEditor = User::where('username', 'nadia.redaksi')->first();
        $draft = Article::where('user_id', $author->id)->where('status', 'draft')->first();

        $viewsBefore = $draft->views;

        $this->actingAs($author)
            ->get('/admin/articles/' . $draft->id . '/preview')
            ->assertStatus(200)
            ->assertSee('Mode Pratinjau Redaksi')
            ->assertSee($draft->title);

        $this->assertSame($viewsBefore, $draft->fresh()->views);

        $this->actingAs($otherEditor)
            ->get('/admin/articles/' . $draft->id . '/preview')
            ->assertStatus(403);
    }
}
