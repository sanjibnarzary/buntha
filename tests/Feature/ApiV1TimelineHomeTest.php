<?php

namespace Tests\Feature;

use App\Profile;
use App\User;
use App\UserSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ApiV1TimelineHomeTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function home_timeline_returns_success_when_user_settings_are_missing()
    {
        $user = factory(User::class)->create();

        $profile = Profile::create([
            'user_id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
        ]);

        $user->profile_id = $profile->id;
        $user->save();

        UserSetting::where('user_id', $user->id)->delete();

        Passport::actingAs($user->fresh(), ['read']);

        $response = $this->getJson('/api/v1/timelines/home');

        $response
            ->assertOk()
            ->assertExactJson([]);

        $this->assertDatabaseHas('user_settings', [
            'user_id' => $user->id,
        ]);
    }
}