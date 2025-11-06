@extends('errors.Layouts.root')
@section('page_title', '403 Error')
@section('main_content')
    <div class="d-flex flex-row-fluid flex-column flex-column-fluid text-center p-10 py-lg-20">
        <!--begin::Logo-->
        <a href="#" class="pt-lg-20 mb-12">
            <img alt="Logo" src="{{ asset('assets/media/logos/default.svg') }}" class="theme-light-show h-40px h-lg-50px">
            <img alt="Logo" src="{{ asset('assets/media/logos/default-dark.svg') }}" class="theme-dark-show h-40px h-lg-50px">
        </a>
        <!--end::Logo-->


        <!--begin::Logo-->
        <h1 class="fw-bold fs-2qx text-gray-800 mb-7">Access Denied.</h1>
        <!--end::Logo-->

        <!--begin::Message-->
        <div class="fw-semibold fs-3 text-muted mb-15">
            {{ $exception->getMessage() }}
        </div>
        <!--end::Message-->

        @if(Auth::check())
        <!--begin::Action-->
        <div class="text-center">
            <a href="{{ route('logoutGuest') }}" class="btn btn-lg btn-primary fw-bold">Log out</a>
        </div>
        <!--end::Action-->
        @endif


    </div>
@endsection
