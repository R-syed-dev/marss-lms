@php
    /** @var int $index */
    /** @var \App\Models\TrainingSession|null $session */
    $s = $session;
    $titleVal = old("sessions.$index.title", $s->title ?? '');
    $contentVal = old("sessions.$index.content", $s->content ?? '');
    $youtubeTextVal = old("sessions.$index.youtube_urls_text", '');
@endphp
<div class="session-row border rounded p-3 mb-3 bg-white" data-session-row>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong>Session</strong>
        <button type="button" class="btn btn-outline-danger btn-sm js-remove-internal-session">Remove</button>
    </div>
    @if($s)
        <input type="hidden" name="sessions[{{ $index }}][id]" value="{{ $s->id }}">
    @endif
    <div class="mb-2">
        <label class="form-label">Session title <span class="text-danger">*</span></label>
        <input type="text" name="sessions[{{ $index }}][title]" class="form-control @error('sessions.'.$index.'.title') is-invalid @enderror" value="{{ $titleVal }}" required>
        @error('sessions.'.$index.'.title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-2">
        <label class="form-label">Session content / notes</label>
        <textarea name="sessions[{{ $index }}][content]" class="form-control @error('sessions.'.$index.'.content') is-invalid @enderror" rows="4">{{ $contentVal }}</textarea>
        @error('sessions.'.$index.'.content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    @if($s && $s->modules->isNotEmpty())
        <div class="mb-2">
            <span class="form-label d-block">Current media <span class="text-muted fw-normal">(check to remove)</span></span>
            <ul class="list-unstyled small mb-0">
                @foreach($s->modules as $mod)
                    <li class="mb-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="sessions[{{ $index }}][remove_module_ids][]" value="{{ $mod->id }}" id="rm-int-mod-{{ $mod->id }}">
                            <label class="form-check-label" for="rm-int-mod-{{ $mod->id }}">
                                @if($mod->type === \App\Models\TrainingModule::TYPE_YOUTUBE)
                                    YouTube — {{ \Illuminate\Support\Str::limit($mod->youtube_url ?? '', 72) }}
                                @elseif($mod->hasFile())
                                    {{ ucfirst($mod->type) }} —
                                    <a href="{{ $mod->fileUrl() }}" target="_blank" rel="noopener">{{ $mod->title }}</a>
                                @else
                                    {{ $mod->title }} ({{ $mod->type }})
                                @endif
                            </label>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="mb-2">
        <label class="form-label">Add videos</label>
        <input type="file" name="sessions[{{ $index }}][videos][]" class="form-control" accept=".mp4,.webm,.mov,.avi,.mkv" multiple>
        <div class="form-text">Max {{ (int) (102400 / 1024) }}&nbsp;MB per file.</div>
    </div>
    <div class="mb-2">
        <label class="form-label">Add presentations (PPT/PPTX)</label>
        <input type="file" name="sessions[{{ $index }}][ppts][]" class="form-control" accept=".ppt,.pptx" multiple>
        <div class="form-text">Max 20&nbsp;MB per file.</div>
    </div>
    <div class="mb-2">
        <label class="form-label">Add PDFs</label>
        <input type="file" name="sessions[{{ $index }}][pdfs][]" class="form-control" accept=".pdf" multiple>
        <div class="form-text">Max 20&nbsp;MB per PDF.</div>
    </div>
    <div class="mb-0">
        <label class="form-label">Add YouTube URLs <span class="text-muted fw-normal">(one per line)</span></label>
        <textarea name="sessions[{{ $index }}][youtube_urls_text]" class="form-control" rows="2" placeholder="https://...">{{ $youtubeTextVal }}</textarea>
    </div>
</div>
