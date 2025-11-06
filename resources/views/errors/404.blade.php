@extends('errors.Layouts.root')
@section('page_title', '404 Error')
@section('main_content')
    <div class="d-flex flex-column flex-center flex-column-fluid p-10">
        <!--begin::Illustration-->
        <img src="{{ asset('assets/media/illustrations/sketchy-1/18.png')}}" alt="" class="mw-100 mb-10 h-lg-450px">
        <!--end::Illustration-->

        <!--begin::Message-->
        <h1 class="fw-semibold mb-10" style="color: #A3A3C7">Seems there is nothing here</h1>
        <!--end::Message-->

        <!--begin::Link-->
        <a href="{{ route('home') }}" class="btn btn-primary">Return Home</a>
        <!--end::Link-->
    </div>
@endsection
