@php
    $calendarSessionEditable = $calendarSessionEditable ?? false;
    $calendarSessionUpdateBase = $calendarSessionUpdateBase ?? '';
    $calendarModalCounterpartyLabel = $calendarModalCounterpartyLabel ?? 'Tutor';
@endphp

<style>
    #calSessionModal.modal:not(.show) { display: none !important; }
    #calSessionModal .hidden { display: none !important; }

    #calSessionModal {
        position: fixed;
        inset: 0;
        z-index: 1055;
        overflow: hidden;
        background: rgba(15, 23, 42, .54);
        backdrop-filter: blur(14px);
    }

    #calSessionModal .modal-dialog {
        max-width: 680px;
        margin: 1.5rem auto;
    }

    #calSessionModal .modal-content {
        border: 1px solid rgba(203, 213, 225, .9);
        border-radius: 30px;
        overflow: hidden;
        background: #e9eef5;
        box-shadow: 0 30px 90px -40px rgba(15, 23, 42, .85);
    }

    #calSessionModal .modal-header {
        position: relative;
        padding: 20px 22px;
        border-bottom: 1px solid #f3f4f6;
        background:
            radial-gradient(circle at top left, rgba(37, 99, 235, .14), transparent 36%),
            linear-gradient(135deg, #e9eef5 0%, #e9eef5 52%, #dde6f1 100%);
    }

    #calSessionModal .modal-header::before {
        content: "";
        width: 42px;
        height: 42px;
        border-radius: 18px;
        background: #0f172a;
        box-shadow: inset 0 0 0 1px rgba(255,255,255,.08);
        margin-right: 12px;
        flex: 0 0 auto;
    }

    #calSessionModal .modal-title {
        font-size: 18px;
        font-weight: 900;
        letter-spacing: -0.04em;
        color: #0f172a;
    }

    #calSessionModal .btn-close {
        width: 34px;
        height: 34px;
        border-radius: 999px;
        background-color: rgba(255,255,255,.75);
        border: 1px solid #e2e8f0;
        opacity: 1;
        box-shadow: 0 10px 24px -18px rgba(15,23,42,.55);
    }

    #calSessionModal .modal-body {
        padding: 20px 22px 22px;
        background: #dde6f1;
    }

    .cal-modal-summary,
    .cal-modal-extra-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .cal-modal-summary {
        margin-bottom: 12px;
    }

    .cal-modal-extra-grid {
        padding-top: 14px;
        margin-top: 4px;
        border-top: 1px solid rgba(203, 213, 225, .55);
    }

    .cal-modal-item {
        background: #eef2f7;
        border: 1px solid rgba(203, 213, 225, .85);
        border-radius: 18px;
        padding: 12px 13px;
        min-height: 64px;
        box-shadow: 0 14px 30px -28px rgba(15, 23, 42, .55);
    }

    .cal-modal-item {
        position: relative;
    }

    .cal-modal-item.is-wide {
        grid-column: 1 / -1;
        background:
            linear-gradient(135deg, rgba(37, 99, 235, .10), rgba(147, 197, 253, .14)),
            #eef2f7;
    }

    .cal-modal-penalty-badge {
        position: absolute;
        top: 8px;
        right: 10px;
        font-size: 10px;
        font-weight: 800;
        color: #9f1239;
        background: #fee2e2;
        border: 1px solid #fecdd3;
        border-radius: 999px;
        padding: 2px 8px;
        line-height: 1.2;
    }

    .cal-modal-label {
        display: block;
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .11em;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 6px;
    }

    .cal-modal-value {
        display: block;
        font-size: 13px;
        font-weight: 850;
        color: #0f172a;
        line-height: 1.4;
        word-break: break-word;
    }

    #calSessionModal .cal-modal-input {
        width: 100%;
        border-radius: 15px;
        border: 1px solid rgba(203, 213, 225, .95);
        background: rgba(241, 245, 249, .95);
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 12px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    #calSessionModal textarea.cal-modal-input {
        min-height: 76px;
        max-height: 120px;
        resize: vertical;
    }

    #calSessionModal .cal-modal-input:focus {
        background: #ffffff;
        border-color: rgba(147, 197, 253, .95);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .10);
    }

    .cal-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    /* (legacy) keep bootstrap form-control styling from leaking */
    #calSessionModal .form-control { border-radius: 15px; }

    #calSessionModal .btn {
        border-radius: 999px;
        font-size: 12px;
        font-weight: 900;
        min-height: 40px;
        padding: 0 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease;
    }

    #calSessionModal .btn:hover {
        transform: translateY(-1px);
    }

    #calSessionModal .btn-primary {
        background: #2563eb;
        border: 1px solid #1d4ed8;
        color: #fff;
        box-shadow: 0 16px 30px -22px rgba(37, 99, 235, .8);
    }

    #calSessionModal .btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }

    #calSessionModal .btn-primary-soft {
        background: #2563eb;
        border: 1px solid #1d4ed8;
        color: #ffffff;
        box-shadow: 0 16px 30px -22px rgba(37, 99, 235, .8);
    }

    #calSessionModal .btn-primary-soft:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    #calSessionModal .btn-no-show {
        background: #eab308;
        border: 1px solid #ca8a04;
        color: #ffffff;
        box-shadow: 0 16px 30px -22px rgba(180, 83, 9, .8);
    }

    #calSessionModal .btn-no-show:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    @media (max-width: 640px) {
        #calSessionModal .modal-dialog {
            max-width: none;
            margin: 1rem;
        }

        .cal-modal-summary,
        .cal-modal-extra-grid {
            grid-template-columns: 1fr;
        }

        .cal-modal-actions {
            justify-content: stretch;
        }

        #calSessionModal .btn,
        #calModalJoinWrap {
            width: 100%;
        }
    }
