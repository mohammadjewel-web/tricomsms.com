@extends('admin.master')

@section('content')
    <div class="page-content">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Add Service Form</h6>
                        <form class="forms-sample" action="{{ route('service.two') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="exampleInputUsername1">Title</label>
                                <input type="text" class="form-control"  required name="service_name" placeholder="Title">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputUsername1">Short Description</label>
                                <textarea type="text" class="form-control" id="shortsummernote" required name="shot_description" placeholder="Short Description"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputUsername1">Description</label>
                                <textarea type="text" class="form-control" id="summernote" required name="description" placeholder="Description"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Url</label>
                                <input type="text" class="form-control" name="url" placeholder="Url">
                            </div>
                            <button type="submit" class="btn btn-primary mr-2 col-12">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('footer_script')
    <script>
        $(document).ready(function() {
            $('#shortsummernote').summernote();
        });
        $(document).ready(function() {
            $('#summernote').summernote();
        });
    </script>
@endsection
