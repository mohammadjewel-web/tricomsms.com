@extends('admin.master')

@section('content')
    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Service Table</h6>
                        <div class="table-responsive">
                            <p class="text-center text-success ">{{ session('message') }}</p>
                            <table id="dataTableExample" class="table">
                                <thead>
                                <tr>
                                    <th>SL No</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Action</th>


                                </tr>
                                </thead>
                                <tbody>
                                @foreach($services as $sl=>$service)
                                <tr>
                                    <td>{{ $sl+1 }}</td>
                                    <td>{{ $service->service_name }}</td>
                                    <td>{{ $service->status == 1 ? 'active' : 'Inactive' }}</td>
                                    <td>
                                        <a class="btn btn-primary btn-sm"
                                           href="{{ route('edit.two',['id'=>$service->id]) }}">Edit
                                        </a>
                                        @if($service->status == 1)
                                            <a class="btn btn-warning btn-sm"
                                               href="{{ route('status.two',['id'=>$service->id]) }}">Inactive</a>
                                        @else
                                            <a class="btn btn-success btn-sm"
                                               href="{{ route('status.two',['id'=>$service->id]) }}">Active</a>
                                        @endif
                                        <a href=""><form action="{{ route('delete.two') }}" class="dropdown-item" method="post">
                                            @csrf
                                            <input type="hidden" value="{{ $service->id }}" name="ser_id">
                                            <button class="btn btn-danger btn-sm" type="submit"
                                                    onclick="return confirm('are you sure Delete this!!')">Delete
                                            </button>
                                        </form>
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
@endsection
