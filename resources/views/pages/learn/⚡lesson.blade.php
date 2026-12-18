<?php

use App\Models\Lesson;
use App\Models\User;
use App\Services\LessonAccessService;
use App\Services\TypingScoreCalculator;
use Illuminate\Support\CarbonImmutable;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.public')]
    #[Title('تمرین تایپ فارسی')]
    class extends Component {
        #[Locked]
        public Lesson $lesson;

        #[Locked]
        public string $startedAt;

        public string $typedText = '';

        /**
         * @var array{characters_typed: int, errors: int, accuracy: float, wpm: float, passed: bool, duration_seconds: int, saved: bool}|null
         */
        #[Locked]
        public ?array $result = null;

        public function mount(Lesson $lesson, LessonAccessService $access): void
        {
            $this->lesson = $lesson->load(['module.course', 'prerequisites:id']);

            abort_unless($access->canAccess(auth()->user(), $this->lesson), 403);

            $this->startedAt = now()->toIso8601String();
        }

        public function complete(TypingScoreCalculator $calculator, LessonAccessService $access): void
        {
            if ($this->result !== null) {
                return;
            }

            abort_unless($access->canAccess(auth()->user(), $this->lesson), 403);

            $this->validate([
                'typedText' => ['required', 'string', 'max:10000'],
            ]);

            $startedAt = CarbonImmutable::parse($this->startedAt);
            $durationSeconds = max(1, (int) $startedAt->diffInSeconds(now()));
            $score = $calculator->calculate(
                $this->lesson->content,
                $this->typedText,
                $durationSeconds,
                $this->lesson->passing_accuracy,
                $this->lesson->passing_wpm,
            );

            $user = auth()->user();

            if ($user instanceof User) {
                $user->lessonAttempts()->create([
                    'lesson_id' => $this->lesson->id,
                    ...$score,
                    'duration_seconds' => $durationSeconds,
                    'started_at' => $startedAt,
                    'completed_at' => now(),
                ]);
            }

            $this->result = [
                ...$score,
                'duration_seconds' => $durationSeconds,
                'saved' => $user instanceof User,
            ];
        }

        public function restart(): void
        {
            $this->reset('typedText', 'result');
            $this->startedAt = now()->toIso8601String();
        }
    };
?>

