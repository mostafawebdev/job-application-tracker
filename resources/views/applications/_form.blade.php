@csrf
@if ($application->exists)
    @method('put')
@endif

<div class="form-grid">
    <label>
        <span>Company</span>
        <input type="text" name="company" value="{{ old('company', $application->company) }}" required maxlength="120">
        @error('company') <em>{{ $message }}</em> @enderror
    </label>

    <label>
        <span>Role</span>
        <input type="text" name="role" value="{{ old('role', $application->role) }}" required maxlength="120">
        @error('role') <em>{{ $message }}</em> @enderror
    </label>

    <label>
        <span>Stage</span>
        <select name="stage">
            @foreach (\App\Enums\Stage::cases() as $stage)
                <option value="{{ $stage->value }}" @selected(old('stage', $application->stage->value) === $stage->value)>{{ $stage->label() }}</option>
            @endforeach
        </select>
    </label>

    <label>
        <span>Location</span>
        <input type="text" name="location" value="{{ old('location', $application->location) }}" maxlength="120">
    </label>

    <label>
        <span>Where it came from</span>
        <input type="text" name="source" value="{{ old('source', $application->source) }}" maxlength="60" placeholder="job board, referral, company site">
    </label>

    <label>
        <span>Salary range</span>
        <input type="text" name="salary_range" value="{{ old('salary_range', $application->salary_range) }}" maxlength="60">
    </label>

    <label class="wide">
        <span>Job post URL</span>
        <input type="url" name="url" value="{{ old('url', $application->url) }}" maxlength="500" placeholder="https://">
        @error('url') <em>{{ $message }}</em> @enderror
    </label>

    <label>
        <span>Applied on</span>
        <input type="date" name="applied_at" value="{{ old('applied_at', $application->applied_at?->format('Y-m-d')) }}">
        @error('applied_at') <em>{{ $message }}</em> @enderror
    </label>

    <label>
        <span>Next follow-up</span>
        <input type="date" name="next_follow_up_at" value="{{ old('next_follow_up_at', $application->next_follow_up_at?->format('Y-m-d')) }}">
        @error('next_follow_up_at') <em>{{ $message }}</em> @enderror
    </label>
</div>

<div class="form-actions">
    <button class="button" type="submit">{{ $application->exists ? 'Save changes' : 'Add application' }}</button>
    <a class="link" href="{{ $application->exists ? route('applications.show', $application) : route('applications.index') }}">Cancel</a>
</div>
