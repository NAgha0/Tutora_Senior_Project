@extends('layouts.app')

@section('title', 'Edit Profile — Tutora')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

    <style>
        .crop-modal {
            background: rgba(15, 23, 42, .62);
            backdrop-filter: blur(10px);
        }

        .cropper-container {
            max-width: 100% !important;
        }

        .tu-btn-soft-logout-blue {
            background: #2563eb;
            color: #ffffff;
            border: 1px solid #1d4ed8;
        }

        .tu-btn-soft-logout-blue:hover {
            background: #1d4ed8;
            color: #fff;
            box-shadow: 0 8px 18px -12px rgba(30, 58, 138, .45);
        }
    </style>
@endsection

@section('content')
<div class="min-h-screen bg-[#f3f4f6] px-6 py-5 w-full">
    <main class="w-full">
        <div class="mb-5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('profile.show') }}"
                   class="flex h-12 w-12 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-900 shadow-sm transition hover:border-slate-300 hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="h-5 w-5"></i>
                </a>

                <div>
                    <h1 class="text-2xl font-black tracking-[-0.04em] text-slate-900">Edit Profile</h1>
                    <p class="text-sm font-medium text-slate-500">Update your bio and profile photo.</p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('profile.show') }}"
                   class="tu-btn-soft tu-btn-soft-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back
                </a>

                <a href="{{ route('logout') }}"
                   class="tu-btn-soft tu-btn-soft-logout-blue inline-flex items-center gap-1.5 px-3.5 py-2.5 text-xs">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Logout
                </a>
            </div>
        </div>

        <section class="relative overflow-hidden rounded-[28px] border border-blue-100 bg-white shadow-[0_24px_55px_-42px_rgba(15,23,42,.55)]">
            <div class="absolute inset-x-0 top-0 h-1 bg-blue-600"></div>
            <div class="absolute right-0 top-0 h-56 w-56 rounded-full bg-blue-50/30 blur-3xl"></div>

            <div class="relative p-6">
                <div class="mb-4 flex items-start justify-between gap-5">
                    <div>
                        <h2 class="text-xl font-black tracking-[-0.03em] text-slate-900">Profile details</h2>
                        <p class="mt-1 max-w-2xl text-sm font-medium leading-6 text-slate-500">
                            Display name comes from your first and last name on file. Bio and profile photo are optional.
                        </p>
                    </div>

                    <div class="user-avatar-round h-16 w-16 shrink-0 overflow-hidden rounded-full border-4 border-white bg-blue-50 text-blue-700 shadow-[0_16px_32px_-22px_rgba(37,99,235,.65)]">
                        @include('profile.partials.avatar-face', ['user' => $user])
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-bold text-rose-700">
                        <ul class="mb-0 list-inside list-disc">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profile-edit-form">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="bio" class="mb-2 block text-xs font-black uppercase tracking-wide text-slate-500">
                            Bio <span class="normal-case tracking-normal text-slate-400">(optional)</span>
                        </label>

                        <textarea
                            id="bio"
                            name="bio"
                            rows="3"
                            maxlength="2000"
                            placeholder="Add a short introduction, or leave this blank."
                            class="w-full rounded-2xl border border-blue-100 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-300 focus:ring-4 focus:ring-blue-200/10 @error('bio') border-rose-200 @enderror"
                        >{{ old('bio', $user->bio ?? '') }}</textarea>

                        <p class="mt-2 text-sm font-medium text-slate-500">Visible on your profile. You can leave this empty.</p>

                        @error('bio')
                            <div class="mt-1 text-sm font-semibold text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-6 space-y-3">
                        <label class="mb-2 block text-xs font-black uppercase tracking-wide text-slate-500">
                            Profile photo <span class="normal-case tracking-normal text-slate-400">(optional)</span>
                        </label>

                        <div class="mb-3 flex flex-wrap items-center gap-3">
                            <div class="user-avatar-round h-16 w-16 overflow-hidden rounded-full border-4 border-white bg-blue-50 text-blue-700 shadow-[0_16px_32px_-22px_rgba(37,99,235,.65)]">
                                @include('profile.partials.avatar-face', ['user' => $user])
                            </div>

                            @if ($user->profile_photo_url)
                                <label for="remove_profile_photo" class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-600">
                                    <input
                                        class="h-4 w-4 rounded border-slate-300 text-blue-700 focus:ring-blue-200"
                                        type="checkbox"
                                        name="remove_profile_photo"
                                        id="remove_profile_photo"
                                        value="1"
                                        {{ old('remove_profile_photo') ? 'checked' : '' }}
                                    >
                                    Remove current photo
                                </label>
                            @endif
                        </div>

                        <p class="mb-3 text-sm font-medium leading-6 text-slate-500">
                            If you do not upload a photo, your initials are shown instead. Cropped images are saved as a 400×400 avatar.
                        </p>

                        <input type="file" class="hidden" id="photo_picker" accept="image/*">
                        <input type="file" class="hidden @error('profile_photo') border-rose-200 @enderror" name="profile_photo" id="profile_photo" accept="image/jpeg">

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                id="btn_choose_photo"
                                class="tu-file-picker-btn inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-slate-300 bg-slate-200 px-5 text-sm font-black text-slate-800 shadow-sm transition hover:bg-slate-300 @error('profile_photo') ring-2 ring-rose-400 ring-offset-2 @enderror"
                            >
                                <i class="bi bi-image"></i>
                                Choose &amp; crop photo
                            </button>

                            <span class="text-sm font-semibold text-slate-500" id="crop_status"></span>
                        </div>

                        @error('profile_photo')
                            <div class="mt-1 text-sm font-semibold text-rose-700">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center justify-center rounded-full border border-blue-300 bg-blue-600 px-6 text-sm font-black text-white transition hover:-translate-y-0.5 hover:bg-blue-600 hover:shadow-[0_14px_26px_-20px_rgba(37,99,235,.7)]"
                        >
                            Save changes
                        </button>

                        <a
                            href="{{ route('profile.show') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-full border border-blue-200 bg-white px-6 text-sm font-black text-blue-700 transition hover:-translate-y-0.5 hover:bg-blue-50"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>

