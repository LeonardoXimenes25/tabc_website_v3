<div class="comment-item ms-{{ $level * 4 }} mb-3 p-3 border rounded">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <strong>{{ $comment->user->name }}</strong>
        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
    </div>
    <p>{{ $comment->body }}</p>

    @auth
    <button class="btn btn-sm btn-link text-primary toggle-reply-btn" data-id="{{ $comment->id }}">
        Reply
    </button>

    <form action="{{ route('songs.comments.reply', ['song' => $song->slug, 'comment' => $comment->id]) }}"
          method="POST"
          class="mb-2 reply-form"
          id="reply-form-{{ $comment->id }}"
          style="display: none;">
        @csrf
        <textarea name="body" class="form-control form-control-sm mt-2" rows="2" placeholder="Reply to this comment..." required></textarea>
        <button type="submit" class="btn btn-sm btn-outline-primary mt-1">Send Reply</button>
    </form>
    @endauth

    @php
        $repliesCount = $comment->replies->count();
    @endphp

    @if ($repliesCount > 0)
        <div class="replies-list mt-2">
            <button class="btn btn-sm btn-link text-secondary show-more-replies-btn mt-2" data-id="{{ $comment->id }}">
                🔽 View {{ $repliesCount }} {{ Str::plural('Reply', $repliesCount) }}
            </button>

            <div class="hidden-replies d-none" id="hidden-replies-{{ $comment->id }}">
                @foreach ($comment->replies as $reply)
                    @include('components.comment-song', ['comment' => $reply, 'song' => $song, 'level' => $level + 1])
                @endforeach
            </div>
        </div>
    @endif
</div>
