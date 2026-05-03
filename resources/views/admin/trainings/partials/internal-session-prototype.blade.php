<div id="internal-session-prototype" class="d-none" aria-hidden="true">
    <div class="session-row border rounded p-3 mb-3 bg-white" data-session-row>
        <div class="d-flex justify-content-between align-items-center mb-2">
            <strong>Session</strong>
            <button type="button" class="btn btn-outline-danger btn-sm js-remove-internal-session">Remove</button>
        </div>
        <div class="mb-2">
            <label class="form-label">Session title <span class="text-danger">*</span></label>
            <input type="text" name="sessions[__INDEX__][title]" class="form-control" disabled autocomplete="off">
        </div>
        <div class="mb-2">
            <label class="form-label">Session content / notes</label>
            <textarea name="sessions[__INDEX__][content]" class="form-control" rows="4" disabled></textarea>
        </div>
        <div class="mb-2">
            <label class="form-label">Add videos</label>
            <input type="file" name="sessions[__INDEX__][videos][]" class="form-control" accept=".mp4,.webm,.mov,.avi,.mkv" multiple disabled>
            <div class="form-text">Max {{ (int) (102400 / 1024) }}&nbsp;MB per file (mp4, webm, mov, avi, mkv).</div>
        </div>
        <div class="mb-2">
            <label class="form-label">Add presentations (PPT/PPTX)</label>
            <input type="file" name="sessions[__INDEX__][ppts][]" class="form-control" accept=".ppt,.pptx" multiple disabled>
            <div class="form-text">Max 20&nbsp;MB per file.</div>
        </div>
        <div class="mb-2">
            <label class="form-label">Add PDFs</label>
            <input type="file" name="sessions[__INDEX__][pdfs][]" class="form-control" accept=".pdf" multiple disabled>
            <div class="form-text">Max 20&nbsp;MB per PDF.</div>
        </div>
        <div class="mb-0">
            <label class="form-label">Add YouTube URLs <span class="text-muted fw-normal">(one per line)</span></label>
            <textarea name="sessions[__INDEX__][youtube_urls_text]" class="form-control" rows="2" placeholder="https://www.youtube.com/watch?v=..." disabled></textarea>
        </div>
    </div>
</div>
