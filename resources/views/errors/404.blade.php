
@extends('layouts.app')

@section('title', '404 | Page Not Found')

@section('meta_description', 'The page you are looking for could not be found.')

@section('content')

<section class="relative flex min-h-[85vh] items-center justify-center overflow-hidden px-6 pb-20 pt-32">

    {{-- Background --}}
    <div class="pointer-events-none absolute left-1/2 top-1/2 h-[500px] w-[500px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-violet-600/10 blur-[130px]"></div>

    <div class="relative mx-auto max-w-2xl text-center">

        {{-- 404 --}}
        <div class="relative mb-8">

            <h1 class="select-none bg-gradient-to-b from-violet-300 via-violet-500 to-indigo-700 bg-clip-text text-[130px] font-black leading-none tracking-tighter text-transparent sm:text-[190px]">
                404
            </h1>

            <div class="absolute inset-0 -z-10 flex items-center justify-center">
                <div class="h-40 w-40 rounded-full border border-violet-500/20 animate-ping"></div>
            </div>

        </div>

        <span class="inline-flex items-center gap-2 rounded-full border border-violet-500/20 bg-violet-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-violet-300">
            <i class="fa-solid fa-compass"></i>
            Lost in Space
        </span>

        <h2 class="mt-7 text-3xl font-black tracking-tight text-white sm:text-4xl">
            Page Not Found
        </h2>

        <p class="mx-auto mt-5 max-w-lg text-sm leading-7 text-gray-400 sm:text-base">
            Oops! The page you're looking for doesn't exist,
            may have been moved, or is temporarily unavailable.
            Let's get you back on track.
        </p>

        <div class="mt-9 flex flex-col items-center justify-center gap-4 sm:flex-row">

            <a href="{{ url('/') }}"
               class="inline-flex w-full items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-violet-900/30 transition duration-300 hover:-translate-y-1 hover:shadow-violet-500/30 sm:w-auto">

                <i class="fa-solid fa-house"></i>
                Back to Home

            </a>

            <button type="button"
                    onclick="history.back()"
                    class="inline-flex w-full items-center justify-center gap-3 rounded-xl border border-white/10 bg-white/[0.03] px-7 py-4 text-sm font-semibold text-gray-300 transition duration-300 hover:border-violet-500/40 hover:bg-violet-500/10 hover:text-white sm:w-auto">

                <i class="fa-solid fa-arrow-left"></i>
                Go Back

            </button>

        </div>

        <p class="mt-12 text-xs font-medium uppercase tracking-[0.2em] text-gray-600">
            MyPortfolio · Explore Something Great
        </p>

    </div>

</section>

@endsection
