@if ($errors->any())
    <div class="alert alert-danger">Please fix the errors below.</div>
@endif

<div class="form-group">
    <label for="title">Title</label>
    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $task->title) }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $task->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <div class="mb-1">Status</div>
    @foreach (\App\Enums\TaskStatus::cases() as $status)
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="status-{{ $status->value }}" name="status" value="{{ $status->value }}" @checked(old('status', $task->status?->value) === $status->value) class="custom-control-input @error('status') is-invalid @enderror">
            <label class="custom-control-label" for="status-{{ $status->value }}">{{ $status->label() }}</label>
        </div>
    @endforeach
    @error('status')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ old('return_url', $returnUrl ?? route('tasks.index')) }}" class="btn btn-link">Cancel</a>
