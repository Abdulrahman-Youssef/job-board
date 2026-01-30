<div>
    <h1>Job board</h1>

     @foreach ($jobs as $job)
    <div class="job-card">
        <strong>Title:</strong> {{ $job['title'] }} <br>
        <strong>Salary:</strong> {{ $job['salary'] }}
    </div>
@endforeach
</div>