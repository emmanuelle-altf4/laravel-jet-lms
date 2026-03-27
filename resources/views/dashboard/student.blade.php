<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- My Courses -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">My Courses</h2>
                        @forelse($data['enrolled_courses'] as $course)
                        <div class="border-b last:border-b-0 py-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold">{{ $course->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $course->code }} • Teacher: {{ $course->teacher->name ?? 'N/A' }}</p>
                                </div>
                                <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:text-blue-800">View</a>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500">You are not enrolled in any courses.</p>
                        @endforelse
                    </div>
                    
                    <!-- Pending Assessments -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">Pending Assessments</h2>
                        <div class="text-center py-4">
                            <span class="text-4xl font-bold text-yellow-600">{{ $data['pending_assessments'] }}</span>
                            <p class="text-gray-600 mt-2">assessments need your attention</p>
                        </div>
                    </div>
                    
                    <!-- Upcoming Assessments -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">Upcoming Assessments</h2>
                        @forelse($data['upcoming_assessments'] as $assessment)
                        <div class="border-b last:border-b-0 py-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold">{{ $assessment->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $assessment->course->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">Due: {{ $assessment->end_date ? $assessment->end_date->format('M d, Y H:i') : 'N/A' }}</p>
                                </div>
                                <a href="{{ route('assessments.show', $assessment) }}" class="text-green-600 hover:text-green-800">Start</a>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500">No upcoming assessments.</p>
                        @endforelse
                    </div>
                    
                    <!-- Recent Grades -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4">Recent Grades</h2>
                        @forelse($data['recent_grades'] as $submission)
                        <div class="border-b last:border-b-0 py-3">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h3 class="font-semibold">{{ $submission->assessment->title ?? 'N/A' }}</h3>
                                    <p class="text-sm text-gray-600">{{ $submission->assessment->course->name ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold {{ $submission->marks_obtained && $submission->assessment && $submission->marks_obtained >= $submission->assessment->passing_marks ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $submission->marks_obtained ?? 0 }}/{{ $submission->assessment->total_marks ?? 0 }}
                                    </span>
                                    <p class="text-xs text-gray-500">{{ $submission->graded_at ? $submission->graded_at->diffForHumans() : 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500">No grades yet.</p>
                        @endforelse
                    </div>
                    
                    <!-- Recent Announcements -->
                    <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
                        <h2 class="text-xl font-bold mb-4">Recent Announcements</h2>
                        @forelse($data['recent_announcements'] as $announcement)
                        <div class="border-b last:border-b-0 py-4">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="font-semibold">{{ $announcement->title }}</h3>
                                    <p class="text-gray-600 mt-1">{{ $announcement->content }}</p>
                                    <div class="flex items-center mt-2 text-xs text-gray-500">
                                        <span>By: {{ $announcement->author->name ?? 'Unknown' }}</span>
                                        <span class="mx-2">•</span>
                                        <span>{{ $announcement->published_at ? $announcement->published_at->diffForHumans() : 'N/A' }}</span>
                                        @if($announcement->priority != 'normal')
                                        <span class="ml-2 px-2 py-1 rounded text-xs 
                                            @if($announcement->priority == 'urgent') bg-red-100 text-red-800
                                            @elseif($announcement->priority == 'high') bg-yellow-100 text-yellow-800
                                            @else bg-gray-100 text-gray-800
                                            @endif">
                                            {{ ucfirst($announcement->priority) }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500">No announcements.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>