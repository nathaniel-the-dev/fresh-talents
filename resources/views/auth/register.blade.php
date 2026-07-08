<x-app-layout>
    <x-page-heading>Create an Account</x-page-heading>

    <div>
        <x-forms.form method="POST" action="/register" enctype="multipart/form-data">
            <x-forms.input label="Name" name="name" />
            <x-forms.input label="Email" name="email" type="email" />
            <x-forms.input label="Password" name="password" type="password" />
            <x-forms.input label="Confirm Password" name="password_confirmation" type="password" />

            <x-forms.divider />

            <x-forms.input label="Employer Name" name="employer_name" />
            <x-forms.input label="Employer Logo" name="employer_logo" type="file" />

            <x-forms.button>Register</x-forms.button>
        </x-forms.form>
    </div>
</x-app-layout>