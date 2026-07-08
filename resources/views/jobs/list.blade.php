@php
    if (isset($workingWithTag)) {
        $heading = "Jobs tagged with \"{$workingWithTag->name}\"";
        $pages = $jobs->links();

    } else if ($searchTerm) {
        $heading = "Search Results for \"{$searchTerm}\"";
        $pages = $jobs->appends(['q' => $searchTerm])->links();
    } else {
        return abort(404);
    }

@endphp

<x-app-layout>
    <x-page-heading>{{$heading}}</x-page-heading>

    <div class="mt-6 space-y-4">
        @foreach ($jobs as $job)
            <x-job-card-wide :job="$job"></x-job-card-wide>
        @endforeach

        @empty($jobs->count())
            <p class="text-center text-white/70">No jobs found.</p>
        @endempty

        @if ($jobs->hasPages())
            <div class="mt-6">
                {{ $pages }}
            </div>
        @endif
    </div>
</x-app-layout>