@props(['job'])

<x-panel class="flex-col text-center">
    <div class="self-start text-sm">{{$job->employer->name}}</div>

    <div class="py-8">
        <h3 class="font-bold group-hover:text-blue-600 job-card-transition text-xl">
            <a href="{{$job->url}}" target="_blank">{{$job->title}}</a>
        </h3>
        <p class="text-xs mt-4">{{$job->salary}}</p>
    </div>

    <div class="flex justify-between items-center mt-auto">
        <div>
            @foreach ($job->tags as $tag)
                <x-tag :$tag size="small"></x-tag>
            @endforeach
        </div>

        <x-employer-logo :logo="$job->employer->logo" width="42"></x-employer-logo>
    </div>
</x-panel>