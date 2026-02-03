@extends('admin.layout.app')

@section('content')
<main class="nxl-container">
    <div class="nxl-content">

        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Investers</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item">Create</li>
                </ul>
            </div>
        </div>

        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <hr class="mt-0">
                        <div class="card-body general-info">

                            <h5 class="fw-bold mb-4">Investers Info :</h5>

                            <form id="investorsForm">
                                @csrf

                                <!-- TITLE -->
                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-type"></i>
                                            </div>
                                            <input type="text" name="title" class="form-control" placeholder="Enter Title">
                                        </div>
                                    </div>
                                </div>

                                <!-- TAG -->
                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-tag"></i>
                                            </div>
                                            <input type="text" name="tag" class="form-control" placeholder="Enter Tag">
                                        </div>
                                    </div>
                                </div>

                                <!-- DESCRIPTION -->
                                <div class="row mb-4">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-align-left"></i>
                                            </div>
                                            <textarea name="des" class="form-control" rows="5" placeholder="Enter Description"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    @include('admin.layout.footer')
</main>
@endsection


@push('scripts')
<script>
    $('#investorsForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('investors.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,

            success: function(response) {
                alert(response.message);

                if (response.redirect) {
                    window.location.href = response.redirect;
                }

                $('#investorsForm')[0].reset();
            },

            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    $.each(errors, function(key, value) {
                        msg += value[0] + '\n';
                    });
                    alert(msg);
                } else {
                    console.log(xhr.responseText);
                    alert('Something went wrong');
                }
            }
        });
    });
</script>
@endpush
