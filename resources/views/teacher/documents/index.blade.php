@extends('teacher.layouts.crm')

@section('title', crm_trans('documents.title'))

@section('content')
@php
    $d = 'documents';
    $c = 'content';
    $crmQuota = app(\App\Services\Teacher\CrmQuotaService::class);
    $documentLimit = $crmQuota->limit(auth()->user(), 'max_documents');
@endphp

{{--
    My Documents & Notes. The same archive as the My Content documents tab and
    the assignment media picker — uploads post to media.store, sharing to
    media.share, deleting to media.destroy, so nothing is duplicated here.
--}}

@if (session('status') && in_array(session('status'), ['media-saved', 'media-deleted', 'media-shared', 'sent-to-lesson']))
    <div class="mb-6 px-4 py-3 bg-green-50 border border-green-200 rounded-xl flex items-center gap-3">
        <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
        <p class="text-sm text-green-700">
            {{ session('status') === 'sent-to-lesson' ? crm_trans($d.'.sent') : crm_trans('profile.saved') }}
        </p>
    </div>
@endif
@if ($errors->any())
    <div class="mb-6 px-4 py-3 bg-red-50 border border-red-200 rounded-xl">
        @foreach ($errors->all() as $error)<p class="text-sm text-red-600">{{ $error }}</p>@endforeach
    </div>
@endif

