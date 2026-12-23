<div class="project-layout">
    <div class="project-main">
        <div class="details-card">
            <div class="details-header">
                <h1 class="details-title">Project Details</h1>
                <h3 class="detail-status">STATUS :
                    {{ str_replace('In-progress', 'In-Progress', ucwords(str_replace('_', '-', $project->status))) }}
                </h3>
            </div>

            <div class="details-body">
                <div class="detail-item">
                    <span class="detail-label">Project Name</span>
                    <p class="detail-value">{{ $project->name }}</p>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Project Description</span>
                    <p class="detail-value">{{ $project->description }}</p>
                </div>

                <div class="detail-row">
                    <div class="detail-item">
                        <span class="detail-label">Project Start Date</span>
                        <p class="detail-value">{{ $project->start_date?->format('d-m-Y') }}</p>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Project End Date</span>
                        <p class="detail-value">{{ $project->end_date?->format('d-m-Y') }}</p>
                    </div>
                </div>

                <div>
                    @if ($project->document)
                        <div class="detail-item">
                            <span class="detail-label">Project Document:</span>
                            <a href="{{ asset('storage/' . $project->document) }}" target="_blank">
                                View / Download Document
                            </a>
                        </div>
                    @endif
                </div>

                <div class="details-footer">
                    <a href="{{ route('projects.index') }}" class="btn-back">Back To Projects</a>
                </div>
            </div>
            <input type="hidden" id="projectId" value="{{ $project->id }}">
        </div>
    </div>
    <div class="online-users">
        <h3>Currently Viewing This Project</h3>

        <div id="onlineUsers"></div>
    </div>
</div>