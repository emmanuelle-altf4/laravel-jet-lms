@extends('layouts.teacher')

@section('header', 'Chat with ' . $student->name)

@section('content')
<style>
    .conversation-container {
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: calc(100vh - 200px);
        min-height: 600px;
    }

    /* Conversation Header */
    .conversation-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 1rem;
        background: white;
    }

    .back-button {
        display: none;
        background: none;
        border: none;
        font-size: 1.2rem;
        cursor: pointer;
        color: #666;
    }

    .student-avatar {
        width: 48px;
        height: 48px;
        background: #667eea;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.2rem;
    }

    .student-details {
        flex: 1;
    }

    .student-details h2 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .student-meta {
        display: flex;
        gap: 1rem;
        font-size: 0.75rem;
        color: #666;
    }

    .course-tag {
        background: #f0f0f0;
        padding: 0.15rem 0.5rem;
        border-radius: 20px;
    }

    /* Messages Area */
    .messages-area {
        flex: 1;
        overflow-y: auto;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        background: #f8f9fa;
    }

    .message {
        display: flex;
        gap: 1rem;
        max-width: 70%;
    }

    .message.sent {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .message-avatar {
        width: 32px;
        height: 32px;
        background: #e0e0e0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .message.sent .message-avatar {
        background: #667eea;
        color: white;
    }

    .message-content {
        background: white;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        position: relative;
    }

    .message.sent .message-content {
        background: #667eea;
        color: white;
    }

    .message-text {
        font-size: 0.875rem;
        line-height: 1.5;
        margin-bottom: 0.25rem;
    }

    .message-time {
        font-size: 0.65rem;
        color: #999;
        text-align: right;
    }

    .message.sent .message-time {
        color: rgba(255,255,255,0.8);
    }

    .message-status {
        display: inline-block;
        margin-left: 0.25rem;
    }

    /* Quick Reply Section */
    .quick-reply {
        padding: 1rem 1.5rem;
        background: white;
        border-top: 1px solid #f0f0f0;
    }

    .course-selector {
        margin-bottom: 1rem;
    }

    .course-selector select {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.875rem;
    }

    .reply-form {
        display: flex;
        gap: 1rem;
        align-items: flex-end;
    }

    .reply-input {
        flex: 1;
    }

    .reply-input textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        resize: none;
        min-height: 60px;
        font-size: 0.875rem;
    }

    .reply-input textarea:focus {
        outline: none;
        border-color: #667eea;
    }

    .send-button {
        background: #667eea;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        white-space: nowrap;
    }

    .send-button:hover {
        background: #5a67d8;
    }

    .send-button:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    /* Empty State */
    .empty-messages {
        text-align: center;
        padding: 3rem;
        color: #666;
    }

    /* Loading Indicator */
    .loading-messages {
        text-align: center;
        padding: 2rem;
        color: #666;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .back-button {
            display: block;
        }
        
        .message {
            max-width: 85%;
        }
        
        .reply-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .send-button {
            justify-content: center;
        }
    }
</style>

<div class="conversation-container">
    <!-- Header -->
    <div class="conversation-header">
        <button class="back-button" onclick="window.location='{{ route('teacher.messages.index') }}'">←</button>
        
        <div class="student-avatar">
            {{ substr($student->name, 0, 1) }}
        </div>
        
        <div class="student-details">
            <h2>{{ $student->name }}</h2>
            <div class="student-meta">
                <span>{{ $student->student_id ?? 'No ID' }}</span>
                @foreach($courses as $course)
                    <span class="course-tag">{{ $course->code }}</span>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Messages Area -->
    <div class="messages-area" id="messagesArea">
        @forelse($messages as $message)
            @include('teacher.messages.partials.message', ['message' => $message])
        @empty
            <div class="empty-messages">
                <p>No messages yet. Say hello to {{ $student->name }}!</p>
            </div>
        @endforelse
        
        <div id="loadingIndicator" class="loading-messages" style="display: none;">
            <div>Loading...</div>
        </div>
    </div>

    <!-- Quick Reply -->
    <div class="quick-reply">
        <div class="course-selector">
            <select id="courseSelect">
                <option value="">General message (no specific course)</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">About {{ $course->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="reply-form">
            <div class="reply-input">
                <textarea id="messageInput" placeholder="Type your message..." rows="2"></textarea>
            </div>
            <button class="send-button" onclick="sendMessage()" id="sendButton">
                <span>📤</span> Send Message
            </button>
        </div>
    </div>
</div>

<script>
    const messagesArea = document.getElementById('messagesArea');
    const messageInput = document.getElementById('messageInput');
    const sendButton = document.getElementById('sendButton');
    const courseSelect = document.getElementById('courseSelect');
    
    // Scroll to bottom on load
    messagesArea.scrollTop = messagesArea.scrollHeight;
    
    // Auto-resize textarea
    messageInput.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });
    
    // Send message on Enter (but allow Shift+Enter for new line)
    messageInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    function sendMessage() {
        const content = messageInput.value.trim();
        if (!content) return;
        
        // Disable input while sending
        sendButton.disabled = true;
        messageInput.disabled = true;
        
        fetch('{{ route("teacher.messages.send") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                receiver_id: {{ $student->id }},
                content: content,
                course_id: courseSelect.value || null
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add message to chat
                messagesArea.insertAdjacentHTML('beforeend', data.html);
                
                // Clear input
                messageInput.value = '';
                messageInput.style.height = 'auto';
                
                // Scroll to bottom
                messagesArea.scrollTop = messagesArea.scrollHeight;
            } else {
                alert('Failed to send message. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        })
        .finally(() => {
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        });
    }
    
    // Poll for new messages every 10 seconds
    let lastMessageId = {{ $messages->last()->id ?? 0 }};
    
    setInterval(function() {
        fetch('{{ route("teacher.messages.new", $student->id) }}?after=' + lastMessageId)
            .then(response => response.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(msg => {
                        messagesArea.insertAdjacentHTML('beforeend', msg.html);
                        lastMessageId = Math.max(lastMessageId, msg.id);
                    });
                    messagesArea.scrollTop = messagesArea.scrollHeight;
                }
            });
    }, 10000);
</script>
@endsection