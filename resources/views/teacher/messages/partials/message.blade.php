<div class="message {{ $message->sender_id == auth()->id() ? 'sent' : 'received' }}" data-message-id="{{ $message->id }}">
    <div class="message-avatar">
        {{ substr($message->sender->name, 0, 1) }}
    </div>
    <div class="message-content">
        <div class="message-text">{{ $message->content }}</div>
        <div class="message-time">
            {{ $message->created_at->format('g:i A') }}
            @if($message->sender_id == auth()->id())
                <span class="message-status">
                    {{ $message->is_read ? '✓✓' : '✓' }}
                </span>
            @endif
        </div>
    </div>
</div>