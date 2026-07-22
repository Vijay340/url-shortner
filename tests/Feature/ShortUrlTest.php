<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    private function makeClient(string $name): Client
    {
        $client = new Client([
            'name' => $name,
            'email' => strtolower($name).'-'.uniqid().'@example.com',
        ]);
        // `password` is not mass-assignable but is required by the schema.
        $client->password = Hash::make('secret');
        $client->save();

        return $client;
    }

    private function makeUser(string $role, ?int $companyId): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $role.'-'.uniqid().'@example.com',
            'password' => 'secret',
            'role' => $role,
            'company_id' => $companyId,
        ]);
    }

    private function makeShortUrl(User $user, string $longUrl = 'https://example.com'): ShortUrl
    {
        return ShortUrl::create([
            'code' => ShortUrl::generateUniqueCode(),
            'long_url' => $longUrl,
            'company_id' => $user->company_id,
            'user_id' => $user->id,
        ]);
    }

    public function test_generate_unique_code_has_default_length_and_base62_charset(): void
    {
        $code = ShortUrl::generateUniqueCode();

        $this->assertSame(6, strlen($code));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{6}$/', $code);
    }

    public function test_generate_unique_code_respects_custom_length(): void
    {
        $this->assertSame(10, strlen(ShortUrl::generateUniqueCode(10)));
    }

    public function test_generate_unique_code_never_collides_with_existing_codes(): void
    {
        $client = $this->makeClient('Acme');
        $user = $this->makeUser('admin', $client->id);

        $codes = [];
        for ($i = 0; $i < 25; $i++) {
            $code = ShortUrl::generateUniqueCode();
            $this->assertNotContains($code, $codes, 'generateUniqueCode returned a duplicate');

            ShortUrl::create([
                'code' => $code,
                'long_url' => 'https://example.com/'.$i,
                'company_id' => $client->id,
                'user_id' => $user->id,
            ]);
            $codes[] = $code;
        }

        $this->assertCount(25, array_unique($codes));
    }

    public function test_super_admin_sees_all_short_urls(): void
    {
        $clientA = $this->makeClient('Alpha');
        $clientB = $this->makeClient('Beta');
        $adminA = $this->makeUser('admin', $clientA->id);
        $adminB = $this->makeUser('admin', $clientB->id);
        $superAdmin = $this->makeUser('super_admin', null);

        $this->makeShortUrl($adminA);
        $this->makeShortUrl($adminB);

        $visible = ShortUrl::query()->visibleTo($superAdmin)->get();

        $this->assertCount(2, $visible);
    }

    public function test_admin_sees_only_their_company_short_urls(): void
    {
        $clientA = $this->makeClient('Alpha');
        $clientB = $this->makeClient('Beta');
        $adminA = $this->makeUser('admin', $clientA->id);
        $memberA = $this->makeUser('member', $clientA->id);
        $adminB = $this->makeUser('admin', $clientB->id);

        $ownCompanyUrl = $this->makeShortUrl($adminA);
        $sameCompanyMemberUrl = $this->makeShortUrl($memberA);
        $this->makeShortUrl($adminB);

        $visible = ShortUrl::query()->visibleTo($adminA)->pluck('id');

        $this->assertEqualsCanonicalizing(
            [$ownCompanyUrl->id, $sameCompanyMemberUrl->id],
            $visible->all()
        );
    }

    public function test_member_sees_only_their_own_short_urls(): void
    {
        $client = $this->makeClient('Alpha');
        $memberOne = $this->makeUser('member', $client->id);
        $memberTwo = $this->makeUser('member', $client->id);

        $ownUrl = $this->makeShortUrl($memberOne);
        $this->makeShortUrl($memberTwo);

        $visible = ShortUrl::query()->visibleTo($memberOne)->get();

        $this->assertCount(1, $visible);
        $this->assertTrue($visible->first()->is($ownUrl));
    }
}
