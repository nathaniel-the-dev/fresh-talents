<x-app-layout>
    <x-page-heading>Create a Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
        <!-- Form fields for creating a job would go here -->
        <x-forms.input name="title" label="Title" placeholder="CEO" />
        <x-forms.input name="salary" label="Salary" placeholder="$50,000 USD" />
        <x-forms.input name="location" label="Location" placeholder="Winter Park, Florida" />

        <x-forms.select name="schedule" label="Schedule">
            <option>Full Time</option>
            <option>Part Time</option>
            <option>Contract</option>
        </x-forms.select>

        <x-forms.input name="url" label="URL" placeholder="https://acme.com/jobs/ceo-wanted" type="url" />
        <x-forms.checkbox name="featured" label="Featured (Costs Extra)" />

        <x-forms.divider />

        <x-forms.input name="tags" label="Tags" placeholder="Frontend, developer, etc." />

        <x-forms.button type="submit">Create Job</x-forms.button>
    </x-forms.form>
</x-app-layout>