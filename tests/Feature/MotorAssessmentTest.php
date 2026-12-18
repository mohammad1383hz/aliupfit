<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MotorAssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(PreventRequestForgery::class);
    }

    private function payload(array $choices, array $override = []): array
    {
        $data = ['child' => 'آرش رضایی', 'phone' => '09123456789', 'sports' => ['فوتبال'], 'age_group' => 1, 'history' => 2, 'weekly' => 1];
        foreach ($choices as $i => $choice) {
            $data['q'.$i] = $choice;
        }

        return array_replace($data, $override);
    }

    public function test_assessment_page_renders(): void
    {
        $this->get('/assessment')
            ->assertOk()
            ->assertSee('ارزیابی اولیه مهارت‌های حرکتی کودک', false)
            ->assertSee('می‌تونه روی یک پا تعادلش رو حفظ کنه؟', false);
    }

    /** Scores are 0 / 0.5 / 1 per question, and the five levels follow the published table. */
    public static function scoreCases(): array
    {
        return [
            'all zero' => [[0, 0, 0, 0, 0, 0, 0, 0], '0 از 8', 'سطح ۱'],
            'two points' => [[1, 1, 1, 1, 0, 0, 0, 0], '2 از 8', 'سطح ۱'],
            'two and a half' => [[1, 1, 1, 1, 1, 0, 0, 0], '2.5 از 8', 'سطح ۲'],
            'three and a half' => [[2, 1, 1, 1, 1, 1, 0, 0], '3.5 از 8', 'سطح ۲'],
            'four' => [[2, 2, 2, 2, 0, 0, 0, 0], '4 از 8', 'سطح ۳'],
            'five' => [[2, 2, 2, 2, 2, 0, 0, 0], '5 از 8', 'سطح ۳'],
            'five and a half' => [[2, 2, 2, 2, 2, 1, 0, 0], '5.5 از 8', 'سطح ۴'],
            'six and a half' => [[2, 2, 2, 2, 2, 2, 1, 0], '6.5 از 8', 'سطح ۴'],
            'seven' => [[2, 2, 2, 2, 2, 2, 2, 0], '7 از 8', 'سطح ۵'],
            'full marks' => [[2, 2, 2, 2, 2, 2, 2, 2], '8 از 8', 'سطح ۵'],
        ];
    }

    #[DataProvider('scoreCases')]
    public function test_score_and_level_are_computed_server_side(array $choices, string $score, string $level): void
    {
        $this->postJson('/assessment', $this->payload($choices))->assertCreated();

        $payload = FormSubmission::where('type', 'mot')->latest('id')->first()->payload;
        $this->assertSame($score, $payload['امتیاز']);
        $this->assertStringStartsWith($level, $payload['سطح']);
        $this->assertSame('آرش رضایی', $payload['نام و نام خانوادگی فرزند']);
        $this->assertArrayHasKey('3. تعادل روی یک پا', $payload);
    }

    public function test_the_parent_gets_the_level_report_and_a_suggested_track(): void
    {
        $low = $this->postJson('/assessment', $this->payload([2, 2, 2, 1, 0, 0, 0, 0]))->assertCreated();
        $low->assertJsonPath('report.score', 3.5)
            ->assertJsonPath('report.title', 'سطح ۲ | در حال شکل‌گیری')
            ->assertJsonPath('report.range', 'امتیاز ۲.۵ تا ۳.۵ از ۸')
            ->assertJsonPath('report.track.name', 'ماجراجوها')
            ->assertJsonPath('report.strengths', ['کنترل حرکتی هنگام دویدن و تغییر مسیر', 'پریدن و فرود آمدن', 'تعادل روی یک پا'])
            ->assertJsonPath('report.developing', ['پرتاب و گرفتن توپ'])
            ->assertJsonCount(4, 'report.priorities')
            ->assertJsonPath('report.coach', 'تمرین بازی‌محور با تأکید بر تعادل، هماهنگی و مهارت‌های پایه حرکتی.');

        // 5.5 still goes to the first track, 6 and above to the second
        $this->postJson('/assessment', $this->payload([2, 2, 2, 2, 2, 1, 0, 0]))
            ->assertJsonPath('report.track.name', 'ماجراجوها');
        $this->postJson('/assessment', $this->payload([2, 2, 2, 2, 2, 2, 0, 0]))
            ->assertJsonPath('report.track.name', 'ماجراجوی قهرمان');

        $this->assertSame('ماجراجوی قهرمان', FormSubmission::latest('id')->first()->payload['مسیر پیشنهادی']);
    }

    public function test_the_track_button_opens_a_filled_in_telegram_draft(): void
    {
        $url = $this->postJson('/assessment', $this->payload([2, 2, 2, 2, 2, 2, 2, 2]))
            ->assertCreated()
            ->json('report.track.url');

        $this->assertStringStartsWith('https://t.me/aliupfit?text=', $url);

        $draft = rawurldecode(substr($url, strlen('https://t.me/aliupfit?text=')));
        $this->assertStringContainsString('👦 نام کودک: آرش رضایی', $draft);
        $this->assertStringContainsString('🎂 سن کودک: ۶ تا ۸ سال', $draft);
        $this->assertStringContainsString('📞 شماره تماس والد: 09123456789', $draft);
        $this->assertStringContainsString('سطح پیشنهادی کودک در آزمون ارزیابی: «ماجراجوی قهرمان»', $draft);
        $this->assertStringContainsString('سلام وقت بخیر 🌟', $draft);

        // the lower track gets its own greeting and name in the same draft
        $low = $this->postJson('/assessment', $this->payload([0, 0, 0, 0, 0, 0, 0, 0]))->json('report.track.url');
        $lowDraft = rawurldecode(substr($low, strlen('https://t.me/aliupfit?text=')));
        $this->assertStringContainsString('سلام وقت بخیر 🌱', $lowDraft);
        $this->assertStringContainsString('«ماجراجوها»', $lowDraft);
    }

    public function test_persian_digits_in_the_phone_are_accepted(): void
    {
        $this->postJson('/assessment', $this->payload([1, 1, 1, 1, 1, 1, 1, 1], ['phone' => '۰۹۱۲۳۴۵۶۷۸۹']))
            ->assertCreated();

        $this->assertSame('09123456789', FormSubmission::latest('id')->first()->payload['شماره همراه والدین']);
    }

    public function test_incomplete_or_tampered_answers_are_rejected(): void
    {
        $this->postJson('/assessment', $this->payload([1, 1, 1, 1, 1, 1, 1]))->assertStatus(422);
        $this->postJson('/assessment', $this->payload([1, 1, 1, 1, 1, 1, 1, 9]))->assertStatus(422);
        $this->postJson('/assessment', $this->payload([1, 1, 1, 1, 1, 1, 1, 1], ['phone' => '12345']))->assertStatus(422);
        $this->postJson('/assessment', $this->payload([1, 1, 1, 1, 1, 1, 1, 1], ['sports' => ['هک']]))->assertStatus(422);

        $this->assertSame(0, FormSubmission::count());
    }

    public function test_admin_sees_the_assessment_with_its_score_and_answers(): void
    {
        $this->postJson('/assessment', $this->payload([2, 2, 2, 2, 2, 1, 0, 0]))->assertCreated();
        $this->postJson('/forms', ['type' => 'cnt', 'data' => ['phone' => '09120000000', 'name' => 'سارا', 'msg' => 'سلام']])->assertCreated();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('آزمون مهارت حرکتی', false)
            ->assertSee('5.5 از 8', false)
            ->assertSee('سطح ۴ | مهارت حرکتی خوب', false)
            ->assertSee('1. کنترل حرکتی هنگام دویدن و تغییر مسیر', false)
            ->assertSee('سارا', false);

        // the type filter narrows the list to the assessments only
        $this->actingAs($admin)->get('/admin?type=mot')
            ->assertOk()
            ->assertSee('آرش رضایی', false)
            ->assertDontSee('سارا', false);
    }
}
