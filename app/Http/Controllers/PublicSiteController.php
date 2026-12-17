<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PublicSiteController extends Controller
{
    private function defaults(): array
    {
        return [
            'phone' => '',
            'whatsapp' => '',
            'instagram' => '',
            'capacity' => ['s612' => null, 's35a' => null, 's35b' => null],
            'prices' => ['training' => '', 'nutrition' => '', 'assessment' => ''],
            'coachPhoto' => '',
        ];
    }

    public function home()
    {
        $siteConfig = array_replace_recursive($this->defaults(), SiteSetting::read('site_config', []));
        $siteAddress = SiteSetting::read('site_address', 'تهران، خیابان آزادی، نبش اسکندری شمالی، برج نگین، طبقه سوم');

        return response()
            ->view('site', compact('siteConfig', 'siteAddress'))
            ->header('Cache-Control', 'no-store, private');
    }

    public function submit(Request $request): JsonResponse
    {
        $data = $request->input('data', []);
        if (! is_array($data)) {
            return response()->json(['message' => 'اطلاعات فرم معتبر نیست.'], 422);
        }

        // Normalize Persian and Arabic numerals before validating a mobile number.
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = strtr($value, [
                    '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
                    '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
                ]);
            }
        }

        $request->merge(['data' => $data]);
        $type = $request->input('type');
        $rules = [
            'type' => ['required', 'in:reg,trn,nut,ass,cnt'],
            'data' => ['required', 'array', 'max:30'],
            'data.phone' => ['required', 'regex:/^09\d{9}$/'],
        ];
        $requiredByType = [
            'reg' => ['child', 'birth', 'age', 'parent', 'group', 'session', 'pack'],
            'trn' => ['name', 'goal', 'exp', 'days', 'place'],
            'nut' => ['name', 'goal', 'level', 'meals'],
            'ass' => ['child', 'parent'],
            'cnt' => ['name', 'msg'],
        ];
        foreach ($requiredByType[$type] ?? [] as $field) {
            $rules['data.'.$field] = ['required', 'string', 'max:2000'];
        }
        foreach (array_keys($data) as $key) {
            if (is_string($key) && preg_match('/^[a-z_]+$/', $key)) {
                $rules['data.'.$key] ??= ['nullable', 'string', 'max:2000'];
            }
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'اطلاعات ارسالی کامل یا معتبر نیست. لطفاً فیلدها را بررسی کنید.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $submission = FormSubmission::create([
            'type' => $type,
            'payload' => $data,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);

        return response()->json(['message' => 'درخواست شما ثبت شد.', 'id' => $submission->id], 201);
    }

    /** Single source for the motor-skills quiz: used to render the page and to label stored answers. */
    private const QUESTIONS = [
        ['کنترل حرکتی هنگام دویدن و تغییر مسیر', 'کودک شما هنگام دویدن و تغییر مسیر چقدر کنترل حرکتی داره؟', [
            'هنوز برای کنترل حرکت و تغییر مسیر به راهنمایی نیاز داره.',
            'بیشتر مواقع می‌تونه با کمی کنترل مسیرش رو تغییر بده.',
            'به‌راحتی و با کنترل مناسب تغییر مسیر می‌ده.',
        ]],
        ['پریدن و فرود آمدن', 'هنگام پریدن و فرود اومدن چطور عمل می‌کنه؟', [
            'برای پریدن و فرود اومدن به تمرین و راهنمایی نیاز داره.',
            'می‌تونه بپره، اما فرودش همیشه کنترل‌شده نیست.',
            'با کنترل و هماهنگی مناسبی می‌پره و فرود میاد.',
        ]],
        ['تعادل روی یک پا', 'می‌تونه روی یک پا تعادلش رو حفظ کنه؟', [
            'حفظ تعادل براش سخته.',
            'برای چند لحظه می‌تونه تعادلش رو حفظ کنه.',
            'با کنترل مناسبی روی یک پا می‌ایسته.',
        ]],
        ['پرتاب و گرفتن توپ', 'در پرتاب و گرفتن توپ چقدر توانایی داره؟', [
            'هنوز گرفتن یا پرتاب کردن توپ براش سخته.',
            'توپ‌های ساده رو پرتاب می‌کنه و می‌گیره.',
            'با دقت و هماهنگی خوبی توپ رو پرتاب می‌کنه و می‌گیره.',
        ]],
        ['ضربه زدن به توپ با پا', 'هنگام ضربه زدن به توپ با پا چقدر کنترل داره؟', [
            'هنوز برای ضربه زدن و کنترل توپ به راهنمایی نیاز داره.',
            'می‌تونه به توپ ضربه بزنه، اما کنترل جهت توپ براش همیشه آسون نیست.',
            'با کنترل مناسبی به توپ ضربه می‌زنه و جهتش رو هدایت می‌کنه.',
        ]],
        ['عبور از موانع ساده', 'هنگام عبور از موانع ساده چطور عمل می‌کنه؟', [
            'برای عبور از موانع به راهنمایی و کمک نیاز داره.',
            'با کمی مکث و راهنمایی از موانع عبور می‌کنه.',
            'با هماهنگی و کنترل مناسب از موانع عبور می‌کنه.',
        ]],
        ['اجرای چند حرکت پشت سر هم', 'می‌تونه چند حرکت پشت سر هم رو با ترتیب درست اجرا کنه؟', [
            'معمولاً برای اجرای حرکات به راهنمایی مداوم نیاز داره.',
            'با کمی راهنمایی حرکات رو به ترتیب اجرا می‌کنه.',
            'به‌راحتی و مستقل حرکات رو به ترتیب اجرا می‌کنه.',
        ]],
        ['هماهنگی در حرکات ساده (اسکوات، خزیدن، مسیر مشخص)', 'در اجرای حرکات ساده مثل اسکوات، خزیدن یا راه رفتن روی یک مسیر مشخص چقدر هماهنگی داره؟', [
            'برای اجرای این حرکات به تمرین و راهنمایی نیاز داره.',
            'بیشتر حرکات رو انجام می‌ده، اما گاهی کنترلش رو از دست می‌ده.',
            'حرکات رو با کنترل و هماهنگی مناسبی انجام می‌ده.',
        ]],
    ];

    /** Background questions: key => [admin label, question, options]. Not scored. */
    private const BASICS = [
        'age_group' => ['گروه سنی', 'گروه سنی کودک شما؟', ['۳ تا ۵ سال', '۶ تا ۸ سال', '۹ تا ۱۲ سال']],
        'history' => ['سابقه فعالیت ورزشی', 'چه مدت سابقه فعالیت ورزشی داشته؟', ['بدون سابقه', 'کمتر از ۳ ماه', '۳ تا ۶ ماه', '۶ ماه تا یک سال', 'بیشتر از یک سال']],
        'weekly' => ['روزهای فعالیت در هفته', 'در حال حاضر چند روز در هفته فعالیت بدنی داره؟', ['تقریباً هیچ‌وقت', '۱ تا ۲ روز', '۳ تا ۴ روز', '۵ روز یا بیشتر']],
    ];

    private const SPORTS = ['ژیمناستیک', 'فوتبال', 'شنا', 'ورزش‌های رزمی', 'بسکتبال یا والیبال', 'ورزش‌های بازی‌محور', 'ورزش دیگه', 'هیچ‌کدام'];

    private const LEVELS = [
        [2.0, 'سطح ۱ | شروع مسیر حرکتی — نیازمند تجربه و تمرین بیشتر'],
        [3.5, 'سطح ۲ | در حال شکل‌گیری — مهارت‌های اولیه در حال توسعه'],
        [5.0, 'سطح ۳ | پایه‌های حرکتی مناسب — توانایی مناسب در بخشی از مهارت‌ها'],
        [6.5, 'سطح ۴ | مهارت حرکتی خوب — عملکرد خوب در بیشتر مهارت‌ها'],
        [8.0, 'سطح ۵ | مهارت حرکتی بسیار خوب — عملکرد قوی در مهارت‌های بررسی‌شده'],
    ];

    public function assessment()
    {
        return response()
            ->view('assessment', [
                'questions' => self::QUESTIONS,
                'basics' => self::BASICS,
                'sports' => self::SPORTS,
            ])
            ->header('Cache-Control', 'no-store, private');
    }

    public function assessmentSubmit(Request $request): JsonResponse
    {
        $phone = strtr((string) $request->input('phone'), [
            '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9',
            '٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9',
        ]);
        $request->merge(['phone' => preg_replace('/\D+/', '', $phone)]);

        $rules = [
            'child' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'sports' => ['nullable', 'array', 'max:8'],
            'sports.*' => ['string', Rule::in(self::SPORTS)],
        ];
        foreach (self::BASICS as $key => [, , $options]) {
            $rules[$key] = ['required', 'integer', 'between:0,'.(count($options) - 1)];
        }
        foreach (array_keys(self::QUESTIONS) as $i) {
            $rules['q'.$i] = ['required', 'integer', 'between:0,2'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'required' => 'پاسخ به این بخش الزامی است.',
            'phone.regex' => 'شماره همراه باید با ۰۹ شروع شود و ۱۱ رقم باشد.',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'اطلاعات ارسالی کامل نیست. لطفاً همه سؤال‌ها را پاسخ دهید.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $valid = $validator->validated();
        $score = 0.0;
        $answers = [];
        foreach (self::QUESTIONS as $i => [$label, , $options]) {
            $choice = (int) $valid['q'.$i];
            $score += $choice * 0.5;
            $answers[($i + 1).'. '.$label] = $options[$choice].' ('.$choice * 0.5 .' امتیاز)';
        }

        $level = self::LEVELS[array_key_last(self::LEVELS)][1];
        foreach (self::LEVELS as [$max, $text]) {
            if ($score <= $max) { $level = $text; break; }
        }

        $payload = [
            'نام و نام خانوادگی فرزند' => trim($valid['child']),
            'شماره همراه والدین' => $valid['phone'],
            'امتیاز' => $score.' از 8',
            'سطح' => $level,
        ];
        foreach (self::BASICS as $key => [$label, , $options]) {
            $payload[$label] = $options[(int) $valid[$key]];
        }
        $payload['ورزش‌های تجربه‌شده'] = implode('، ', $valid['sports'] ?? []) ?: '—';

        $submission = FormSubmission::create([
            'type' => 'mot',
            'payload' => $payload + $answers,
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 1000),
        ]);

        return response()->json(['message' => 'ثبت شد.', 'id' => $submission->id], 201);
    }
}
