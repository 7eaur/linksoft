<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class UserProfilePictureUtf8Test extends TestCase
{
    public function test_initials_can_be_serialized_in_datatable_json(): void
    {
        Cache::shouldReceive('has')->with('user-is-online-123')->andReturn(false);

        foreach (['إلياس' => 'إ', 'محمد' => 'م', 'Alice' => 'A', 'Émile' => 'É', '<test' => '&lt;', '' => '?'] as $name => $initial) {
            $user = new User();
            $user->forceFill(['id' => 123, 'firstname' => $name, 'image' => null]);

            $html = $user->profilePicture();

            $this->assertStringContainsString('<span class="avatar-initials">' . $initial . '</span>', $html);
            $this->assertSame(['name' => $html], json_decode(json_encode(['name' => $html], JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR));
        }
    }
}
