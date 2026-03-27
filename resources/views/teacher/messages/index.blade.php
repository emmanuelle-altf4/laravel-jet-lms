@extends('layouts.teacher')

@section('header', 'Messages')

@section('content')
<style>
    .messages-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 1.5rem;
        height: calc(100vh - 200px);
        min-height: 600px;
    }

    /* Students List */
    .students-list {
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .list-header {
        padding: 1.5rem;
        border-bottom: 1px solid #f0f0f0;
    }

    .list-header h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .search-box {
        position: relative;
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.875rem;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
    }

    .students-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
    }

    .student-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 0.5rem;
        text-decoration: none;
        color: inherit;
        border: 1px solid transparent;
    }

    .student-item:hover {
        background: #f8f9fa;
        border-color: #e0e0e0;
    }

    .student-item.active {
        background: #667eea;
        border-color: #667eea;
    }

    .student-item.active .student-name,
    .student-item.active .student-email,
    .student-item.active .last-message {
        color: white;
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
        flex-shrink: 0;
    }

    .student-info {
        flex: 1;
        min-width: 0;
    }

    .student-name {
        font-weight: 600;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .student-email {
        font-size: 0.75rem;
        color: #666;
        margin-bottom: 0.25rem;
    }

    .last-message {
        font-size: 0.75rem;
        color: #999;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .unread-badge {
        background: #dc2626;
        color: white;
        font-size: 0.7rem;
        padding: 0.15rem 0.4rem;
        border-radius: 20px;
        margin-left: auto;
    }

    .student-item.active .unread-badge {
        background: white;
        color: #667eea;
    }

    /* Welcome Screen */
    .welcome-screen {
        background: white;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3rem;
        text-align: center;
        height: 100%;
    }

    .welcome-icon {
        width: 80px;
        height: 80px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
    }

    .welcome-screen h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .welcome-screen p {
        color: #666;
        margin-bottom: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .messages-container {
            grid-template-columns: 1fr;
            height: auto;
        }
        
        .students-list {
            height: 400px;
        }
    }
</style>

<div class="messages-container">
    <!-- Students List -->
    <div class="students-list">
        <div class="list-header">
            <h3>My Students</h3>
            <div class="search-box">
                <i>🔍</i>
                <input type="text" id="searchStudents" placeholder="Search students..." onkeyup="filterStudents()">
            </div>
        </div>
        
        <div class="students-scroll" id="studentsList">
            @forelse($students as $student)
                <a href="{{ route('teacher.messages.conversation', $student->id) }}" 
                   class="student-item {{ request()->is('*/' . $student->id) ? 'active' : '' }}"
                   data-name="{{ strtolower($student->name) }}"
                   data-email="{{ strtolower($student->email) }}">
                    
                    <div class="student-avatar">
                        {{ substr($student->name, 0, 1) }}
                    </div>
                    
                    <div class="student-info">
                        <div class="student-name">
                            {{ $student->name }}
                            @if($student->unread_count > 0)
                                <span class="unread-badge">{{ $student->unread_count }}</span>
                            @endif
                        </div>
                        <div class="student-email">{{ $student->email }}</div>
                        @if($student->last_message)
                            <div class="last-message">
                                {{ Str::limit($student->last_message->content, 40) }}
                            </div>
                        @endif
                    </div>
                </a>
            @empty
                <div style="text-align: center; padding: 2rem; color: #666;">
                    <p>No students found in your courses.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Welcome Screen or Conversation -->
    @if(!request()->routeIs('teacher.messages.conversation'))
        <div class="welcome-screen">
            <div class="welcome-icon">💬</div>
            <h3>Your Messages</h3>
            <p>Select a student from the list to start messaging</p>
        </div>
    @endif
</div>

<script>
    function filterStudents() {
        const search = document.getElementById('searchStudents').value.toLowerCase();
        const students = document.querySelectorAll('.student-item');
        
        students.forEach(student => {
            const name = student.dataset.name;
            const email = student.dataset.email;
            
            if (name.includes(search) || email.includes(search)) {
                student.style.display = 'flex';
            } else {
                student.style.display = 'none';
            }
        });
    }

    // Auto-refresh unread count every 30 seconds
    setInterval(function() {
        fetch('{{ route("teacher.messages.unread") }}')
            .then(response => response.json())
            .then(data => {
                // Update badge in sidebar if exists
                const sidebarBadge = document.querySelector('.nav-link[href*="messages"] .message-badge');
                if (sidebarBadge) {
                    if (data.count > 0) {
                        sidebarBadge.textContent = data.count;
                        sidebarBadge.style.display = 'inline';
                    } else {
                        sidebarBadge.style.display = 'none';
                    }
                }
            });
    }, 30000);
</script>
@endsection