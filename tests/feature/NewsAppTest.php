<?php

use App\Database\Seeds\NewsSeeder;
use App\Models\ArticleModel;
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

    public function testPublicHomeShowsPublishedAndHidesDraft(): void
    {
        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('Latest Technology News');
        $result->assertDontSee('Upcoming Foldable Phone Durability Review');
    }

    public function testReaderRoleBlockedFromAdmin(): void
    {
        $result = $this->withSession([
            'user_id'   => 4,
            'user_name' => 'Asha Reader',
            'user_role' => 'reader',
        ])->get('/admin');

        $result->assertStatus(403);
    }

    public function testApiListArticlesReturnsJson(): void
    {
        $result = $this->get('/api/v1/articles?per_page=2');
        $result->assertOK();

        $json = json_decode($result->getJSON(), true);
        $this->assertSame('success', $json['status']);
        $this->assertCount(2, $json['data']);
        $this->assertSame(6, $json['meta']['total']);
        $this->assertTrue($json['meta']['has_more']);
    }

    public function testApiAuthAndIdorProtectionForReporter(): void
    {
        // 1. Unauthenticated create returns 401
        $unauth = $this->withBodyFormat('json')->post('/api/v1/articles', [
            'title'       => 'Unauthorized Attempt',
            'category_id' => 1,
            'summary'     => 'Summary text',
            'body'        => 'Body text content here.',
        ]);
        $unauth->assertStatus(401);

        // 2. Login as reporter
        $login = $this->withBodyFormat('json')->post('/api/v1/auth/login', [
            'email'    => 'reporter@newstech.local',
            'password' => 'Reporter@123',
        ]);
        $login->assertOK();
        $loginJson = json_decode($login->getJSON(), true);
        $token     = $loginJson['data']['token'];
        $this->assertNotEmpty($token);

        // 3. Reporter creates article (forced to draft)
        $create = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->withBodyFormat('json')
            ->post('/api/v1/articles', [
                'title'       => 'Reporter Draft Story',
                'category_id' => 1,
                'summary'     => 'Reporter summary.',
                'body'        => 'Reporter detailed body content.',
                'status'      => 'published', // reporter cannot publish directly
            ]);
        $create->assertStatus(201);
        $createdJson = json_decode($create->getJSON(), true);
        $this->assertSame('draft', $createdJson['data']['status']);

        // 4. Reporter cannot edit an editor's article (IDOR -> 403)
        $otherArticle = (new ArticleModel())->where('slug', 'smartphones-continue-to-improve')->first();
        $idorAttempt  = $this->withHeaders(['Authorization' => 'Bearer ' . $token])
            ->withBodyFormat('json')
            ->put('/api/v1/articles/' . $otherArticle['id'], [
                'title' => 'Tampered Title',
            ]);
        $idorAttempt->assertStatus(403);
    }
}
