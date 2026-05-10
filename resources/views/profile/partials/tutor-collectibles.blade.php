@php
    $cardStacks = $cardStacks ?? collect();
    $catalogFrames = $catalogFrames ?? collect();
    $ownedFrames = $ownedFrames ?? collect();
    $equippedFrameId = $equippedFrameId ?? null;
@endphp

<div class="mb-5 rounded-2xl border border-blue-100 bg-white p-5 shadow-[0_12px_30px_-18px_rgba(15,23,42,.2)]">
    <p class="mb-4 text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">
        Collectible cards
    </p>

    @if ($cardStacks->isEmpty())
        <p class="text-sm font-medium text-slate-400">
            Cards you earn from session milestones appear here.
        </p>
    @else
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 md:grid-cols-3">
            @foreach ($cardStacks as $stack)
                <div class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <i class="{{ $stack->card?->icon_class ?: 'bi-stars' }} mt-0.5 text-xl text-blue-700" aria-hidden="true"></i>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-bold text-slate-900">
                            {{ $stack->card?->name }}
                        </p>

                        @if ($stack->card?->rarity)
                            <p class="text-[10px] font-semibold capitalize text-slate-400">
                                {{ $stack->card->rarity }}
                            </p>
                        @endif

                        <p class="mt-1 text-xs font-extrabold text-slate-400">
                            × {{ $stack->quantity }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mb-5 rounded-2xl border border-blue-100 bg-white p-5 shadow-[0_12px_30px_-18px_rgba(15,23,42,.2)]">
    <div class="mb-4">
        <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">
            Profile frames
        </p>
        <p class="mt-1 text-sm font-medium text-slate-500">
            Equip a frame for a subtle ring around your avatar on your profile.
        </p>
    </div>

    @if ($catalogFrames->isEmpty())
        <p class="text-sm font-medium text-slate-400">
            No frames available.
        </p>
    @else
        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('profile.equipFrame') }}" method="post">
                @csrf
                <input type="hidden" name="profile_frame_id" value="">
                <button
                    type="submit"
                    class="rounded-full border px-4 py-2 text-xs font-extrabold transition
                    {{ $equippedFrameId === null
                        ? 'border-blue-300 bg-blue-50 text-blue-700'
                        : 'border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700' }}">
                    None
                </button>
            </form>

            @foreach ($catalogFrames as $frame)
                @php
                    $owns = $ownedFrames->contains(fn ($o) => (int) $o->profile_frame_id === (int) $frame->id);
                    $isEquipped = (int) $equippedFrameId === (int) $frame->id;
                @endphp

                @if ($owns)
                    <form action="{{ route('profile.equipFrame') }}" method="post">
                        @csrf
                        <input type="hidden" name="profile_frame_id" value="{{ $frame->id }}">
                        <button
                            type="submit"
                            class="rounded-full border px-4 py-2 text-xs font-extrabold transition
                            {{ $isEquipped
                                ? 'border-blue-300 bg-blue-50 text-blue-700'
                                : 'border-slate-200 bg-white text-slate-600 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700' }}">
                            {{ $frame->name }}
                        </button>
                    </form>
                @else
                    <button
                        type="button"
                        class="cursor-not-allowed rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-xs font-extrabold text-slate-300"
                        disabled
                        title="Unlocked via milestones">
                        {{ $frame->name }}
                    </button>
                @endif
            @endforeach
        </div>
    @endif
</div>