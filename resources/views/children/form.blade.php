<x-site-layout :title="$child->exists ? 'Ubah data anak' : 'Tambah anak'">
    <div class="app-page">
        <div class="wrap narrow-wrap">
            <div class="app-page__head">
                <h1>{{ $child->exists ? 'Ubah data '.$child->name : 'Tambah anak' }}</h1>
                <p class="t-lead">Cukup nama panggilan dan kelas. Kami tidak meminta data pribadi lain.</p>
            </div>

            <form method="POST" class="form-card" action="{{ $child->exists ? route('children.update', $child) : route('children.store') }}" novalidate>
                @csrf
                @if ($child->exists) @method('PUT') @endif

                <div class="field">
                    <label for="name">Nama panggilan</label>
                    <input id="name" name="name" value="{{ old('name', $child->name) }}" maxlength="50" autocomplete="off" required
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                    @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="grade">Kelas</label>
                    <select id="grade" name="grade" @error('grade') aria-invalid="true" aria-describedby="grade-error" @enderror>
                        @foreach (\App\Models\Subject::GRADES as $g)
                            <option value="{{ $g }}" @selected((int) old('grade', $child->grade) === $g)>Kelas {{ $g }}</option>
                        @endforeach
                    </select>
                    @error('grade')<p class="field__error" id="grade-error">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="weekly_goal">Target kuis per minggu</label>
                    <input id="weekly_goal" type="number" name="weekly_goal" min="1" max="{{ \App\Models\Child::MAX_WEEKLY_GOAL }}" inputmode="numeric"
                           value="{{ old('weekly_goal', $child->weekly_goal) }}"
                           aria-describedby="weekly_goal-hint @error('weekly_goal') weekly_goal-error @enderror" @error('weekly_goal') aria-invalid="true" @enderror>
                    <p class="t-small muted" id="weekly_goal-hint" style="margin:0">Dihitung Senin sampai Minggu. Latihan ulang soal yang salah tidak ikut dihitung.</p>
                    @error('weekly_goal')<p class="field__error" id="weekly_goal-error">{{ $message }}</p>@enderror
                </div>

                <div class="btn-row">
                    <button class="btn btn--primary" type="submit">{{ $child->exists ? 'Simpan perubahan' : 'Tambah anak' }}</button>
                    <a class="btn btn--secondary" href="{{ route('children.index') }}">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-site-layout>
