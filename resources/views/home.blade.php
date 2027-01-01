
@extends('layouts.app')

@section('title', 'Nay Chi Phway | Full-Stack Developer & Award-Winning Project Developer')

@section('meta_description', 'Explore my software development portfolio, project case studies, GitHub repositories, resume, and three-time first-place project competition achievements.')

@section('content')

    @include('sections.hero')

    @include('sections.about')

    @include('sections.skills')

    @include('sections.experience')

    @include('sections.projects')

    @include('sections.case-studies')

    @include('sections.github')

    @include('sections.resume')

    @include('sections.contact')

@endsection
