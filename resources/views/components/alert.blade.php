@if (Session::has('alert-success'))
    <div class="alert alert-success">
        {{ Session::get('alert-success') }}
    </div>
@endif

@if (Session::has('error'))
    <div class="alert alert-danger">
        {{ Session::get('error') }}
    </div>
@endif
@if (Session::has('alert-info'))
    <div class="alert alert-info">
        {{ Session::get('alert-info') }}
    </div>
@endif

@if (Session::has('alert-danger'))
    <div class="alert alert-danger">
        {{ Session::get('alert-danger') }}
    </div>
@endif
