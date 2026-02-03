    @extends('admin.layout.app')

    @section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Our Services</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">Services</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Back</span>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">

                            <a href="{{url('our-services/add')}}" class="btn btn-primary">
                                <i class="feather-plus me-2"></i>
                                <span>Create</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- [ page-header ] end -->
            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                 <table class="table table-hover"
       id="leadList"
       style="table-layout: fixed; width: 100%;">

    <thead>
        <tr>
            <th style="width:40px;">
                <div class="btn-group mb-1">
                    <div class="custom-control custom-checkbox ms-1">
                        <input type="checkbox" class="custom-control-input" id="checkAllLead">
                        <label class="custom-control-label" for="checkAllLead"></label>
                    </div>
                </div>
            </th>

            <th style="width:140px;">Title</th>
            <th style="width:220px;">Description 1</th>
            <th style="width:220px;">Description 2</th>
            <th style="width:220px;">Description 3</th>
            <th style="width:100px;">Flowchart 1</th>
            <th style="width:100px;">Flowchart 2</th>
            <th style="width:90px;">Image</th>
            <th style="width:110px;">Date</th>
            <th style="width:80px;" class="text-end">Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($our_services as $value)
        <tr class="single-item">

            <!-- Checkbox -->
            <td>
                <div class="item-checkbox ms-1">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox"
                               class="custom-control-input checkbox"
                               id="checkBox_{{ $value->id }}">
                        <label class="custom-control-label"
                               for="checkBox_{{ $value->id }}"></label>
                    </div>
                </div>
            </td>

            <!-- Title -->
            <td style="white-space: normal; word-break: break-word;">
                {{ $value->title }}
            </td>

            <!-- Description 1 -->
            <td style="white-space: normal; word-break: break-word; line-height:1.5;">
                {{ $value->des1 }}
            </td>

            <!-- Description 2 -->
            <td style="white-space: normal; word-break: break-word; line-height:1.5;">
                {{ $value->des2 }}
            </td>

            <!-- Description 3 -->
            <td style="white-space: normal; word-break: break-word; line-height:1.5;">
                {{ $value->des3 }}
            </td>

            <!-- Flowchart 1 -->
            <td>
                @if($value->fc1)
                 
                    <img src="{{ asset('uploads/ourservice/'.$value->fc1) }}" alt="" width="100px" height="100px">
                @else
                <img src="" alt="">
                @endif
            </td>

            <!-- Flowchart 2 -->
            <td>
                @if($value->fc2)
                    <a href="{{ asset('uploads/ourservice/'.$value->fc2) }}" target="_blank">
                        View
                    </a>
                @else
                    —
                @endif
            </td>

            <!-- Image -->
            <td>
                @if($value->img)
                    <img src="{{ asset('uploads/ourservice/'.$value->img) }}"
                         style="max-width:40px; border-radius:6px;">
                @else
                    —
                @endif
            </td>

            <!-- Date -->
            <td>
                {{ $value->created_at->format('Y-m-d') }}
            </td>

            <!-- Actions -->
            <td class="text-end">
                <a href="{{ route('our-services.edit', $value->id) }}"
                   class="avatar-text avatar-md">
                    <i class="feather feather-edit-3"></i>
                </a>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
        @include('admin.layout.footer')
    </main>

    @endsection