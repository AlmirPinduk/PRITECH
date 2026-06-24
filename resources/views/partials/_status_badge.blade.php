@php
    $statusColors = ['open' => 'secondary', 'in_progress' => 'warning', 'closed' => 'success'];
    $priorityColors = ['low' => 'info', 'medium' => 'primary', 'high' => 'danger'];
@endphp
<span class="badge bg-{{ $statusColors[$issue->status] ?? 'secondary' }}">{{ str_replace('_', ' ', $issue->status) }}</span>
<span class="badge bg-{{ $priorityColors[$issue->priority] ?? 'secondary' }}">{{ $issue->priority }}</span>
