@if ($errors->any())
<div class="alert alert-{{ $type }}">
    @foreach ($errors->all() as $errors)
    <small class="d-block">{{ $errors }} </small>
    @endforeach
</div>
@endif