</style>

<div class="modal fade" id="calSessionModal" tabindex="-1" aria-labelledby="calSessionModalLabel" aria-hidden="true"
     data-session-editable="{{ $calendarSessionEditable ? '1' : '0' }}"
     @if ($calendarSessionEditable) data-session-update-base="{{ e($calendarSessionUpdateBase) }}" @endif>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h2 class="modal-title flex-grow-1 mb-0" id="calSessionModalLabel">Session Details</h2>
            </div>

            <div class="modal-body small">
                <div class="cal-modal-summary">
                    <div class="cal-modal-item is-wide">
                        <span class="cal-modal-label">Course</span>
                        <span id="calModalPenaltyBadge" class="cal-modal-penalty-badge hidden">20 pts decrease</span>
                        <span class="cal-modal-value" id="calModalCourse"></span>
                    </div>

                    <div class="cal-modal-item">
                        <span class="cal-modal-label">{{ $calendarModalCounterpartyLabel }}</span>
                        <span class="cal-modal-value" id="calModalTutor"></span>
                    </div>

                    <div class="cal-modal-item">
                        <span class="cal-modal-label">Time</span>
                        <span class="cal-modal-value" id="calModalTime"></span>
                    </div>

                    <div class="cal-modal-item">
                        <span class="cal-modal-label">Mode</span>
                        <span class="cal-modal-value" id="calModalMode"></span>
                    </div>

                    <div class="cal-modal-item">
                        <span class="cal-modal-label">Status</span>
                        <span class="cal-modal-value" id="calModalStatus"></span>
                    </div>
                </div>

                @if ($calendarSessionEditable)
                    <form id="calSessionEditForm" method="post" action="#">
                        @csrf
                        @method('PATCH')

                        <div id="calModalExtraGrid" class="cal-modal-extra-grid">
                            <div id="calModalDescriptionInputWrap" class="cal-modal-item">
                                <label class="cal-modal-label" for="calModalDescriptionInput">Description</label>
                                <textarea class="cal-modal-input" name="description" id="calModalDescriptionInput" rows="2"></textarea>
                            </div>

                            <div id="calModalLocationInputWrap" class="cal-modal-item hidden">
                                <label class="cal-modal-label" for="calModalLocationInput">Location</label>
                                <textarea class="cal-modal-input" name="location" id="calModalLocationInput" rows="2" autocomplete="off"></textarea>
                            </div>
                        </div>
                    </form>

                    <div id="calModalActionsWrap" class="cal-modal-actions">
                        <form id="calNoShowForm" method="post" action="#" class="hidden">
                            @csrf
                            <button type="submit" class="btn btn-no-show btn-sm">No Show</button>
                        </form>

                        <button id="calModalSaveBtn" type="submit" form="calSessionEditForm" class="btn btn-primary btn-sm">Save</button>

                        <div id="calModalJoinWrap" class="hidden">
                            <button type="submit"
                                    form="calSessionEditForm"
                                    name="join_meeting"
                                    value="1"
                                    class="btn btn-primary-soft btn-sm">
                                Join
                            </button>
                        </div>
                    </div>
                @else
                    <div id="calModalExtraGrid" class="cal-modal-extra-grid">
                        <div id="calModalDescriptionReadWrap" class="cal-modal-item">
                            <span class="cal-modal-label">Description</span>
                            <span class="cal-modal-value" id="calModalDescriptionRead"></span>
                        </div>

                        <div id="calModalLocWrap" class="cal-modal-item hidden">
                            <span class="cal-modal-label">Location</span>
                            <span class="cal-modal-value" id="calModalLoc"></span>
                        </div>
                    </div>

                    <div id="calModalActionsWrap" class="cal-modal-actions">
                        <form id="calNoShowForm" method="post" action="#" class="hidden">
                            @csrf
                            <button type="submit" class="btn btn-no-show btn-sm">No Show</button>
                        </form>

                        <div id="calModalJoinWrap" class="hidden">
                            <a id="calModalJoinBtn" href="#" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
                                Join
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('calSessionModal');
    if (!modalEl) return;
    var editForm = document.getElementById('calSessionEditForm');
    if (editForm) {
        editForm.addEventListener('keydown', function (event) {
            if (event.key !== 'Enter') return;
            if (event.target instanceof HTMLTextAreaElement) return;
            event.preventDefault();
            editForm.requestSubmit();
        });
    }

    function syncExtraGridVisibility() {
        var grid = document.getElementById('calModalExtraGrid');
        if (!grid) return;
        var any = false;
        for (var i = 0; i < grid.children.length; i++) {
            var el = grid.children[i];
            if (!el.classList.contains('hidden')) {
                any = true;
                break;
            }
        }
        grid.classList.toggle('hidden', !any);
    }

    modalEl.addEventListener('show.bs.modal', function (event) {
        var tr = event.relatedTarget;
        if (!tr || !tr.classList.contains('cal-tg-block')) return;

        var ds = tr.dataset;
        var editable = modalEl.getAttribute('data-session-editable') === '1';
        var isCancelled = (ds.isCancelled || '') === '1';

        var modeRaw = (ds.sessionModeRaw || '').trim().toLowerCase();
        var modeText = (ds.sessionMode || '').trim().toLowerCase();

        var online = modeRaw === 'online' || modeText === 'online';
        var inPerson = modeRaw === 'in_person' || modeRaw === 'in-person' || modeText === 'in person';

        var desc = ds.description || '';
        var descTrimmed = (desc || '').trim();
        var locTrimmed = ((ds.location || '')).trim();
        var hasDesc = descTrimmed.length > 0;
        var hasLoc = locTrimmed.length > 0;
        var link = (ds.meetingLink || '').trim();

        document.getElementById('calModalCourse').textContent = (ds.courseCode || '—') + ' — ' + (ds.courseTitle || '—');
        document.getElementById('calModalTutor').textContent = ds.counterpartyName || '—';
        document.getElementById('calModalTime').textContent = (ds.startTime || '—') + ' – ' + (ds.endTime || '—');
        document.getElementById('calModalMode').textContent = ds.sessionMode || '—';
        document.getElementById('calModalStatus').textContent = ds.status || '—';

        var joinWrap = document.getElementById('calModalJoinWrap');
        var joinBtn = document.getElementById('calModalJoinBtn');
        var locInputWrap = document.getElementById('calModalLocationInputWrap');
        var locInput = document.getElementById('calModalLocationInput');
        var locWrap = document.getElementById('calModalLocWrap');
        var noShowForm = document.getElementById('calNoShowForm');
        var descInputWrap = document.getElementById('calModalDescriptionInputWrap');
        var descReadWrap = document.getElementById('calModalDescriptionReadWrap');
        var penaltyBadge = document.getElementById('calModalPenaltyBadge');
        var actionsWrap = document.getElementById('calModalActionsWrap');

        if (joinWrap) joinWrap.classList.add('hidden');
        if (joinBtn) joinBtn.href = '#';

        if (locInputWrap) locInputWrap.classList.add('hidden');
        if (locInput) locInput.value = '';

        if (locWrap) locWrap.classList.add('hidden');
        if (descInputWrap) descInputWrap.classList.add('hidden');
        if (descReadWrap) descReadWrap.classList.add('hidden');
        if (penaltyBadge) penaltyBadge.classList.add('hidden');
        if (actionsWrap) actionsWrap.classList.remove('hidden');

        if (noShowForm) {
            noShowForm.classList.add('hidden');
            noShowForm.action = '#';
            noShowForm.onsubmit = null;
        }

        if (isCancelled) {
            document.getElementById('calModalStatus').textContent = 'Cancelled';
            if (actionsWrap) actionsWrap.classList.add('hidden');
            if (joinWrap) joinWrap.classList.add('hidden');

            if (editable) {
                var saveBtnCancelled = document.getElementById('calModalSaveBtn');
                if (saveBtnCancelled) saveBtnCancelled.classList.add('hidden');
                var descCancelled = document.getElementById('calModalDescriptionInput');
                if (descCancelled) {
                    descCancelled.value = desc;
                    descCancelled.disabled = true;
                }
                if (locInput) {
                    locInput.value = locTrimmed;
                    locInput.disabled = true;
                }
                if (locInputWrap) locInputWrap.classList.add('hidden');
                if (descInputWrap) descInputWrap.classList.toggle('hidden', !hasDesc);
            } else {
                var descReadCancelled = document.getElementById('calModalDescriptionRead');
                if (descReadCancelled && hasDesc) descReadCancelled.textContent = descTrimmed;
                if (descReadWrap) descReadWrap.classList.toggle('hidden', !hasDesc);
                if (inPerson && locWrap) {
                    locWrap.classList.toggle('hidden', !hasLoc);
                    var locElCancelled = document.getElementById('calModalLoc');
                    if (locElCancelled && hasLoc) locElCancelled.textContent = locTrimmed;
                }
            }
            syncExtraGridVisibility();
            return;
        }

        var sessionStartsAtIso = (ds.startsAtIso || '').trim();
        var sessionPassed = (ds.sessionPassed || '') === '1';
        var canReportNoShow = (ds.canReportNoShow || '') === '1';
        var noShowReported = (ds.noShowReported || '') === '1';
        var noShowTargetForViewer = (ds.noShowTargetForViewer || '') === '1';
        var noShowTargetRole = (ds.noShowTargetRole || '').trim().toLowerCase();
        var tutorNoShowForViewer = (ds.tutorNoShowForViewer || '') === '1';
        var noShowPenaltyForViewer = (ds.noShowPenaltyForViewer || '') === '1';
        if (!sessionPassed && sessionStartsAtIso) {
            var startsAtMs = Date.parse(sessionStartsAtIso);
            if (!Number.isNaN(startsAtMs)) {
                sessionPassed = Date.now() >= startsAtMs;
            }
        }
        if (!sessionPassed) {
            canReportNoShow = false;
        }

        if (canReportNoShow && noShowForm && ds.noShowUrl) {
            noShowForm.classList.remove('hidden');
            noShowForm.action = ds.noShowUrl;
            noShowForm.onsubmit = async function (submitEvent) {
                submitEvent.preventDefault();
                var confirmed = await window.showConfirmModal({
                    title: 'Report no show',
                    message: 'Are you sure the other person did not attend this session?',
                    confirmText: 'Report no show',
                    cancelText: 'Keep session',
                    variant: 'warning',
                });
                if (confirmed) {
                    noShowForm.submit();
                }
            };
        }

        if (noShowTargetForViewer) {
            document.getElementById('calModalStatus').textContent = 'You did not show';
        }

        if (tutorNoShowForViewer) {
            document.getElementById('calModalStatus').textContent = 'Tutor did not show';
        }

        if (noShowReported) {
            if (descInputWrap) descInputWrap.classList.add('hidden');
            if (descReadWrap) descReadWrap.classList.add('hidden');
            if (locInputWrap) locInputWrap.classList.add('hidden');
            if (actionsWrap) actionsWrap.classList.add('hidden');
            if (locInput) locInput.disabled = true;
            var descInputReadOnly = document.getElementById('calModalDescriptionInput');
            if (descInputReadOnly) descInputReadOnly.disabled = true;
            syncExtraGridVisibility();
        } else {
            if (locInput) locInput.disabled = false;
            var descInputEditable = document.getElementById('calModalDescriptionInput');
            if (descInputEditable) descInputEditable.disabled = false;
        }

        if (noShowPenaltyForViewer && noShowTargetRole === 'tutor' && penaltyBadge) {
            penaltyBadge.classList.remove('hidden');
        }

        if (editable) {
            var form = document.getElementById('calSessionEditForm');
            var base = modalEl.getAttribute('data-session-update-base') || '';
            var saveBtn = document.getElementById('calModalSaveBtn');

            if (form && base && ds.sessionId) {
                form.action = base.replace(/\/$/, '') + '/' + ds.sessionId;
            }

            var descInput = document.getElementById('calModalDescriptionInput');
            if (descInput) descInput.value = desc;

            var showDescEditor = !noShowReported && (!sessionPassed || hasDesc);
            if (descInputWrap) descInputWrap.classList.toggle('hidden', !showDescEditor);

            var showLocEditor = !noShowReported && inPerson && (!sessionPassed || hasLoc);
            if (locInputWrap && locInput) {
                locInputWrap.classList.toggle('hidden', !showLocEditor);
                if (showLocEditor) locInput.value = locTrimmed;
            }

            if (online && !noShowReported && !sessionPassed && joinWrap) {
                joinWrap.classList.remove('hidden');
            }

            if (sessionPassed) {
                if (locInput) locInput.disabled = true;
                if (descInput) descInput.disabled = true;
                if (saveBtn) saveBtn.classList.add('hidden');
            } else {
                if (locInput) locInput.disabled = false;
                if (descInput) descInput.disabled = false;
                if (saveBtn) saveBtn.classList.remove('hidden');
            }
        } else {
            var descRead = document.getElementById('calModalDescriptionRead');
            var showDescRead = !noShowReported && hasDesc;
            if (descReadWrap) descReadWrap.classList.toggle('hidden', !showDescRead);
            if (descRead && showDescRead) descRead.textContent = descTrimmed;

            var showLocRead = !noShowReported && inPerson && hasLoc;
            if (locWrap) locWrap.classList.toggle('hidden', !showLocRead);
            if (showLocRead) {
                var locEl = document.getElementById('calModalLoc');
                if (locEl) locEl.textContent = locTrimmed;
            }

            if (online && !noShowReported && !sessionPassed && joinWrap && joinBtn && link) {
                joinWrap.classList.remove('hidden');
                joinBtn.href = link;
            }
        }

        if (!noShowReported) syncExtraGridVisibility();
    });
});
</script>