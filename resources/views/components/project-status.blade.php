@if ($status === 'completed')
    <span class="badge bg-success">Completed</span>
@elseif($status === 'pending')
    <span class="badge bg-warning">Pending</span>
@else
    <span class="badge bg-primary">In Progress</span>
@endif