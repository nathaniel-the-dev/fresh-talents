@props(['job'])

<x-panel>
    <x-employer-logo :logo="$job->employer->logo"></x-employer-logo>

    <div class="flex-1 flex flex-col">
        <a href="#" class="self-start text-sm text-gray-400">{{$job->employer->name}}</a>

        <h3 class="font-bold text-xl mt-2 group-hover:text-blue-600 job-card-transition">
            <a href="{{$job->url}}" target="_blank">{{$job->title}}</a>
        </h3>

        <p class="text-sm text-gray-400 mt-auto">{{$job->schedule}} - From {{$job->salary}}</p>
    </div>

    <div>
        @foreach ($job->tags as $tag)
            <x-tag :$tag></x-tag>
        @endforeach
    </div>
</x-panel>