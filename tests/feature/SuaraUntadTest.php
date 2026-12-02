<?php

namespace Tests\Feature;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class SuaraUntadTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $migrate   = true;
    protected $refresh   = true;
    protected $namespace = 'App';

    private array $valid = [
        'category'    => 'Fasilitas',
        'title'       => 'AC ruang kelas tidak dingin',
        'description' => 'AC di ruang B.2.1 tidak dingin sejak pekan lalu.',
        'is_anonymous' => true,
    ];

    protected function setUp(): void
    {
        parent::setUp();
        db_connect()->table('admins')->insert([
            'username'      => 'admin',
            'password_hash' => password_hash('admin123', PASSWORD_BCRYPT),
        ]);
    }

    /** decode JSON body of a TestResponse */
    private function j($res): array
    {
        $d = json_decode((string) $res->getJSON(), true);
        return is_array($d) ? $d : [];
    }

    private function makeComplaint(array $override = []): array
    {
        $r = $this->post('api/complaints', array_merge($this->valid, $override));
        return $this->j($r);
    }

    private function complaintId(string $ticket): int
    {
        return (int) db_connect()->table('complaints')->where('ticket_code', $ticket)->get()->getRowArray()['id'];
    }

    private function loginAdmin(): void
    {
        // session-based auth; inject session directly in feature tests
        $this->withSession(['admin_id' => 1, 'admin_username' => 'admin']);
    }

    // TC-01 valid complaint
    public function testCreateValidComplaint(): void
    {
        $res = $this->post('api/complaints', $this->valid);
        $res->assertStatus(201);
        $body = $this->j($res);
        $this->assertMatchesRegularExpression('/^PGD-\d{4}$/', $body['ticket_code']);
        $this->assertSame('Menunggu', $body['status_tiket']);
    }

    // TC-02 empty title
    public function testEmptyTitleRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['title' => '']))->assertStatus(400);
    }

    // TC-03 whitespace-only title / description
    public function testWhitespaceOnlyRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['title' => '     ']))->assertStatus(400);
        $this->post('api/complaints', array_merge($this->valid, ['description' => "  \n\t  "]))->assertStatus(400);
    }

    // TC-04 description < 20 chars
    public function testShortDescriptionRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['description' => 'terlalu pendek']))->assertStatus(400);
    }

    // BUG-01 title < 5 chars
    public function testShortTitleRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['title' => 'ab']))->assertStatus(400);
    }

    // TC-05 invalid category
    public function testInvalidCategoryRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['category' => 'Hack']))->assertStatus(400);
    }

    public function testMissingCategoryRejected(): void
    {
        $this->post('api/complaints', array_merge($this->valid, ['category' => '']))->assertStatus(400);
    }

    // TC-06 duplicate within 24h (case-insensitive, trimmed) -> 409, only one stored
    public function testDuplicateRejected(): void
    {
        $this->post('api/complaints', $this->valid)->assertStatus(201);
        $dup = array_merge($this->valid, [
            'title'       => '  ac ruang kelas TIDAK dingin ',
            'description' => 'AC di ruang B.2.1 tidak dingin sejak pekan lalu.  ',
        ]);
        $this->post('api/complaints', $dup)->assertStatus(409);
        $count = db_connect()->table('complaints')->where('deleted_at', null)->countAllResults();
        $this->assertSame(1, $count);
    }

    // TC-07 track existing
    public function testTrackExistingTicket(): void
    {
        $body = $this->makeComplaint();
        $res = $this->get('api/complaints/' . $body['ticket_code']);
        $res->assertStatus(200);
        $d = $this->j($res);
        $this->assertSame('Menunggu', $d['status']);
        $this->assertArrayHasKey('responses', $d);
    }

    // TC-08 track missing
    public function testTrackMissingTicket(): void
    {
        $this->get('api/complaints/PGD-9999')->assertStatus(404);
    }

    // TC-09 login correct / wrong
    public function testAdminLogin(): void
    {
        $this->post('api/admin/login', ['username' => 'admin', 'password' => 'admin123'])->assertStatus(200);
        $this->post('api/admin/login', ['username' => 'admin', 'password' => 'wrong'])->assertStatus(401);
    }

    // password stored hashed
    public function testPasswordHashed(): void
    {
        $row = db_connect()->table('admins')->where('username', 'admin')->get()->getRowArray();
        $this->assertNotSame('admin123', $row['password_hash']);
        $this->assertTrue(password_verify('admin123', $row['password_hash']));
    }

    // TC-10 admin endpoints protected
    public function testAdminEndpointsRequireAuth(): void
    {
        $this->get('api/admin/complaints')->assertStatus(401);
        $this->patch('api/admin/complaints/1/status', ['status' => 'Selesai'])->assertStatus(401);
        $this->post('api/admin/complaints/1/responses', ['message' => 'x'])->assertStatus(401);
        $this->delete('api/admin/complaints/1')->assertStatus(401);
    }

    // TC-11 change status valid
    public function testChangeStatusValid(): void
    {
        $body = $this->makeComplaint();
        $id = $this->complaintId($body['ticket_code']);
        $this->loginAdmin();
        $this->withBodyFormat('json')->patch("api/admin/complaints/{$id}/status", ['status' => 'Diproses'])->assertStatus(200);
        $pub = $this->j($this->get('api/complaints/' . $body['ticket_code']));
        $this->assertSame('Diproses', $pub['status']);
    }

    // TC-12 invalid status
    public function testChangeStatusInvalid(): void
    {
        $body = $this->makeComplaint();
        $id = $this->complaintId($body['ticket_code']);
        $this->loginAdmin();
        $this->withBodyFormat('json')->patch("api/admin/complaints/{$id}/status", ['status' => 'SelesaiX'])->assertStatus(400);
    }

    // TC-13 soft delete
    public function testSoftDelete(): void
    {
        $body = $this->makeComplaint();
        $id = $this->complaintId($body['ticket_code']);
        $this->loginAdmin();
        $this->delete("api/admin/complaints/{$id}")->assertStatus(200);
        $list = $this->j($this->get('api/admin/complaints'));
        $this->assertCount(0, $list['data']);
        $this->get('api/complaints/' . $body['ticket_code'])->assertStatus(404);
        $row = db_connect()->table('complaints')->where('id', $id)->get()->getRowArray();
        $this->assertNotNull($row['deleted_at']);
    }

    // TC-14 delete missing
    public function testDeleteMissing(): void
    {
        $this->loginAdmin();
        $this->delete('api/admin/complaints/9999')->assertStatus(404);
    }

    // FR-09 responses
    public function testAdminAddsResponse(): void
    {
        $body = $this->makeComplaint();
        $id = $this->complaintId($body['ticket_code']);
        $this->loginAdmin();
        $this->post("api/admin/complaints/{$id}/responses", ['message' => 'Sedang kami periksa.'])->assertStatus(201);
        $pub = $this->j($this->get('api/complaints/' . $body['ticket_code']));
        $this->assertCount(1, $pub['responses']);
        $this->assertSame('Sedang kami periksa.', $pub['responses'][0]['message']);
    }

    // TC-15 health
    public function testHealth(): void
    {
        $res = $this->get('health');
        $res->assertStatus(200);
        $this->assertSame(['status' => 'ok'], $this->j($res));
    }

    // TC-16 anonymous: reporter name not stored / not shown
    public function testAnonymousDoesNotStoreName(): void
    {
        $body = $this->makeComplaint(['is_anonymous' => true, 'reporter_name' => 'Budi']);
        $row = db_connect()->table('complaints')->where('ticket_code', $body['ticket_code'])->get()->getRowArray();
        $this->assertNull($row['reporter_name']);
        $pub = $this->j($this->get('api/complaints/' . $body['ticket_code']));
        $this->assertArrayNotHasKey('reporter_name', $pub);
        $this->assertStringNotContainsString('Budi', json_encode($pub));
    }

    // admin list filter + pagination (FR-07/FR-12)
    public function testAdminListFilterAndPagination(): void
    {
        $this->makeComplaint(['title' => 'Judul pertama panjang', 'description' => 'Deskripsi pertama yang cukup panjang.']);
        $this->makeComplaint(['category' => 'Akademik', 'title' => 'Judul kedua panjang', 'description' => 'Deskripsi kedua yang cukup panjang.']);
        $this->loginAdmin();
        $list = $this->j($this->get('api/admin/complaints?per=6&page=1'));
        $this->assertSame(6, $list['per']);
        $this->assertSame(2, $list['total']);
        $filtered = $this->j($this->get('api/admin/complaints?status=Menunggu'));
        $this->assertGreaterThanOrEqual(1, $filtered['total']);
        $searched = $this->j($this->get('api/admin/complaints?q=kedua'));
        $this->assertSame(1, $searched['total']);
    }
}