<div class="crop-modal fixed inset-0 z-[1055] overflow-y-auto" hidden id="cropModal" tabindex="-1" aria-labelledby="cropModalTitle" aria-hidden="true">
    <div class="mx-auto flex min-h-screen max-w-6xl items-center justify-center p-5">
        <div class="modal-content w-full overflow-hidden rounded-[28px] bg-white shadow-2xl">
            <div class="flex items-center justify-between bg-[#0b1220] px-6 py-4 text-white">
                <h2 class="text-base font-black" id="cropModalTitle">Position your photo</h2>
                <button type="button" class="rounded-full p-2 text-white/70 transition hover:bg-white/10 hover:text-white" data-close-crop-modal aria-label="Close">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div class="grid max-h-[72vh] grid-cols-1 overflow-hidden lg:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
                <div class="flex min-h-[420px] items-center justify-center bg-[#0b1220] p-5">
                    <div class="max-h-[56vh] w-full">
                        <img id="crop-image" src="" alt="" class="block max-h-[56vh] max-w-full">
                    </div>
                </div>

                <aside class="flex min-h-[420px] flex-col border-t border-blue-100 bg-white p-6 lg:border-l lg:border-t-0">
                    <p class="mb-5 text-sm font-medium leading-6 text-slate-500">
                        Drag the image to frame your face. Use the zoom buttons or your mouse wheel. The square matches your round profile picture.
                    </p>

                    <div class="mb-5 text-center">
                        <div class="mb-3 text-xs font-black uppercase tracking-wide text-slate-500">Preview</div>
                        <div class="mx-auto mb-4 h-36 w-36 overflow-hidden rounded-full border-4 border-blue-100 bg-slate-100 shadow-[0_8px_24px_rgba(37,99,235,.12)]">
                            <div class="crop-preview h-full w-full"></div>
                        </div>
                    </div>

                    <div class="mb-4 flex flex-wrap justify-center gap-2">
                        <button type="button" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-800 hover:bg-slate-50" id="crop_zoom_out" title="Zoom out">−</button>
                        <button type="button" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-800 hover:bg-slate-50" id="crop_zoom_in" title="Zoom in">+</button>
                        <button type="button" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-800 hover:bg-slate-50" id="crop_reset" title="Reset">Reset</button>
                    </div>

                    <p class="mt-auto text-center text-sm font-medium text-slate-500">Output: 400 × 400 px, square.</p>
                </aside>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-blue-100 bg-slate-50 px-6 py-4">
                <button type="button" class="inline-flex min-h-11 items-center justify-center rounded-full border border-blue-200 bg-white px-6 text-sm font-black text-blue-700 hover:bg-blue-50" data-close-crop-modal>
                    Cancel
                </button>

                <button type="button" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-blue-300 bg-blue-600 px-6 text-sm font-black text-white hover:bg-blue-600" id="btn_apply_crop">
                    <i class="bi bi-check2"></i>
                    Use this crop
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
    <script>
        (function () {
            const picker = document.getElementById('photo_picker');
            const targetInput = document.getElementById('profile_photo');
            const btnChoose = document.getElementById('btn_choose_photo');
            const cropImg = document.getElementById('crop-image');
            const cropModalEl = document.getElementById('cropModal');
            const btnApply = document.getElementById('btn_apply_crop');
            const removeCb = document.getElementById('remove_profile_photo');
            const cropStatus = document.getElementById('crop_status');
            const previewEl = document.querySelector('.crop-preview');
            let cropper = null;
            let objectUrl = null;

            function openCropModal() {
                cropModalEl.hidden = false;
                cropModalEl.classList.remove('hidden');
                cropModalEl.setAttribute('aria-hidden', 'false');

                setTimeout(function () {
                    cropModalEl.dispatchEvent(new Event('shown.bs.modal'));
                }, 100);
            }

            function closeCropModal() {
                cropModalEl.hidden = true;
                cropModalEl.classList.add('hidden');
                cropModalEl.setAttribute('aria-hidden', 'true');
                cropModalEl.dispatchEvent(new Event('hidden.bs.modal'));
            }

            function destroyCropper() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            }

            btnChoose.addEventListener('click', function () {
                picker.value = '';
                picker.click();
            });

            document.querySelectorAll('[data-close-crop-modal]').forEach(function (btn) {
                btn.addEventListener('click', closeCropModal);
            });

            cropModalEl.addEventListener('hidden.bs.modal', function () {
                destroyCropper();
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                cropImg.removeAttribute('src');
            });

            cropModalEl.addEventListener('shown.bs.modal', function () {
                if (!cropImg.getAttribute('src')) {
                    return;
                }

                destroyCropper();

                const start = function () {
                    cropper = new Cropper(cropImg, {
                        aspectRatio: 1,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.92,
                        responsive: true,
                        background: false,
                        guides: true,
                        center: true,
                        highlight: true,
                        modal: true,
                        preview: previewEl,
                    });
                };

                if (cropImg.complete && cropImg.naturalWidth) {
                    start();
                } else {
                    cropImg.onload = function () {
                        cropImg.onload = null;
                        start();
                    };
                }
            });

            picker.addEventListener('change', function () {
                const file = picker.files && picker.files[0];

                if (!file) {
                    return;
                }

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                }

                objectUrl = URL.createObjectURL(file);
                destroyCropper();
                cropImg.src = objectUrl;

                openCropModal();
            });

            document.getElementById('crop_zoom_in').addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(0.12);
                }
            });

            document.getElementById('crop_zoom_out').addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(-0.12);
                }
            });

            document.getElementById('crop_reset').addEventListener('click', function () {
                if (cropper) {
                    cropper.reset();
                }
            });

            btnApply.addEventListener('click', function () {
                if (!cropper) {
                    return;
                }

                const canvas = cropper.getCroppedCanvas({
                    width: 400,
                    height: 400,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });

                if (!canvas) {
                    return;
                }

                canvas.toBlob(function (blob) {
                    if (!blob) {
                        return;
                    }

                    const file = new File([blob], 'avatar.jpg', { type: 'image/jpeg' });
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    targetInput.files = dt.files;

                    if (removeCb) {
                        removeCb.checked = false;
                    }

                    cropStatus.textContent = 'New photo ready — click Save changes.';
                    closeCropModal();
                }, 'image/jpeg', 0.92);
            });
        })();
    </script>
@endsection
