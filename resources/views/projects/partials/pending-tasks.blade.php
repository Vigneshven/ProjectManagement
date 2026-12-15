<section class="pending-tasks-section">
    <div class="section-header">
        <h2>
            Pending Tasks ({{ $project->tasks->count() }})
        </h2>
    </div>
    <div class="pending-tasks-grid">
        @forelse ($project->tasks as $task)
            <div class="pending-task-card">
                <h3>{{ $task->title }}</h3>

                <p>
                    {{ $task->description ?? 'No description available' }}
                </p>
                <span>{{ ucfirst($task->status) }}</span>

                <p>{{ $task->comments_count }} Total Comments</p>

                <h4>Recent Comments {{ $task->comments->count() }}</h4>

                @forelse ($task->comments as $comment)
                    <div class="recent-comment-item">
                        <p>{{ $comment->comment }}</p>
                        <small>{{ $comment->created_at->format('d-m-Y h:i A') }}</small>
                    </div>
                @empty
                    <p>No recent comments available.</p>
                @endforelse

                @if($task->recent_comments_count > 2)
                    <button type="button" class="task-details-btn"
                        data-task-id="{{ $task->id }}">+{{ $task->recent_comments_count - 2 }} more
                        comments</button>
                @endif
            </div>
        @empty
            <p>No pending tasks available</p>
        @endforelse

    </div>
</section>