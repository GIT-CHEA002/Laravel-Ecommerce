@extends('layout.auth-layout')
@section('title', 'Register')
@section('favicon', asset('images/favicons/register.png'))
@section('content')
   <x-form.form-wrapper class="mt-5">
      <x-form.form action="{{ route('auth.register') }}" method="POST">
         <h1 class=" my-1 text-center text-xl md:text-3xl font-bold tracking-wide">Create an Account </h1>
         <p class="text-center tracking-wide text-sm font-semibold">
            Join <span class="text-indigo-700 dark:text-indigo-500 font-bold">LaraStore Commerce</span> to start
            shopping
         </p>
         <div class="space-y-3">
            <x-form.field name="firstname" label="First Name" placeholder="Jonh" />
            <x-form.field name="lastname" label="Last Name" placeholder="Doe" />
            <x-form.field name="email" label="Email Address" type="email" placeholder="johndoe@gmail.com" />
            <x-form.field name="password" label="Password" type="password" placeholder="Your password" />
            <x-form.field name="password_confirmation" label="Confirm Password" type="password"
               placeholder="Retype your password " />
            {{-- term and privacy agreement --}}
            <div class="flex justify-start items-center gap-2">
               <x-form.checkbox name="term_and_privacy" :label="false" />
               <h1 class="text-sm tracking-wide">
                  I agree to the
                  <span class="text-indigo-700 dark:text-indigo-500 font-bold">Terms of Service</span>
                  and
                  <span class="text-indigo-700 dark:text-indigo-500 font-bold">Privacy</span>
               </h1>
            </div>
         </div>
         <x-form.button class="mt-3 py-2.5 rounded-md capitalize font-medium">Create Account</x-form.button>
      </x-form.form>
      <x-form.devider displayText="Or Continue With" />
      {{-- social sign in --}}
      <div class="flex justify-between items-center gap-4">
         <x-links.social-link href="{{ route('auth.social.redirect', ['google', 'login']) }}" class="flex-1">
            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
               <path fill="#4285F4"
                  d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z" />
               <path fill="#34A853"
                  d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z" />
               <path fill="#FBBC05"
                  d="M5.27 14.29c-.24-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29A11.98 11.98 0 0 0 0 12c0 1.94.46 3.77 1.29 5.38l3.98-3.09z" />
               <path fill="#EA4335"
                  d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z" />
            </svg>
         </x-links.social-link>
         <x-links.social-link href="{{ route('auth.social.redirect', ['facebook', 'login']) }}" class="flex-1">
            <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
               <path fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"
                  d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
            </svg>
         </x-links.social-link>
      </div>
      <div class="text-center text-sm tracking-wide">
         <span>Have an Account? </span>
         <a href="{{ route('auth.login') }}"
            class=" capitalize text-indigo-700 font-medium cursor-pointer hover:underline underline-offset-2">back to
            login</a>
      </div>
   </x-form.form-wrapper>
@endsection