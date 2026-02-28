@extends('layouts.app')

@section('title', 'ÉCHELON — Private Discourse')

@section('content')

<style>
/* Feed */
.feed {
    display: flex;
    flex-direction: column;
    gap: 60px;
}

/* Note */
.note {
    display: flex;
    gap: 22px;
    padding-bottom: 40px;
    border-bottom: 1px solid rgba(0,0,0,0.08);
}

/* Avatar (placeholder only) */
.avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background-color: #d8d0c4;
    flex-shrink: 0;
}

/* Content */
.note-content {
    flex: 1;
}

.note-author {
    font-size: 13px;
    letter-spacing: 0.08em;
    color: #5e554c;
    margin-bottom: 16px;
}

.note-body {
    font-size: 22px;
    line-height: 1.6;
    margin-bottom: 22px;
}

/* Actions */
.note-actions {
    display: flex;
    gap: 28px;
    font-size: 13px;
    color: #7a7066;
}

.note-actions a {
    text-decoration: none;
    color: inherit;
}

.note-actions a:hover {
    color: #7a1f2b;
}
</style>

<div class="feed">

    @forelse($posts as $post)
        <div class="note">
            <div class="avatar"></div>

            <div class="note-content">
                <div class="note-author">
                    ANONYMOUS AUTHOR · {{ $post->created_at->diffForHumans() }}
                </div>

                <div class="note-body">
                    {{ $post->content }}
                </div>

                <div class="note-actions">
                    <a href="#">Like</a>
                    <a href="#">Reply</a>
                    <a href="#">Share</a>
                </div>
            </div>
        </div>
    @empty
        <p>No notes yet. Be the first to compose.</p>
    @endforelse

</div>

<a href="{{ route('posts.create') }}" class="compose">Compose Note</a>

@endsection

