@extends('admin.layout.app')
@section('content')

<main class="nxl-container">
    <div class="nxl-content">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Services</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">
                        {{ isset($services) ? 'Edit' : 'Create' }}
                    </li>
                </ul>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card stretch stretch-full">
                        <hr class="mt-0">

                        <div class="card-body general-info">
                            <div class="mb-5 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0 me-4">
                                    <span class="d-block mb-2">Services Info :</span>
                                </h5>
                            </div>

                            <!-- FORM -->
                            <form id="ourserviceedit" enctype="multipart/form-data">
                                @csrf

                                @if(isset($services))
                                    <input type="hidden" name="id" value="{{ $services->id }}">
                                @endif

                                <!-- ROW 1 -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-user"></i>
                                            </div>
                                            <input type="text"
                                                   name="title"
                                                   class="form-control"
                                                   placeholder="Title"
                                                   value="{{ $services->title ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-mail"></i>
                                            </div>
                                            <input type="text"
                                                   name="des1"
                                                   class="form-control"
                                                   placeholder="Tag 1"
                                                   value="{{ $services->des1 ?? '' }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- ROW 2 -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-link-2"></i>
                                            </div>
                                            <input type="text"
                                                   name="des2"
                                                   class="form-control"
                                                   placeholder="Tag 2"
                                                   value="{{ $services->des2 ?? '' }}">
                                        </div>
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-phone"></i>
                                            </div>
                                            <input type="text"
                                                   name="des3"
                                                   class="form-control"
                                                   placeholder="Tag 3"
                                                   value="{{ $services->des3 ?? '' }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- ROW 3 -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-compass"></i>
                                            </div>
                                            <input type="file"
                                                   name="fc1"
                                                   class="form-control">
                                        </div>
                                        @if(isset($services) && $services->fc1)
                                            <small class="text-muted d-block mt-1">
                                                Existing:
                                                <a href="{{ asset('uploads/ourservice/'.$services->fc1) }}" target="_blank">
                                                    View
                                                </a>
                                            </small>
                                        @endif
                                    </div>

                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-briefcase"></i>
                                            </div>
                                            <input type="file"
                                                   name="fc2"
                                                   class="form-control">
                                        </div>
                                        @if(isset($services) && $services->fc2)
                                            <small class="text-muted d-block mt-1">
                                                Existing:
                                                <a href="{{ asset('uploads/ourservice/'.$services->fc2) }}" target="_blank">
                                                    View
                                                </a>
                                            </small>
                                        @endif
                                    </div>
                                </div>

                                <!-- ROW 4 -->
                                <div class="row mb-4 align-items-center">
                                    <div class="col-lg-6">
                                        <div class="input-group">
                                            <div class="input-group-text">
                                                <i class="feather-image"></i>
                                            </div>
                                            <input type="file"
                                                   name="img"
                                                   class="form-control">
                                        </div>
                                        @if(isset($services) && $services->img)
                                            <img src="{{ asset('uploads/ourservice/'.$services->img) }}"
                                                 width="100"
                                                 class="mt-2 rounded">
                                        @endif
                                    </div>
                                </div>

                                <!-- SUBMIT -->
                                <div class="d-flex align-items-center gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        {{ isset($services) ? 'Update' : 'Submit' }}
                                    </button>
                                </div>

                            </form>
                            <!-- FORM END -->

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

@endsection


@push('scripts')
<script>
    $(document).on('submit', '#ourserviceedit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: "{{ isset($services) ? route('our-services.store', $services->id) : route('our-services.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                alert(response.message); // show message first
                if (response.redirect) {
                    // redirect to URL provided by controller
                    window.location.href = response.redirect;
                }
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