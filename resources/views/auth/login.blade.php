<x-app-layout>
    <x-page-heading>Login</x-page-heading>

    <div>
        <x-forms.form method="POST" action="/login">

            <x-forms.input label="Email" name="email" type="email" />
            <x-forms.input label="Password" name="password" type="password" />

            <x-forms.button>Log In</x-forms.button>
        </x-forms.form>
    </div>

</x-app-layout>