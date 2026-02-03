    @extends('admin.layout.app')

    @section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Investors</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item">Investors Info</li>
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
                          
                            <a href="{{url('/investors/add')}}" class="btn btn-primary">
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
                                    <table class="table table-hover" id="leadList">
                                        <thead>
                                            <tr>
                                                <th class="wd-30">
                                                    <div class="btn-group mb-1">
                                                        <div class="custom-control custom-checkbox ms-1">
                                                            <input type="checkbox" class="custom-control-input" id="checkAllLead">
                                                            <label class="custom-control-label" for="checkAllLead"></label>
                                                        </div>
                                                    </div>
                                                </th>
                                                <th>Title</th>
                                                <th>Tag</th>
                                                <th>Description</th>
                                                <th>Date</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
@forelse($investors as $key => $investor)
<tr class="single-item">
    <td>
        <div class="item-checkbox ms-1">
            <div class="custom-control custom-checkbox">
                <input type="checkbox"
                       class="custom-control-input checkbox"
                       id="checkBox_{{ $key }}">
                <label class="custom-control-label"
                       for="checkBox_{{ $key }}"></label>
            </div>
        </div>
    </td>

    <!-- TITLE -->
    <td>
        <span class="text-truncate-1-line">
            {{ $investor->title }}
        </span>
    </td>

    <!-- TAG -->
    <td>
        {{ $investor->tag }}
    </td>

    <!-- DESCRIPTION -->
    <td>
        {{ \Illuminate\Support\Str::limit($investor->des, 50) }}
    </td>

    <!-- DATE -->
    <td>
        {{ $investor->created_at->format('Y-m-d') }}
    </td>

    <!-- ACTION -->
    <td class="text-end">
        <div class="hstack gap-2 justify-content-end">
            <!-- EDIT ICON -->
            <a href="{{ route('investors.edit', $investor->id) }}"
               class="avatar-text avatar-md">
                <i class="feather feather-eye"></i>
            </a>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center">
        No Investors Found
    </td>
</tr>
@endforelse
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