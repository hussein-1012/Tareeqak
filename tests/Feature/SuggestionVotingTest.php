<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CourseSuggestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuggestionVotingTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_submit_suggestion_and_toggle_vote_once(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->post(route('student.suggestions.store'), [
                'title' => 'GraphQL with Laravel',
                'description' => 'Deep dive into GraphQL APIs.',
            ])
            ->assertRedirect(route('student.suggestions.index'));

        $suggestion = CourseSuggestion::query()->where('title', 'GraphQL with Laravel')->firstOrFail();

        // First vote adds vote
        $this->actingAs($student)
            ->post(route('student.suggestions.vote', $suggestion))
            ->assertRedirect();
        $this->assertSame(1, $suggestion->votes()->count());

        // Second vote toggles it off
        $this->actingAs($student)
            ->post(route('student.suggestions.vote', $suggestion))
            ->assertRedirect();
        $this->assertSame(0, $suggestion->votes()->count());
    }
}