<main class="mx-auto flex min-h-[calc(100vh-5rem)] w-full max-w-6xl flex-col gap-8 px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('courses.show', $lesson->module->course) }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">
                بازگشت به {{ $lesson->module->course->title }}
            </a>
            <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-950">{{ $lesson->title }}</h1>
            <p class="mt-2 text-slate-600">{{ $lesson->instructions }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm text-slate-600 shadow-sm" x-data="{ seconds: 0, started: Date.now(), timer: null }" x-init="timer = setInterval(() => seconds = Math.floor((Date.now() - started) / 1000), 1000)" x-destroy="clearInterval(timer)">
            زمان تمرین:
            <span class="font-bold tabular-nums text-slate-950" x-text="`${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`"></span>
        </div>
    </div>

    <section
        class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_18rem]"
        x-data="{
            target: @js($lesson->content),
            typed: '',
            keyboardRows: ['ض ص ث ق ف غ ع ه خ ح ج چ', 'ش س ی ب ل ا ت ن م ک گ', 'ظ ط ز ر ذ د ئ و . /'],
            fingers: {
                'ض': 'کوچک چپ', 'ص': 'حلقه چپ', 'ث': 'میانی چپ', 'ق': 'اشاره چپ', 'ف': 'اشاره چپ', 'غ': 'اشاره راست', 'ع': 'اشاره راست', 'ه': 'میانی راست', 'خ': 'حلقه راست', 'ح': 'کوچک راست', 'ج': 'کوچک راست', 'چ': 'کوچک راست',
                'ش': 'کوچک چپ', 'س': 'حلقه چپ', 'ی': 'میانی چپ', 'ب': 'اشاره چپ', 'ل': 'اشاره چپ', 'ا': 'اشاره راست', 'ت': 'اشاره راست', 'ن': 'میانی راست', 'م': 'حلقه راست', 'ک': 'کوچک راست', 'گ': 'کوچک راست',
                'ظ': 'کوچک چپ', 'ط': 'حلقه چپ', 'ز': 'میانی چپ', 'ر': 'اشاره چپ', 'ذ': 'اشاره چپ', 'د': 'اشاره راست', 'ئ': 'اشاره راست', 'و': 'میانی راست', '.': 'حلقه راست', '/': 'کوچک راست'
            },
            split(text) {
                if (typeof Intl !== 'undefined' && Intl.Segmenter) {
                    return Array.from(new Intl.Segmenter('fa', { granularity: 'grapheme' }).segment(text), item => item.segment);
                }
                return Array.from(text);
            },
            get targetCharacters() { return this.split(this.target); },
            get typedCharacters() { return this.split(this.typed); },
            get nextCharacter() { return this.targetCharacters[this.typedCharacters.length] ?? ''; },
            get activeFinger() { return this.fingers[this.nextCharacter] ?? 'کلید ترکیبی'; }
        }"
    >
        <div class="flex min-w-0 flex-col gap-6">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="font-bold text-slate-900">متن تمرین</h2>
                    <span class="text-sm text-slate-500" x-text="`${typedCharacters.length} / ${targetCharacters.length} نویسه`"></span>
                </div>

                <div dir="rtl" class="min-h-36 rounded-2xl bg-slate-50 p-5 text-2xl leading-[2.4] text-slate-400 sm:p-7" aria-live="polite">
                    <template x-for="(character, index) in targetCharacters" :key="index">
                        <span
                            x-text="character === ' ' ? '\u00a0' : character"
                            :class="{
                                'rounded bg-emerald-100 text-emerald-800': typedCharacters[index] === character,
                                'rounded bg-rose-100 text-rose-700': typedCharacters[index] !== undefined && typedCharacters[index] !== character,
                                'border-b-2 border-teal-600 text-slate-900': index === typedCharacters.length
                            }"
                        ></span>
                    </template>
                </div>

                <form wire:submit="complete" class="mt-6 flex flex-col gap-4">
                    <label for="typed-text" class="font-semibold text-slate-800">اینجا تایپ کنید</label>
                    <textarea
                        id="typed-text"
                        dir="rtl"
                        wire:model="typedText"
                        x-model="typed"
                        maxlength="10000"
                        rows="4"
                        autocomplete="off"
                        autocapitalize="off"
                        spellcheck="false"
                        class="w-full resize-y rounded-2xl border border-slate-200 bg-white p-5 text-xl leading-relaxed text-slate-900 outline-none transition focus:border-teal-600 focus:ring-4 focus:ring-teal-100"
                        placeholder="برای شروع، متن بالا را تایپ کنید..."
                    ></textarea>
                    @error('typedText')
                        <p class="text-sm font-medium text-rose-700">{{ $message }}</p>
                    @enderror
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="inline-flex min-h-12 items-center justify-center rounded-xl bg-teal-700 px-6 py-3 font-bold text-white transition hover:bg-teal-800 disabled:cursor-wait disabled:opacity-60"
                    >
                        <span wire:loading.remove>ثبت نتیجه</span>
                        <span wire:loading>در حال بررسی...</span>
                    </button>
                </form>
            </div>

            @if ($result !== null)
                <div class="rounded-3xl border {{ $result['passed'] ? 'border-emerald-200 bg-emerald-50' : 'border-amber-200 bg-amber-50' }} p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-black text-slate-950">
                                {{ $result['passed'] ? 'آفرین، این درس را با موفقیت گذراندید!' : 'تمرین ثبت شد؛ دوباره تلاش کنید.' }}
                            </h2>
                            <p class="mt-2 text-sm text-slate-600">
                                {{ $result['saved'] ? 'نتیجه در تاریخچهٔ یادگیری شما ذخیره شد.' : 'برای ذخیرهٔ پیشرفت، وارد حساب کاربری شوید.' }}
                            </p>
                        </div>
                        <button type="button" wire:click="restart" class="rounded-xl border border-slate-300 bg-white px-4 py-2 font-semibold text-slate-800 hover:bg-slate-50">
                            تمرین دوباره
                        </button>
                    </div>
                    <dl class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div class="rounded-xl bg-white p-4"><dt class="text-sm text-slate-500">سرعت</dt><dd class="mt-1 text-xl font-black text-slate-950">{{ number_format($result['wpm'], 1) }} <span class="text-sm font-medium">کلمه/دقیقه</span></dd></div>
                        <div class="rounded-xl bg-white p-4"><dt class="text-sm text-slate-500">دقت</dt><dd class="mt-1 text-xl font-black text-slate-950">{{ number_format($result['accuracy'], 1) }}٪</dd></div>
                        <div class="rounded-xl bg-white p-4"><dt class="text-sm text-slate-500">خطا</dt><dd class="mt-1 text-xl font-black text-slate-950">{{ $result['errors'] }}</dd></div>
                        <div class="rounded-xl bg-white p-4"><dt class="text-sm text-slate-500">زمان</dt><dd class="mt-1 text-xl font-black text-slate-950">{{ $result['duration_seconds'] }} <span class="text-sm font-medium">ثانیه</span></dd></div>
                    </dl>
                </div>
            @endif
        </div>

        <aside class="flex flex-col gap-5">
            <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-bold text-slate-900">صفحه‌کلید فارسی</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">کلید بعدی را با انگشت <span class="font-bold text-teal-800" x-text="activeFinger"></span> بزنید.</p>
                <div class="mt-5 flex flex-col gap-2" dir="rtl">
                    <template x-for="(row, rowIndex) in keyboardRows" :key="rowIndex">
                        <div class="flex justify-center gap-1">
                            <template x-for="key in row.split(' ')" :key="key">
                                <kbd
                                    class="flex size-8 items-center justify-center rounded-lg border text-sm font-bold shadow-sm sm:size-9"
                                    :class="key === nextCharacter ? 'border-teal-700 bg-teal-700 text-white' : 'border-slate-200 bg-slate-50 text-slate-700'"
                                    x-text="key"
                                ></kbd>
                            </template>
                        </div>
                    </template>
                    <div class="flex justify-center gap-1">
                        <kbd class="h-8 w-40 rounded-lg border border-slate-200 bg-slate-50 shadow-sm sm:h-9">فاصله</kbd>
                    </div>
                </div>
                <div class="mt-5 flex items-center gap-2 rounded-xl bg-teal-50 p-3 text-sm text-teal-900">
                    <span class="size-2 rounded-full bg-teal-600"></span>
                    <span>کلید هدف با رنگ سبز مشخص است.</span>
                </div>
            </div>

            <div class="rounded-3xl bg-slate-900 p-5 text-white">
                <h2 class="font-bold">یک نکتهٔ کوچک</h2>
                <p class="mt-2 text-sm leading-7 text-slate-300">به صفحه‌کلید نگاه نکنید؛ دقت را به سرعت ترجیح دهید و بگذارید انگشتان با تمرین مسیر را به خاطر بسپارند.</p>
            </div>
        </aside>
    </section>
</main>
