<x-app-layout>
    <div class="space-y-10">

        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl"> Let's Find Your Next Job</h1>

            <x-forms.form action="/search">
                <x-forms.input :label="false" name="q" type="search" placeholder="Search for jobs, companies, or tags"
                    class="w-full bg-white/5 border-white/10 rounded-xl px-5 py-4 mt-6 max-w-xl text-white placeholder:text-white/50 focus:outline-none focus:ring-2 focus:ring-blue-600 transition-colors duration-300" />
            </x-forms.form>
        </section>


        <section class="pt-10">
            <x-section-heading>Featured Jobs</x-section-heading>

            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach ($featuredJobs as $job)
                    <x-job-card :$job />
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading>Tags</x-section-heading>

            <div class="mt-6 space-x-1">
                @foreach ($tags as $tag)
                    <x-tag :$tag></x-tag>
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading>Recent Jobs</x-section-heading>

            <div class="mt-6 space-y-4">
                @foreach ($jobs as $job)
                    <x-job-card-wide :job="$job"></x-job-card-wide>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>