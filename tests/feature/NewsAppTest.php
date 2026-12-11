<?php

use App\Database\Seeds\NewsSeeder;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class NewsAppTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = NewsSeeder::class;

    public function testPublicHomeCategorySearchAndArticle(): void
    {
        $home = $this->get('/');
        $home->assertOK();
        $home->assertSee('AI Tools Are Becoming More Useful');
        $home->assertDontSee('Upcoming Foldable Phone Durability Review');

        $cat = $this->get('/category/cybersecurity');
        $cat->assertOK();
        $cat->assertSee('Why Strong Passwords Matter');

        $search = $this->get('/search?q=Satellites');
        $search->assertOK();
        $search->assertSee('Satellites Help Connect Remote Areas');

        $article = $this->get('/article/ai-tools-are-becoming-more-useful');
        $article->assertOK();
        $article->assertSee('Comments');
    }

    public function testReaderRoleBlockedFromAdmin(): void
    {
        $reader = (new UserModel())->where('email', 'reader@newstech.local')->first();

        $result = $this->withSession([
            'user_id'   => (int)$reader['id'],
            'user_name' => $reader['name'],
            'user_role' => $reader['role'],
        ])->get('/admin');

        $result->assertStatus(403);
    }

    public function testReporterCanCreateDraftWithoutImageAndIsBlockedFromOthersArticles(): void
    {
        $reporter = (new UserModel())->where('email', 'reporter@newstech.local')->first();
        $session  = [
            'user_id'   => (int)$reporter['id'],
            'user_name' => $reporter['name'],
            'user_role' => 'reporter',
        ];

        $create = $this->withSession($session)->post('/admin/articles/create', [
            csrf_token()  => csrf_hash(),
            'title'       => 'Reporter MVC Draft Story',
            'category_id' => 1,
            'summary'     => 'Reporter summary text.',
            'body'        => 'Detailed reporter article body content.',
            'status'      => 'published', // reporter cannot publish directly
        ]);
        $create->assertRedirectTo('/admin/articles');

        $saved = (new ArticleModel())->where('title', 'Reporter MVC Draft Story')->first();
        $this->assertNotNull($saved);
        $this->assertSame('draft', $saved['status']);

        // Reporter cannot edit an editor's article (IDOR -> 403)
        $other = (new ArticleModel())->where('slug', 'smartphones-continue-to-improve')->first();
        $idor  = $this->withSession($session)->get('/admin/articles/edit/' . $other['id']);
        $idor->assertStatus(403);
    }

    public function testEditorCanPublishArticleManageCategoriesAndModerateComments(): void
    {
        $editor  = (new UserModel())->where('email', 'editor@newstech.local')->first();
        $session = [
            'user_id'   => (int)$editor['id'],
            'user_name' => $editor['name'],
            'user_role' => 'editor',
        ];

        // Publish draft article
        $draft   = (new ArticleModel())->where('status', 'draft')->first();
        $publish = $this->withSession($session)->post('/admin/articles/publish/' . $draft['id'], [
            csrf_token() => csrf_hash(),
        ]);
        $publish->assertRedirectTo('/admin/articles');
        $this->assertSame('published', (new ArticleModel())->find($draft['id'])['status']);

        // Rename category
        $cat    = (new CategoryModel())->where('slug', 'smartphones')->first();
        $rename = $this->withSession($session)->post('/admin/categories/update/' . $cat['id'], [
            csrf_token() => csrf_hash(),
            'name'       => 'Mobile Devices',
        ]);
        $rename->assertRedirectTo('/admin/categories');
        $this->assertSame('Mobile Devices', (new CategoryModel())->find($cat['id'])['name']);

        // Approve pending comment
        $pending = (new CommentModel())->where('status', 'pending')->first();
        $approve = $this->withSession($session)->post('/admin/comments/moderate/' . $pending['id'] . '/approved', [
            csrf_token() => csrf_hash(),
        ]);
        $approve->assertRedirectTo('/admin/comments');
        $this->assertSame('approved', (new CommentModel())->find($pending['id'])['status']);
    }
}
