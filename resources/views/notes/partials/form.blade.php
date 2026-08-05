<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" id="title" value="{{ old('title', $note?->title) }}"
        class="form-control @error('title') is-invalid @enderror" required>
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label">Description</label>
    <textarea name="content" id="content" rows="5"
        class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $note?->content) }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="assigned_to" class="form-label">Assigned To</label>
        <select name="assigned_to" id="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror">
            <option value="">Unassigned</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('assigned_to', $note?->assigned_to) === (string) $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('assigned_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="priority" class="form-label">Priority</label>
        <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
            @foreach (['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $note?->priority ?? 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (['pending' => 'Pending', 'in_progress' => 'In Progress', 'done' => 'Done'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $note?->status ?? 'pending') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="progress" class="form-label">Progress (%)</label>
        <input type="number" name="progress" id="progress" min="0" max="100"
            value="{{ old('progress', $note?->progress ?? 0) }}"
            class="form-control @error('progress') is-invalid @enderror" required>
        @error('progress')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="due_date" class="form-label">Due Date</label>
        <input type="date" name="due_date" id="due_date"
            value="{{ old('due_date', $note?->due_date?->format('Y-m-d')) }}"
            class="form-control @error('due_date') is-invalid @enderror">
        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
