@extends('layouts.app')

@section('title', 'Compose — ÉCHELON')

@section('content')

<style>
.compose-wrapper {
    max-width: 700px;
    margin: 60px auto;
}

.compose-title {
    font-size: 26px;
    margin-bottom: 40px;
    letter-spacing: 0.05em;
}

.compose-form input,
.compose-form textarea {
    width: 100%;
    padding: 18px;
    font-size: 18px;
    font-family: "Georgia", "Times New Roman", serif;
    border: 1px solid rgba(0,0,0,0.15);
    background: #faf7f2;
    margin-bottom: 20px;
    resize: vertical;
}

.compose-form textarea:focus,
.compose-form input:focus {
    outline: none;
    border-color: #7a1f2b;
}

.compose-actions {
    margin-top: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.compose-actions a {
    text-decoration: none;
    font-size: 14px;
    color: #6f665c;
}

.compose-actions a:hover {
    color: #7a1f2b;
}

.compose-actions button {
    background: none;
    border: none;
    font-size: 14px;
    letter-spacing: 0.05em;
    color: #4a3b32;
    cursor: pointer;
}

.compose-actions button:hover {
    color: #7a1f2b;
}
</style>

<div class="compose-wrapper">

    <div class="compose-title">Compose a Note</div>

    <form action="{{ route('posts.store') }}" method="POST" class="compose-form">
        @csrf

        <!-- Hidden title field so controller works -->
        <input type="hidden" name="title" value="Note">

        <textarea
            name="content"
            placeholder="Write with intention. Silence is allowed."
            required>{{ old('content') }}</textarea>

        @error('content')
        <div style="color:red; margin-top:8px;">{{ $message }}</div>
        @enderror

        <div class="compose-actions">
            <a href="{{ route('posts.index') }}">← Return to Feed</a>
            <button type="submit">Publish Note</button>
        </div>
    </form>

</div>

@endsection