<div x-data="{
        upload: {{ $errors->has('file') ? 'true' : 'false' }},
        shareOpen: false, shareAction: '', shareTitle: '', shareMeta: '', shareIds: [],
        lessonOpen: false, lessonAction: '', lessonTitle: ''
     }">

    {{-- Header + the one button that adds to the archive --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ crm_trans($d.'.title') }}</h1>
            <p class="text-gray-500 text-[15px] mt-1">{{ crm_trans($d.'.subtitle') }}</p>
        </div>
        @if($hasProfile)
            <button type="button" @click="upload = !upload"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-xl transition shrink-0">
                <i data-lucide="plus" class="w-4 h-4"></i> {{ crm_trans($d.'.add_new') }}
            </button>
        @endif
    </div>

    {{-- Upload panel --}}
    @if($hasProfile)
        <div x-show="upload" x-cloak x-collapse class="card p-5 sm:p-6 mb-6">
            @if($documentLimit !== -1)
                <span class="inline-block mb-3 px-3 py-1 rounded-full bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold">
                    {{ __('teacher.limits.documents_counter', ['used' => $crmQuota->documentCount(auth()->user()), 'limit' => $documentLimit]) }}
                </span>
            @endif
            <form method="POST" action="{{ crm_route('media.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @csrf
                <input type="hidden" name="kind" value="document">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ crm_trans($c.'.document_title') }}</label>
                    <input type="text" name="title" maxlength="255" value="{{ old('title') }}"
                           class="w-full rounded-xl border-2 border-gray-200 bg-gray-50/50 px-4 py-2.5 text-[15px]">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ crm_trans($d.'.category_label') }}</label>
                    <select name="category" class="w-full rounded-xl border-2 border-gray-200 bg-gray-50/50 px-4 py-2.5 text-[15px]">
                        <option value="{{ \App\Models\TeacherMedia::CATEGORY_NOTES }}">{{ crm_trans($d.'.category_notes') }}</option>
                        <option value="{{ \App\Models\TeacherMedia::CATEGORY_MATERIAL }}">{{ crm_trans($d.'.category_material') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ crm_trans($c.'.visibility') }}</label>
                    <select name="visibility" class="w-full rounded-xl border-2 border-gray-200 bg-gray-50/50 px-4 py-2.5 text-[15px]">
                        <option value="private">{{ crm_trans($c.'.visibility_private') }}</option>
                        <option value="students">{{ crm_trans($c.'.visibility_students') }}</option>
                        <option value="shared">{{ crm_trans($c.'.visibility_shared') }}</option>
                    </select>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ crm_trans($d.'.file_label') }}</label>
                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png,.webp"
                           class="w-full text-sm text-gray-600 file:mr-3 file:px-4 file:py-2 file:rounded-xl file:border-0 file:bg-primary-50 file:text-primary-700 file:font-semibold file:text-sm">
                    <p class="text-xs text-gray-400 mt-1">{{ crm_trans($c.'.max_size_hint') }}</p>
                </div>
                <div class="flex items-end">
                    <button class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white text-[15px] font-semibold rounded-xl transition">
                        {{ crm_trans($c.'.upload_document') }}
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="card p-6 mb-6 text-[15px] text-gray-400">{{ crm_trans($c.'.needs_profile') }}</div>
    @endif

    {{-- Notes / material filter --}}
    <div class="inline-flex p-1 mb-6 bg-gray-100 rounded-2xl">
        @foreach([
            [null, crm_trans($d.'.filter_all'), $counts['all']],
            [\App\Models\TeacherMedia::CATEGORY_NOTES, crm_trans($d.'.category_notes'), $counts[\App\Models\TeacherMedia::CATEGORY_NOTES]],
            [\App\Models\TeacherMedia::CATEGORY_MATERIAL, crm_trans($d.'.category_material'), $counts[\App\Models\TeacherMedia::CATEGORY_MATERIAL]],
        ] as [$value, $label, $count])
            <a href="{{ crm_route('documents.index') }}{{ $value ? '?category='.$value : '' }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 rounded-xl text-[15px] font-semibold transition {{ $category === $value ? 'bg-white shadow text-primary-700' : 'text-gray-500 hover:text-gray-700' }}">
                {{ $label }}
                <span class="text-xs font-bold text-gray-400">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- The archive, as cards --}}
    @if($documents->isEmpty())
        <div class="card p-10 text-center">
            <i data-lucide="folder-open" class="w-10 h-10 text-gray-300 mx-auto mb-3"></i>
            <p class="text-[15px] text-gray-400">{{ crm_trans($d.'.empty') }}</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($documents as $doc)
                @php
                    $ext = strtoupper(pathinfo($doc->original_name, PATHINFO_EXTENSION));
                    $meta = $ext.' · '.number_format($doc->size / 1024).' KB · '.crm_trans($c.'.visibility_'.$doc->visibility);
                @endphp
                <div class="card p-5 flex flex-col">
                    <div class="flex items-start gap-3 mb-3">
                        <div class="w-11 h-11 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $doc->isImage() ? 'image' : ($doc->category === \App\Models\TeacherMedia::CATEGORY_NOTES ? 'music-4' : 'file-text') }}" class="w-5 h-5 text-primary-600"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[15px] font-semibold text-gray-900 break-words">{{ $doc->title ?: $doc->original_name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $meta }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 mb-4">
                        @if($doc->category)
                            <span class="px-2 py-0.5 rounded-full bg-primary-50 text-primary-700 text-xs font-semibold">
                                {{ crm_trans($d.'.category_'.$doc->category) }}
                            </span>
                        @endif
                        @if($doc->sharedStudents->count())
                            <span class="px-2 py-0.5 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                {{ trans_choice($c.'.shared_count', $doc->sharedStudents->count(), ['count' => $doc->sharedStudents->count()]) }}
                            </span>
                        @endif
                    </div>

                    <div class="mt-auto flex flex-wrap items-center gap-2">
                        <button type="button"
                                @click="shareOpen=true; shareAction='{{ crm_route('media.share', $doc) }}'; shareTitle=@js($doc->title ?: $doc->original_name); shareMeta=@js($meta); shareIds=@js($doc->sharedStudents->pluck('id')->values())"
                                class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-semibold text-primary-700 bg-primary-50 hover:bg-primary-100 rounded-lg transition">
                            <i data-lucide="share-2" class="w-4 h-4"></i> {{ crm_trans($c.'.share') }}
                        </button>

                        @if($doc->isPdf() && $openLiveLessons->isNotEmpty())
                            <button type="button"
                                    @click="lessonOpen=true; lessonAction='{{ crm_route('documents.send-to-lesson', $doc) }}'; lessonTitle=@js($doc->title ?: $doc->original_name)"
                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 rounded-lg transition">
                                <i data-lucide="monitor-play" class="w-4 h-4"></i> {{ crm_trans($d.'.send_to_lesson') }}
                            </button>
                        @endif

                        <a href="{{ crm_route('media.download', $doc) }}" class="p-2 text-gray-400 hover:text-primary-600 ml-auto" title="{{ crm_trans($c.'.download') }}">
                            <i data-lucide="download" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ crm_route('media.destroy', $doc) }}" onsubmit="return confirm(@js(crm_trans($c.'.delete_document_confirm')))">
                            @csrf @method('DELETE')
                            <button class="p-2 text-gray-400 hover:text-red-600" title="{{ crm_trans($c.'.delete') }}">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Share with students --}}
    <div x-show="shareOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="shareOpen=false" @keydown.escape.window="shareOpen=false">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[15px] font-semibold text-gray-900" x-text="shareTitle"></p>
                    <p class="text-xs text-gray-400 mt-0.5" x-text="shareMeta" x-show="shareMeta"></p>
                </div>
                <button type="button" @click="shareOpen=false" class="p-1 text-gray-400 hover:text-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form :action="shareAction" method="POST">
                @csrf
                <p class="text-sm font-semibold text-gray-700 mb-2">{{ crm_trans($c.'.share_with_students') }}</p>
                @if($students->isEmpty())
                    <p class="text-sm text-gray-400 mb-4">{{ crm_trans($c.'.no_students') }}</p>
                @else
                    <div class="max-h-56 overflow-y-auto space-y-1 mb-4 -mx-1 px-1">
                        @foreach($students as $student)
                            <label class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-gray-50 cursor-pointer">
                                <input type="checkbox" name="student_ids[]" value="{{ $student->id }}"
                                       :checked="shareIds.includes({{ $student->id }})"
                                       class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                                <span class="text-[15px] text-gray-800">{{ trim($student->name.' '.$student->surname) }}</span>
                            </label>
                        @endforeach
                    </div>
                    <button class="w-full py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-[15px] font-semibold rounded-xl transition">
                        {{ crm_trans($c.'.share') }}
                    </button>
                @endif
            </form>
        </div>
    </div>

    {{-- Put the PDF on the lesson screen --}}
    <div x-show="lessonOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40" @click.self="lessonOpen=false" @keydown.escape.window="lessonOpen=false">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[15px] font-semibold text-gray-900" x-text="lessonTitle"></p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ crm_trans($d.'.send_to_lesson_hint') }}</p>
                </div>
                <button type="button" @click="lessonOpen=false" class="p-1 text-gray-400 hover:text-gray-700"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <p class="text-sm font-semibold text-gray-700">{{ crm_trans($d.'.choose_lesson') }}</p>
            <div class="space-y-2">
                @foreach($openLiveLessons as $lesson)
                    <form :action="lessonAction" method="POST">
                        @csrf
                        <input type="hidden" name="live_lesson_id" value="{{ $lesson->id }}">
                        <button class="w-full flex items-center gap-3 px-4 py-3 bg-gray-50 hover:bg-primary-50 rounded-xl transition text-left">
                            <i data-lucide="video" class="w-4 h-4 text-primary-600 shrink-0"></i>
                            <span class="text-[15px] text-gray-800 truncate">{{ $lesson->title }}</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 ml-auto shrink-0"></i>
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
