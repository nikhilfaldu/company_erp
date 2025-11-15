<h5> <strong>Career Status for : </strong>  {{ $career->first_name ?? 'No First Name' }} {{ $career->middle_name ?? 'No Middle Name' }} {{ $career->last_name ?? 'No Last Name' }}</h5>

<ul class="list-group">
    @forelse($statusHistory as $history)
        <li class="list-group-item pb-5 m-1">
            <strong>{{ $history->created_by ?? 'Unknown User' }} {{ $history->user->last_name ?? '' }}</strong>
            changed the status to <strong>{{ $history->status }}</strong><br>
            <small class="text-muted">
                {{ \Carbon\Carbon::parse($history->created_at)->timezone('Asia/Kolkata')->format('F j, Y \a\t h:i A') }}
            </small>
        </li>
    @empty
        <li class="list-group-item text-muted">No history found.</li>
    @endforelse
</ul>

